import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import { supabase } from '@/integrations/supabase/client';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Badge } from '@/components/ui/badge';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { toast } from 'sonner';
import { 
  User, Settings, BookOpen, Star, Users, Clock, 
  Camera, Save, Loader2, GraduationCap, Award, Mail
} from 'lucide-react';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';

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
  created_at: string;
}

interface InstructorCourse {
  id: string;
  title: string;
  students_count: number;
  rating: number;
  is_published: boolean;
}

const InstructorProfile = () => {
  const navigate = useNavigate();
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [instructor, setInstructor] = useState<Instructor | null>(null);
  const [courses, setCourses] = useState<InstructorCourse[]>([]);
  const [formData, setFormData] = useState({
    name: '',
    specialty: '',
    bio: '',
    experience: '',
    email: '',
  });

  useEffect(() => {
    checkAuth();
  }, []);

  const checkAuth = async () => {
    const { data: { session } } = await supabase.auth.getSession();
    
    if (!session?.user) {
      navigate('/instructor-auth');
      return;
    }

    await fetchInstructorData(session.user.id);
  };

  const fetchInstructorData = async (userId: string) => {
    try {
      const { data: instructorData, error: instructorError } = await supabase
        .from('instructors')
        .select('*')
        .eq('user_id', userId)
        .single();

      if (instructorError || !instructorData) {
        navigate('/instructor-auth');
        return;
      }

      setInstructor(instructorData as Instructor);
      setFormData({
        name: instructorData.name || '',
        specialty: instructorData.specialty || '',
        bio: instructorData.bio || '',
        experience: instructorData.experience || '',
        email: instructorData.email || '',
      });

      // Fetch courses
      const { data: coursesData } = await supabase
        .from('instructor_courses')
        .select('id, title, students_count, rating, is_published')
        .eq('instructor_id', instructorData.id);

      if (coursesData) {
        setCourses(coursesData as InstructorCourse[]);
      }
    } catch (error) {
      console.error('Error fetching instructor data:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSave = async () => {
    if (!instructor) return;

    setSaving(true);
    try {
      const { error } = await supabase
        .from('instructors')
        .update({
          name: formData.name,
          specialty: formData.specialty,
          bio: formData.bio,
          experience: formData.experience,
        })
        .eq('id', instructor.id);

      if (error) throw error;

      setInstructor(prev => prev ? { ...prev, ...formData } : null);
      toast.success('Profile updated successfully!');
    } catch (error: any) {
      toast.error(error.message || 'Failed to update profile');
    } finally {
      setSaving(false);
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-background flex items-center justify-center">
        <Loader2 className="w-8 h-8 animate-spin text-primary" />
      </div>
    );
  }

  if (!instructor) {
    return null;
  }

  const totalStudents = courses.reduce((sum, c) => sum + c.students_count, 0);
  const avgRating = courses.length > 0
    ? (courses.reduce((sum, c) => sum + Number(c.rating), 0) / courses.length).toFixed(1)
    : '0.0';
  const publishedCourses = courses.filter(c => c.is_published).length;
  const memberSince = new Date(instructor.created_at).toLocaleDateString('en-US', { 
    month: 'long', 
    year: 'numeric' 
  });

  const getInitials = (name: string) => {
    return name
      .split(' ')
      .map(n => n[0])
      .join('')
      .toUpperCase()
      .slice(0, 2);
  };

  return (
    <div className="min-h-screen bg-background">
      <Navbar />

      {/* Profile Header */}
      <section className="bg-gradient-to-b from-primary/10 to-background pt-24 pb-8">
        <div className="container mx-auto px-4">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            className="flex flex-col md:flex-row items-start md:items-center gap-6"
          >
            <div className="relative group">
              <Avatar className="w-28 h-28 border-4 border-background shadow-lg">
                <AvatarImage src={instructor.image || ''} alt={instructor.name} />
                <AvatarFallback className="text-3xl bg-primary text-primary-foreground">
                  {getInitials(instructor.name)}
                </AvatarFallback>
              </Avatar>
              <button className="absolute bottom-0 right-0 p-2 bg-primary text-primary-foreground rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                <Camera className="w-4 h-4" />
              </button>
            </div>

            <div className="flex-1">
              <div className="flex flex-col md:flex-row md:items-center gap-3 mb-2">
                <h1 className="text-3xl font-bold text-foreground">{instructor.name}</h1>
                <div className="flex gap-2">
                  <Badge className="bg-primary/10 text-primary border-0 gap-1">
                    <GraduationCap className="w-3 h-3" />
                    Instructor
                  </Badge>
                  {instructor.is_approved ? (
                    <Badge variant="secondary" className="gap-1">
                      <Award className="w-3 h-3" />
                      Verified
                    </Badge>
                  ) : (
                    <Badge variant="outline">Pending Verification</Badge>
                  )}
                </div>
              </div>
              <p className="text-muted-foreground mb-1">{instructor.specialty}</p>
              <p className="text-sm text-muted-foreground">Member since {memberSince}</p>
            </div>

            <div className="flex gap-3">
              <Button variant="outline" onClick={() => navigate('/instructor-dashboard')}>
                <BookOpen className="w-4 h-4 mr-2" />
                Dashboard
              </Button>
            </div>
          </motion.div>

          {/* Stats */}
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.1 }}
            className="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8"
          >
            <Card className="border-border/50">
              <CardContent className="pt-6">
                <div className="flex items-center gap-3">
                  <div className="p-2 rounded-lg bg-primary/10">
                    <Users className="w-5 h-5 text-primary" />
                  </div>
                  <div>
                    <p className="text-2xl font-bold">{totalStudents}</p>
                    <p className="text-sm text-muted-foreground">Total Students</p>
                  </div>
                </div>
              </CardContent>
            </Card>
            <Card className="border-border/50">
              <CardContent className="pt-6">
                <div className="flex items-center gap-3">
                  <div className="p-2 rounded-lg bg-amber-500/10">
                    <Star className="w-5 h-5 text-amber-500" />
                  </div>
                  <div>
                    <p className="text-2xl font-bold">{avgRating}</p>
                    <p className="text-sm text-muted-foreground">Avg Rating</p>
                  </div>
                </div>
              </CardContent>
            </Card>
            <Card className="border-border/50">
              <CardContent className="pt-6">
                <div className="flex items-center gap-3">
                  <div className="p-2 rounded-lg bg-secondary">
                    <BookOpen className="w-5 h-5 text-foreground" />
                  </div>
                  <div>
                    <p className="text-2xl font-bold">{publishedCourses}</p>
                    <p className="text-sm text-muted-foreground">Active Courses</p>
                  </div>
                </div>
              </CardContent>
            </Card>
            <Card className="border-border/50">
              <CardContent className="pt-6">
                <div className="flex items-center gap-3">
                  <div className="p-2 rounded-lg bg-primary/10">
                    <Clock className="w-5 h-5 text-primary" />
                  </div>
                  <div>
                    <p className="text-2xl font-bold">{instructor.experience || 'N/A'}</p>
                    <p className="text-sm text-muted-foreground">Experience</p>
                  </div>
                </div>
              </CardContent>
            </Card>
          </motion.div>
        </div>
      </section>

      {/* Main Content */}
      <section className="py-8">
        <div className="container mx-auto px-4">
          <Tabs defaultValue="profile" className="space-y-8">
            <TabsList className="bg-muted/50 p-1 rounded-full w-fit">
              <TabsTrigger value="profile" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <User className="w-4 h-4 mr-2" />
                Profile
              </TabsTrigger>
              <TabsTrigger value="courses" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <BookOpen className="w-4 h-4 mr-2" />
                My Courses
              </TabsTrigger>
              <TabsTrigger value="settings" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <Settings className="w-4 h-4 mr-2" />
                Settings
              </TabsTrigger>
            </TabsList>

            {/* Profile Tab */}
            <TabsContent value="profile" className="space-y-6">
              <Card className="border-border/50">
                <CardHeader>
                  <CardTitle>Edit Profile</CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                  <div className="grid md:grid-cols-2 gap-6">
                    <div className="space-y-2">
                      <Label htmlFor="name">Full Name</Label>
                      <Input
                        id="name"
                        value={formData.name}
                        onChange={(e) => setFormData(prev => ({ ...prev, name: e.target.value }))}
                        placeholder="Your full name"
                      />
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="specialty">Specialty</Label>
                      <Input
                        id="specialty"
                        value={formData.specialty}
                        onChange={(e) => setFormData(prev => ({ ...prev, specialty: e.target.value }))}
                        placeholder="e.g., Yoga, Meditation, Fitness"
                      />
                    </div>
                  </div>

                  <div className="grid md:grid-cols-2 gap-6">
                    <div className="space-y-2">
                      <Label htmlFor="experience">Experience</Label>
                      <Input
                        id="experience"
                        value={formData.experience}
                        onChange={(e) => setFormData(prev => ({ ...prev, experience: e.target.value }))}
                        placeholder="e.g., 5+ years"
                      />
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="email">Email</Label>
                      <div className="relative">
                        <Mail className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                        <Input
                          id="email"
                          value={formData.email}
                          disabled
                          className="pl-10 bg-muted"
                        />
                      </div>
                    </div>
                  </div>

                  <div className="space-y-2">
                    <Label htmlFor="bio">Bio</Label>
                    <Textarea
                      id="bio"
                      value={formData.bio}
                      onChange={(e) => setFormData(prev => ({ ...prev, bio: e.target.value }))}
                      placeholder="Tell students about yourself, your teaching philosophy, and what makes your classes special..."
                      rows={5}
                    />
                  </div>

                  <div className="flex justify-end">
                    <Button onClick={handleSave} disabled={saving}>
                      {saving ? (
                        <Loader2 className="w-4 h-4 mr-2 animate-spin" />
                      ) : (
                        <Save className="w-4 h-4 mr-2" />
                      )}
                      Save Changes
                    </Button>
                  </div>
                </CardContent>
              </Card>
            </TabsContent>

            {/* Courses Tab */}
            <TabsContent value="courses" className="space-y-6">
              {courses.length === 0 ? (
                <Card className="border-border/50">
                  <CardContent className="py-16 text-center">
                    <BookOpen className="w-16 h-16 text-muted-foreground mx-auto mb-4" />
                    <h3 className="text-xl font-medium text-foreground mb-2">No Courses Yet</h3>
                    <p className="text-muted-foreground mb-6">Create your first course to start teaching</p>
                    <Button onClick={() => navigate('/instructor-dashboard')}>
                      Go to Dashboard
                    </Button>
                  </CardContent>
                </Card>
              ) : (
                <div className="grid md:grid-cols-2 gap-4">
                  {courses.map((course) => (
                    <Card key={course.id} className="border-border/50">
                      <CardContent className="p-4">
                        <div className="flex justify-between items-start">
                          <div>
                            <h3 className="font-medium text-foreground">{course.title}</h3>
                            <div className="flex items-center gap-4 mt-2 text-sm text-muted-foreground">
                              <span className="flex items-center gap-1">
                                <Users className="w-4 h-4" />
                                {course.students_count} students
                              </span>
                              <span className="flex items-center gap-1">
                                <Star className="w-4 h-4 text-amber-500" />
                                {course.rating}
                              </span>
                            </div>
                          </div>
                          <Badge variant={course.is_published ? 'default' : 'secondary'}>
                            {course.is_published ? 'Published' : 'Draft'}
                          </Badge>
                        </div>
                      </CardContent>
                    </Card>
                  ))}
                </div>
              )}
            </TabsContent>

            {/* Settings Tab */}
            <TabsContent value="settings" className="space-y-6">
              <Card className="border-border/50">
                <CardHeader>
                  <CardTitle>Account Settings</CardTitle>
                </CardHeader>
                <CardContent className="space-y-4">
                  <p className="text-muted-foreground">
                    Account settings and preferences coming soon.
                  </p>
                </CardContent>
              </Card>
            </TabsContent>
          </Tabs>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default InstructorProfile;