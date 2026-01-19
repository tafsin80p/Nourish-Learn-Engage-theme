import { useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { 
  Play, Clock, Users, Star, CheckCircle, Lock, ChevronDown, ChevronUp,
  Award, Globe, FileText, Download, MessageCircle, Heart, Share2, ArrowLeft
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Progress } from '@/components/ui/progress';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';

import courseYoga from '@/assets/course-yoga.jpg';

interface Lesson {
  id: number;
  title: string;
  duration: string;
  isCompleted: boolean;
  isLocked: boolean;
  type: 'video' | 'quiz' | 'assignment';
}

interface Section {
  id: number;
  title: string;
  lessons: Lesson[];
  duration: string;
}

const CourseDetail = () => {
  const { id } = useParams();
  const [expandedSections, setExpandedSections] = useState<number[]>([1]);
  const [isWishlisted, setIsWishlisted] = useState(false);
  const [isPlaying, setIsPlaying] = useState(false);

  // Mock course data
  const course = {
    id: Number(id),
    title: 'Complete Yoga Foundations',
    subtitle: 'Master the fundamentals of yoga and build a sustainable practice',
    instructor: {
      name: 'Sarah Mitchell',
      avatar: '',
      title: 'Certified Yoga Instructor',
      bio: '15+ years of teaching experience with over 50,000 students worldwide',
      courses: 12,
      students: 45000,
      rating: 4.9,
    },
    image: courseYoga,
    video: 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
    duration: '8 hours',
    lessons: 42,
    students: 2345,
    rating: 4.9,
    reviews: 456,
    price: 49,
    originalPrice: 99,
    level: 'Beginner',
    language: 'English',
    lastUpdated: 'December 2024',
    description: `This comprehensive yoga course is designed for absolute beginners who want to build a strong foundation in yoga practice. You'll learn proper alignment, breathing techniques, and essential poses that will serve you throughout your yoga journey.

Whether you're looking to improve flexibility, reduce stress, or simply find a mindful movement practice, this course provides everything you need to get started safely and effectively.`,
    whatYouLearn: [
      'Master 50+ foundational yoga poses with proper alignment',
      'Develop a consistent home practice routine',
      'Learn breathing techniques (Pranayama) for stress relief',
      'Understand yoga philosophy and its modern applications',
      'Build core strength and improve flexibility',
      'Create personalized sequences for your goals',
    ],
    requirements: [
      'No prior yoga experience needed',
      'A yoga mat (or soft surface)',
      'Comfortable clothing',
      'Open mind and willingness to learn',
    ],
  };

  const curriculum: Section[] = [
    {
      id: 1,
      title: 'Getting Started with Yoga',
      duration: '45 min',
      lessons: [
        { id: 1, title: 'Welcome to Your Yoga Journey', duration: '5:30', isCompleted: true, isLocked: false, type: 'video' },
        { id: 2, title: 'Setting Up Your Practice Space', duration: '8:15', isCompleted: true, isLocked: false, type: 'video' },
        { id: 3, title: 'Essential Equipment Guide', duration: '6:45', isCompleted: false, isLocked: false, type: 'video' },
        { id: 4, title: 'Understanding Your Body', duration: '12:00', isCompleted: false, isLocked: false, type: 'video' },
        { id: 5, title: 'Module Quiz', duration: '10 questions', isCompleted: false, isLocked: false, type: 'quiz' },
      ],
    },
    {
      id: 2,
      title: 'Breathing Fundamentals',
      duration: '1 hr 15 min',
      lessons: [
        { id: 6, title: 'Introduction to Pranayama', duration: '10:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 7, title: 'Diaphragmatic Breathing', duration: '15:30', isCompleted: false, isLocked: true, type: 'video' },
        { id: 8, title: 'Ujjayi Breath Practice', duration: '12:45', isCompleted: false, isLocked: true, type: 'video' },
        { id: 9, title: 'Breathing for Stress Relief', duration: '18:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 10, title: 'Practice Assignment', duration: '20 min', isCompleted: false, isLocked: true, type: 'assignment' },
      ],
    },
    {
      id: 3,
      title: 'Standing Poses',
      duration: '2 hr 30 min',
      lessons: [
        { id: 11, title: 'Mountain Pose (Tadasana)', duration: '8:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 12, title: 'Warrior I & II', duration: '20:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 13, title: 'Triangle Pose', duration: '15:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 14, title: 'Tree Pose & Balance', duration: '18:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 15, title: 'Standing Flow Sequence', duration: '25:00', isCompleted: false, isLocked: true, type: 'video' },
      ],
    },
    {
      id: 4,
      title: 'Floor Poses & Relaxation',
      duration: '2 hr',
      lessons: [
        { id: 16, title: 'Seated Poses Introduction', duration: '12:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 17, title: 'Forward Folds & Hip Openers', duration: '22:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 18, title: 'Gentle Backbends', duration: '18:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 19, title: 'Restorative Poses', duration: '20:00', isCompleted: false, isLocked: true, type: 'video' },
        { id: 20, title: 'Savasana & Meditation', duration: '15:00', isCompleted: false, isLocked: true, type: 'video' },
      ],
    },
  ];

  const toggleSection = (sectionId: number) => {
    setExpandedSections(prev => 
      prev.includes(sectionId) 
        ? prev.filter(id => id !== sectionId)
        : [...prev, sectionId]
    );
  };

  const completedLessons = curriculum.flatMap(s => s.lessons).filter(l => l.isCompleted).length;
  const totalLessons = curriculum.flatMap(s => s.lessons).length;
  const progress = (completedLessons / totalLessons) * 100;

  return (
    <div className="min-h-screen bg-background">
      <Navbar />
      
      <main className="pt-20">
        {/* Hero Section */}
        <section className="bg-gradient-to-b from-muted/50 to-background">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <Link to="/courses" className="inline-flex items-center gap-2 text-muted-foreground hover:text-foreground mb-6">
              <ArrowLeft className="w-4 h-4" />
              Back to Courses
            </Link>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
              {/* Course Info */}
              <div className="lg:col-span-2 space-y-6">
                <div className="flex items-center gap-2">
                  <Badge className="bg-primary/20 text-primary">Yoga</Badge>
                  <Badge variant="outline">{course.level}</Badge>
                </div>
                <h1 className="heading-section text-foreground">{course.title}</h1>
                <p className="text-xl text-muted-foreground">{course.subtitle}</p>

                {/* Stats */}
                <div className="flex flex-wrap items-center gap-6">
                  <div className="flex items-center gap-2">
                    <Star className="w-5 h-5 fill-amber-400 text-amber-400" />
                    <span className="font-medium">{course.rating}</span>
                    <span className="text-muted-foreground">({course.reviews} reviews)</span>
                  </div>
                  <div className="flex items-center gap-2 text-muted-foreground">
                    <Users className="w-5 h-5" />
                    {course.students.toLocaleString()} students
                  </div>
                  <div className="flex items-center gap-2 text-muted-foreground">
                    <Clock className="w-5 h-5" />
                    {course.duration}
                  </div>
                  <div className="flex items-center gap-2 text-muted-foreground">
                    <Globe className="w-5 h-5" />
                    {course.language}
                  </div>
                </div>

                {/* Instructor */}
                <div className="flex items-center gap-4">
                  <Avatar className="w-12 h-12">
                    <AvatarImage src={course.instructor.avatar} />
                    <AvatarFallback className="bg-primary/20 text-primary font-serif">SM</AvatarFallback>
                  </Avatar>
                  <div>
                    <p className="font-medium text-foreground">{course.instructor.name}</p>
                    <p className="text-sm text-muted-foreground">{course.instructor.title}</p>
                  </div>
                </div>

                {/* Course Preview Video/Image - Main Content */}
                <div className="relative aspect-video rounded-xl overflow-hidden bg-black">
                  {isPlaying ? (
                    <video
                      src={course.video}
                      controls
                      autoPlay
                      className="w-full h-full object-contain"
                      onEnded={() => setIsPlaying(false)}
                    >
                      Your browser does not support the video tag.
                    </video>
                  ) : (
                    <div 
                      className="relative w-full h-full cursor-pointer group"
                      onClick={() => setIsPlaying(true)}
                    >
                      <img 
                        src={course.image} 
                        alt={course.title} 
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                      />
                      <div className="absolute inset-0 bg-black/30 group-hover:bg-black/40 transition-colors flex items-center justify-center">
                        <button className="w-20 h-20 rounded-full bg-white/90 flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg">
                          <Play className="w-8 h-8 text-primary ml-1" />
                        </button>
                      </div>
                      <span className="absolute bottom-4 left-4 text-white text-sm bg-black/60 px-3 py-1.5 rounded-md">
                        Click to Play Preview
                      </span>
                    </div>
                  )}
                </div>
              </div>

              {/* Course Card */}
              <div className="lg:col-span-1">
                <div className="bg-card rounded-2xl border border-border/50 shadow-lg overflow-hidden sticky top-28">
                  <div className="p-6">
                    {/* Price */}
                    <div className="flex items-center gap-3 mb-6">
                      <span className="font-serif text-4xl font-medium text-foreground">${course.price}</span>
                      {course.originalPrice && (
                        <>
                          <span className="text-xl text-muted-foreground line-through">${course.originalPrice}</span>
                          <Badge className="bg-olive text-white">50% OFF</Badge>
                        </>
                      )}
                    </div>

                    {/* Progress (if enrolled) */}
                    <div className="mb-6">
                      <div className="flex items-center justify-between text-sm mb-2">
                        <span className="text-muted-foreground">Your Progress</span>
                        <span className="font-medium">{completedLessons}/{totalLessons} lessons</span>
                      </div>
                      <Progress value={progress} className="h-2" />
                    </div>

                    {/* CTA Buttons */}
                    <div className="space-y-3">
                      <Button className="w-full btn-primary h-12 text-base">
                        Continue Learning
                      </Button>
                      <div className="flex gap-3">
                        <Button 
                          variant="outline" 
                          className="flex-1"
                          onClick={() => setIsWishlisted(!isWishlisted)}
                        >
                          <Heart className={`w-4 h-4 mr-2 ${isWishlisted ? 'fill-primary text-primary' : ''}`} />
                          Wishlist
                        </Button>
                        <Button variant="outline" className="flex-1">
                          <Share2 className="w-4 h-4 mr-2" />
                          Share
                        </Button>
                      </div>
                    </div>

                    {/* Features */}
                    <div className="mt-6 pt-6 border-t border-border/50 space-y-3">
                      <div className="flex items-center gap-3 text-sm">
                        <Clock className="w-4 h-4 text-muted-foreground" />
                        <span>{course.duration} of content</span>
                      </div>
                      <div className="flex items-center gap-3 text-sm">
                        <FileText className="w-4 h-4 text-muted-foreground" />
                        <span>{course.lessons} lessons</span>
                      </div>
                      <div className="flex items-center gap-3 text-sm">
                        <Download className="w-4 h-4 text-muted-foreground" />
                        <span>Downloadable resources</span>
                      </div>
                      <div className="flex items-center gap-3 text-sm">
                        <Award className="w-4 h-4 text-muted-foreground" />
                        <span>Certificate of completion</span>
                      </div>
                      <div className="flex items-center gap-3 text-sm">
                        <MessageCircle className="w-4 h-4 text-muted-foreground" />
                        <span>Community access</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* Course Content */}
        <section className="py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="lg:pr-[400px]">
              <Tabs defaultValue="curriculum" className="space-y-8">
                <TabsList className="bg-muted/50 p-1">
                  <TabsTrigger value="curriculum">Curriculum</TabsTrigger>
                  <TabsTrigger value="overview">Overview</TabsTrigger>
                  <TabsTrigger value="instructor">Instructor</TabsTrigger>
                  <TabsTrigger value="reviews">Reviews</TabsTrigger>
                </TabsList>

                {/* Curriculum Tab */}
                <TabsContent value="curriculum" className="space-y-4">
                  <div className="flex items-center justify-between mb-6">
                    <div>
                      <h2 className="font-serif text-2xl font-medium text-foreground">Course Curriculum</h2>
                      <p className="text-muted-foreground mt-1">
                        {curriculum.length} sections • {totalLessons} lessons • {course.duration} total
                      </p>
                    </div>
                    <Button variant="ghost" onClick={() => setExpandedSections(curriculum.map(s => s.id))}>
                      Expand All
                    </Button>
                  </div>

                  {curriculum.map((section) => (
                    <div key={section.id} className="bg-card rounded-xl border border-border/50 overflow-hidden">
                      <button
                        className="w-full flex items-center justify-between p-5 hover:bg-muted/30 transition-colors"
                        onClick={() => toggleSection(section.id)}
                      >
                        <div className="flex items-center gap-4 text-left">
                          {expandedSections.includes(section.id) ? (
                            <ChevronUp className="w-5 h-5 text-muted-foreground" />
                          ) : (
                            <ChevronDown className="w-5 h-5 text-muted-foreground" />
                          )}
                          <div>
                            <h3 className="font-medium text-foreground">{section.title}</h3>
                            <p className="text-sm text-muted-foreground">
                              {section.lessons.length} lessons • {section.duration}
                            </p>
                          </div>
                        </div>
                        <div className="flex items-center gap-2">
                          <span className="text-sm text-muted-foreground">
                            {section.lessons.filter(l => l.isCompleted).length}/{section.lessons.length}
                          </span>
                        </div>
                      </button>

                      {expandedSections.includes(section.id) && (
                        <div className="border-t border-border/50">
                          {section.lessons.map((lesson) => (
                            <div
                              key={lesson.id}
                              className={`flex items-center gap-4 p-4 pl-14 border-b border-border/30 last:border-0 ${
                                lesson.isLocked ? 'opacity-60' : 'hover:bg-muted/30 cursor-pointer'
                              }`}
                            >
                              {lesson.isCompleted ? (
                                <CheckCircle className="w-5 h-5 text-olive" />
                              ) : lesson.isLocked ? (
                                <Lock className="w-5 h-5 text-muted-foreground" />
                              ) : (
                                <Play className="w-5 h-5 text-primary" />
                              )}
                              <div className="flex-1">
                                <p className={`text-sm ${lesson.isCompleted ? 'text-muted-foreground' : 'text-foreground'}`}>
                                  {lesson.title}
                                </p>
                              </div>
                              <div className="flex items-center gap-3">
                                {lesson.type === 'quiz' && (
                                  <Badge variant="outline" className="text-xs">Quiz</Badge>
                                )}
                                {lesson.type === 'assignment' && (
                                  <Badge variant="outline" className="text-xs">Assignment</Badge>
                                )}
                                <span className="text-sm text-muted-foreground">{lesson.duration}</span>
                              </div>
                            </div>
                          ))}
                        </div>
                      )}
                    </div>
                  ))}
                </TabsContent>

                {/* Overview Tab */}
                <TabsContent value="overview" className="space-y-8">
                  <div>
                    <h2 className="font-serif text-2xl font-medium text-foreground mb-4">About This Course</h2>
                    <p className="text-muted-foreground whitespace-pre-line">{course.description}</p>
                  </div>

                  <div>
                    <h3 className="font-serif text-xl font-medium text-foreground mb-4">What You'll Learn</h3>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      {course.whatYouLearn.map((item, index) => (
                        <div key={index} className="flex items-start gap-3">
                          <CheckCircle className="w-5 h-5 text-olive mt-0.5" />
                          <span className="text-muted-foreground">{item}</span>
                        </div>
                      ))}
                    </div>
                  </div>

                  <div>
                    <h3 className="font-serif text-xl font-medium text-foreground mb-4">Requirements</h3>
                    <ul className="space-y-2">
                      {course.requirements.map((item, index) => (
                        <li key={index} className="flex items-start gap-3 text-muted-foreground">
                          <span className="w-1.5 h-1.5 rounded-full bg-primary mt-2" />
                          {item}
                        </li>
                      ))}
                    </ul>
                  </div>
                </TabsContent>

                {/* Instructor Tab */}
                <TabsContent value="instructor">
                  <div className="bg-card rounded-2xl p-8 border border-border/50">
                    <div className="flex items-start gap-6">
                      <Avatar className="w-24 h-24">
                        <AvatarImage src={course.instructor.avatar} />
                        <AvatarFallback className="bg-primary/20 text-primary font-serif text-2xl">SM</AvatarFallback>
                      </Avatar>
                      <div className="flex-1">
                        <h2 className="font-serif text-2xl font-medium text-foreground">{course.instructor.name}</h2>
                        <p className="text-primary mb-4">{course.instructor.title}</p>
                        <div className="flex items-center gap-6 text-sm text-muted-foreground mb-4">
                          <div className="flex items-center gap-2">
                            <Star className="w-4 h-4 fill-amber-400 text-amber-400" />
                            {course.instructor.rating} Rating
                          </div>
                          <div className="flex items-center gap-2">
                            <Users className="w-4 h-4" />
                            {course.instructor.students.toLocaleString()} Students
                          </div>
                          <div className="flex items-center gap-2">
                            <Play className="w-4 h-4" />
                            {course.instructor.courses} Courses
                          </div>
                        </div>
                        <p className="text-muted-foreground">{course.instructor.bio}</p>
                      </div>
                    </div>
                  </div>
                </TabsContent>

                {/* Reviews Tab */}
                <TabsContent value="reviews">
                  <div className="text-center py-12">
                    <h3 className="font-serif text-xl font-medium text-foreground mb-2">Reviews Coming Soon</h3>
                    <p className="text-muted-foreground">Student reviews will appear here after purchase.</p>
                  </div>
                </TabsContent>
              </Tabs>
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};

export default CourseDetail;
