import { useState, useEffect } from 'react';
import { Link, Navigate, useNavigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import {
  LayoutDashboard, Users, Play, Star, TrendingUp, DollarSign,
  Plus, Settings, Calendar, BarChart3, BookOpen, MessageSquare,
  Eye, Edit, Trash2, MoreVertical, ArrowUpRight, Clock, X
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Progress } from '@/components/ui/progress';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog';
import Navbar from '@/components/layout/Navbar';
import { supabase } from '@/integrations/supabase/client';
import { toast } from 'sonner';
import { User } from '@supabase/supabase-js';

interface Instructor {
  id: string;
  user_id: string;
  name: string;
  email: string;
  specialty: string;
  bio: string | null;
  image: string | null;
  experience: string | null;
  certifications: string[];
  categories: string[];
  is_approved: boolean;
}

interface InstructorCourse {
  id: string;
  instructor_id: string;
  title: string;
  description: string | null;
  category: string;
  duration: string | null;
  level: string;
  thumbnail: string | null;
  price: number;
  is_published: boolean;
  students_count: number;
  rating: number;
  created_at: string;
}

const InstructorDashboard = () => {
  const navigate = useNavigate();
  const [user, setUser] = useState<User | null>(null);
  const [instructor, setInstructor] = useState<Instructor | null>(null);
  const [courses, setCourses] = useState<InstructorCourse[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [activeTab, setActiveTab] = useState('overview');
  const [showCreateCourse, setShowCreateCourse] = useState(false);
  const [isCreatingCourse, setIsCreatingCourse] = useState(false);
  const [newCourse, setNewCourse] = useState({
    title: '',
    description: '',
    category: '',
    duration: '',
    level: 'beginner',
    price: 0,
  });

  useEffect(() => {
    const { data: { subscription } } = supabase.auth.onAuthStateChange(
      (event, session) => {
        setUser(session?.user ?? null);
        if (session?.user) {
          setTimeout(() => {
            fetchInstructorData(session.user.id);
          }, 0);
        } else {
          setIsLoading(false);
        }
      }
    );

    supabase.auth.getSession().then(({ data: { session } }) => {
      setUser(session?.user ?? null);
      if (session?.user) {
        fetchInstructorData(session.user.id);
      } else {
        setIsLoading(false);
      }
    });

    return () => subscription.unsubscribe();
  }, []);

  const fetchInstructorData = async (userId: string) => {
    try {
      const { data: instructorData, error: instructorError } = await supabase
        .from('instructors')
        .select('*')
        .eq('user_id', userId)
        .single();

      if (instructorError || !instructorData) {
        setIsLoading(false);
        return;
      }

      setInstructor(instructorData as Instructor);

      const { data: coursesData, error: coursesError } = await supabase
        .from('instructor_courses')
        .select('*')
        .eq('instructor_id', instructorData.id)
        .order('created_at', { ascending: false });

      if (!coursesError && coursesData) {
        setCourses(coursesData as InstructorCourse[]);
      }
    } catch (error) {
      console.error('Error fetching instructor data:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const handleCreateCourse = async () => {
    if (!instructor) return;
    
    if (!newCourse.title || !newCourse.category) {
      toast.error('Please fill in all required fields');
      return;
    }

    setIsCreatingCourse(true);

    try {
      const { data, error } = await supabase
        .from('instructor_courses')
        .insert({
          instructor_id: instructor.id,
          title: newCourse.title,
          description: newCourse.description,
          category: newCourse.category,
          duration: newCourse.duration,
          level: newCourse.level,
          price: newCourse.price,
        })
        .select()
        .single();

      if (error) throw error;

      setCourses([data as InstructorCourse, ...courses]);
      setShowCreateCourse(false);
      setNewCourse({
        title: '',
        description: '',
        category: '',
        duration: '',
        level: 'beginner',
        price: 0,
      });
      toast.success('Course created successfully!');
    } catch (error: any) {
      toast.error(error.message || 'Failed to create course');
    } finally {
      setIsCreatingCourse(false);
    }
  };

  const handleDeleteCourse = async (courseId: string) => {
    try {
      const { error } = await supabase
        .from('instructor_courses')
        .delete()
        .eq('id', courseId);

      if (error) throw error;

      setCourses(courses.filter(c => c.id !== courseId));
      toast.success('Course deleted successfully');
    } catch (error: any) {
      toast.error(error.message || 'Failed to delete course');
    }
  };

  const handleSignOut = async () => {
    await supabase.auth.signOut();
    navigate('/');
  };

  const togglePublishCourse = async (course: InstructorCourse) => {
    try {
      const { error } = await supabase
        .from('instructor_courses')
        .update({ is_published: !course.is_published })
        .eq('id', course.id);

      if (error) throw error;

      setCourses(courses.map(c => 
        c.id === course.id ? { ...c, is_published: !c.is_published } : c
      ));
      toast.success(course.is_published ? 'Course unpublished' : 'Course published!');
    } catch (error: any) {
      toast.error(error.message || 'Failed to update course');
    }
  };

  if (isLoading) {
    return (
      <div className="min-h-screen bg-background flex items-center justify-center">
        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
      </div>
    );
  }

  if (!user) {
    return <Navigate to="/instructor-auth" replace />;
  }

  if (!instructor) {
    return <Navigate to="/instructor-auth" replace />;
  }

  const stats = [
    { 
      label: 'Total Students', 
      value: courses.reduce((sum, c) => sum + c.students_count, 0).toLocaleString(), 
      icon: Users, 
      change: '+12%' 
    },
    { 
      label: 'Active Courses', 
      value: courses.filter(c => c.is_published).length.toString(), 
      icon: BookOpen, 
      change: `${courses.length} total` 
    },
    { 
      label: 'Avg. Rating', 
      value: courses.length > 0 
        ? (courses.reduce((sum, c) => sum + Number(c.rating), 0) / courses.length).toFixed(1) 
        : '0.0', 
      icon: Star, 
      change: 'out of 5' 
    },
    { 
      label: 'Total Revenue', 
      value: `$${courses.reduce((sum, c) => sum + (Number(c.price) * c.students_count), 0).toLocaleString()}`, 
      icon: DollarSign, 
      change: 'all time' 
    },
  ];

  return (
    <div className="min-h-screen bg-background">
      <Navbar />

      <div className="container mx-auto px-4 pt-20 pb-16">
        {/* Header */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          className="mb-8"
        >
          <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
              <h1 className="text-3xl font-bold text-foreground mb-2">
                Welcome back, {instructor.name}
              </h1>
              <p className="text-muted-foreground">
                {instructor.specialty} • {instructor.is_approved ? 'Verified Instructor' : 'Pending Verification'}
              </p>
            </div>
            <div className="flex gap-3">
              <Button variant="outline" onClick={() => navigate('/instructor-profile')}>
                <Settings className="w-4 h-4 mr-2" />
                Profile
              </Button>
              <Button variant="outline" onClick={handleSignOut}>
                Sign Out
              </Button>
              <Button onClick={() => setShowCreateCourse(true)}>
                <Plus className="w-4 h-4 mr-2" />
                Create Course
              </Button>
            </div>
          </div>
        </motion.div>

        {/* Stats Grid */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.1 }}
          className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8"
        >
          {stats.map((stat, index) => (
            <Card key={index} className="border-border/50">
              <CardContent className="pt-6">
                <div className="flex items-start justify-between">
                  <div>
                    <p className="text-sm text-muted-foreground mb-1">{stat.label}</p>
                    <p className="text-3xl font-bold text-foreground">{stat.value}</p>
                  </div>
                  <div className="p-2 rounded-lg bg-primary/10">
                    <stat.icon className="w-5 h-5 text-primary" />
                  </div>
                </div>
                <div className="flex items-center gap-1 mt-2">
                  <span className="text-sm text-muted-foreground">{stat.change}</span>
                </div>
              </CardContent>
            </Card>
          ))}
        </motion.div>

        {/* Main Content */}
        <Tabs value={activeTab} onValueChange={setActiveTab} className="space-y-6">
          <TabsList>
            <TabsTrigger value="overview">Overview</TabsTrigger>
            <TabsTrigger value="courses">My Courses</TabsTrigger>
            <TabsTrigger value="analytics">Analytics</TabsTrigger>
          </TabsList>

          <TabsContent value="overview" className="space-y-6">
            {courses.length === 0 ? (
              <Card className="border-border/50">
                <CardContent className="py-16 text-center">
                  <BookOpen className="w-16 h-16 text-muted-foreground mx-auto mb-4" />
                  <h3 className="text-xl font-medium text-foreground mb-2">No Courses Yet</h3>
                  <p className="text-muted-foreground max-w-md mx-auto mb-6">
                    Start sharing your expertise by creating your first course.
                  </p>
                  <Button onClick={() => setShowCreateCourse(true)}>
                    <Plus className="w-4 h-4 mr-2" />
                    Create Your First Course
                  </Button>
                </CardContent>
              </Card>
            ) : (
              <Card className="border-border/50">
                <CardHeader className="flex flex-row items-center justify-between">
                  <CardTitle>Course Performance</CardTitle>
                  <Button variant="ghost" size="sm" onClick={() => setActiveTab('courses')}>
                    View All
                  </Button>
                </CardHeader>
                <CardContent>
                  <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {courses.slice(0, 3).map((course) => (
                      <div
                        key={course.id}
                        className="flex gap-4 p-3 bg-muted/30 rounded-xl"
                      >
                        <div className="w-20 h-20 bg-primary/10 rounded-lg flex items-center justify-center">
                          <BookOpen className="w-8 h-8 text-primary" />
                        </div>
                        <div className="flex-1 min-w-0">
                          <h4 className="font-medium text-foreground truncate">{course.title}</h4>
                          <div className="flex items-center gap-2 mt-1 text-sm text-muted-foreground">
                            <Users className="w-3 h-3" />
                            <span>{course.students_count}</span>
                            <Star className="w-3 h-3 ml-1 text-amber-500" />
                            <span>{course.rating}</span>
                          </div>
                          <Badge variant={course.is_published ? 'default' : 'secondary'} className="mt-2">
                            {course.is_published ? 'Published' : 'Draft'}
                          </Badge>
                        </div>
                      </div>
                    ))}
                  </div>
                </CardContent>
              </Card>
            )}
          </TabsContent>

          <TabsContent value="courses" className="space-y-6">
            <div className="flex items-center justify-between">
              <h2 className="text-2xl font-medium text-foreground">My Courses</h2>
              <Button onClick={() => setShowCreateCourse(true)}>
                <Plus className="w-4 h-4 mr-2" />
                Create New Course
              </Button>
            </div>

            {courses.length === 0 ? (
              <Card className="border-border/50">
                <CardContent className="py-16 text-center">
                  <BookOpen className="w-16 h-16 text-muted-foreground mx-auto mb-4" />
                  <h3 className="text-xl font-medium text-foreground mb-2">No Courses Yet</h3>
                  <p className="text-muted-foreground max-w-md mx-auto">
                    Create your first course to start teaching.
                  </p>
                </CardContent>
              </Card>
            ) : (
              <div className="grid gap-4">
                {courses.map((course) => (
                  <Card key={course.id} className="border-border/50">
                    <CardContent className="p-4">
                      <div className="flex flex-col md:flex-row gap-4">
                        <div className="w-full md:w-40 h-32 bg-primary/10 rounded-xl flex items-center justify-center">
                          <BookOpen className="w-12 h-12 text-primary" />
                        </div>
                        <div className="flex-1">
                          <div className="flex items-start justify-between">
                            <div>
                              <div className="flex items-center gap-2 mb-2">
                                <h3 className="text-lg font-medium text-foreground">
                                  {course.title}
                                </h3>
                                <Badge variant={course.is_published ? 'default' : 'secondary'}>
                                  {course.is_published ? 'Published' : 'Draft'}
                                </Badge>
                              </div>
                              <p className="text-sm text-muted-foreground">
                                {course.category} • {course.level} • {course.duration || 'Duration not set'}
                              </p>
                              {course.description && (
                                <p className="text-sm text-muted-foreground mt-2 line-clamp-2">
                                  {course.description}
                                </p>
                              )}
                            </div>
                            <DropdownMenu>
                              <DropdownMenuTrigger asChild>
                                <Button variant="ghost" size="sm">
                                  <MoreVertical className="w-4 h-4" />
                                </Button>
                              </DropdownMenuTrigger>
                              <DropdownMenuContent align="end">
                                <DropdownMenuItem onClick={() => togglePublishCourse(course)}>
                                  <Eye className="w-4 h-4 mr-2" />
                                  {course.is_published ? 'Unpublish' : 'Publish'}
                                </DropdownMenuItem>
                                <DropdownMenuItem className="text-destructive" onClick={() => handleDeleteCourse(course.id)}>
                                  <Trash2 className="w-4 h-4 mr-2" />
                                  Delete
                                </DropdownMenuItem>
                              </DropdownMenuContent>
                            </DropdownMenu>
                          </div>

                          <div className="grid grid-cols-3 gap-4 mt-4">
                            <div>
                              <p className="text-2xl font-bold text-foreground">
                                {course.students_count}
                              </p>
                              <p className="text-sm text-muted-foreground">Students</p>
                            </div>
                            <div>
                              <div className="flex items-center gap-1">
                                <Star className="w-4 h-4 text-amber-500 fill-amber-500" />
                                <span className="text-2xl font-bold text-foreground">{course.rating}</span>
                              </div>
                              <p className="text-sm text-muted-foreground">Rating</p>
                            </div>
                            <div>
                              <p className="text-2xl font-bold text-foreground">
                                ${Number(course.price).toFixed(2)}
                              </p>
                              <p className="text-sm text-muted-foreground">Price</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </CardContent>
                  </Card>
                ))}
              </div>
            )}
          </TabsContent>

          <TabsContent value="analytics">
            <Card className="border-border/50">
              <CardContent className="py-16 text-center">
                <BarChart3 className="w-16 h-16 text-muted-foreground mx-auto mb-4" />
                <h3 className="text-xl font-medium text-foreground mb-2">Analytics Coming Soon</h3>
                <p className="text-muted-foreground max-w-md mx-auto">
                  Detailed analytics including student engagement, revenue trends, and course performance
                  will be available here.
                </p>
              </CardContent>
            </Card>
          </TabsContent>
        </Tabs>
      </div>

      {/* Create Course Dialog */}
      <Dialog open={showCreateCourse} onOpenChange={setShowCreateCourse}>
        <DialogContent className="sm:max-w-lg">
          <DialogHeader>
            <DialogTitle>Create New Course</DialogTitle>
            <DialogDescription>
              Fill in the details to create a new course.
            </DialogDescription>
          </DialogHeader>
          <div className="space-y-4">
            <div className="space-y-2">
              <Label htmlFor="course-title">Course Title *</Label>
              <Input
                id="course-title"
                placeholder="e.g., Complete Yoga for Beginners"
                value={newCourse.title}
                onChange={(e) => setNewCourse({ ...newCourse, title: e.target.value })}
              />
            </div>
            <div className="space-y-2">
              <Label htmlFor="course-description">Description</Label>
              <Textarea
                id="course-description"
                placeholder="Describe what students will learn..."
                value={newCourse.description}
                onChange={(e) => setNewCourse({ ...newCourse, description: e.target.value })}
                rows={3}
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div className="space-y-2">
                <Label htmlFor="course-category">Category *</Label>
                <Select
                  value={newCourse.category}
                  onValueChange={(value) => setNewCourse({ ...newCourse, category: value })}
                >
                  <SelectTrigger>
                    <SelectValue placeholder="Select category" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="yoga">Yoga</SelectItem>
                    <SelectItem value="meditation">Meditation</SelectItem>
                    <SelectItem value="fitness">Fitness</SelectItem>
                    <SelectItem value="wellness">Wellness</SelectItem>
                    <SelectItem value="nutrition">Nutrition</SelectItem>
                  </SelectContent>
                </Select>
              </div>
              <div className="space-y-2">
                <Label htmlFor="course-level">Level</Label>
                <Select
                  value={newCourse.level}
                  onValueChange={(value) => setNewCourse({ ...newCourse, level: value })}
                >
                  <SelectTrigger>
                    <SelectValue placeholder="Select level" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="beginner">Beginner</SelectItem>
                    <SelectItem value="intermediate">Intermediate</SelectItem>
                    <SelectItem value="advanced">Advanced</SelectItem>
                  </SelectContent>
                </Select>
              </div>
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div className="space-y-2">
                <Label htmlFor="course-duration">Duration</Label>
                <Input
                  id="course-duration"
                  placeholder="e.g., 4 weeks"
                  value={newCourse.duration}
                  onChange={(e) => setNewCourse({ ...newCourse, duration: e.target.value })}
                />
              </div>
              <div className="space-y-2">
                <Label htmlFor="course-price">Price ($)</Label>
                <Input
                  id="course-price"
                  type="number"
                  min="0"
                  placeholder="0.00"
                  value={newCourse.price}
                  onChange={(e) => setNewCourse({ ...newCourse, price: parseFloat(e.target.value) || 0 })}
                />
              </div>
            </div>
            <div className="flex justify-end gap-3 pt-4">
              <Button variant="outline" onClick={() => setShowCreateCourse(false)}>
                Cancel
              </Button>
              <Button onClick={handleCreateCourse} disabled={isCreatingCourse}>
                {isCreatingCourse ? 'Creating...' : 'Create Course'}
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
};

export default InstructorDashboard;
