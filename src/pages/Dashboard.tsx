import { useState, useEffect } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';
import { Button } from '@/components/ui/button';
import { Progress } from '@/components/ui/progress';
import { Badge } from '@/components/ui/badge';
import { useAuth } from '@/hooks/useAuth';
import { supabase } from '@/integrations/supabase/client';
import { 
  Flame,
  Clock,
  BookOpen,
  Trophy,
  Target,
  Play,
  ChevronRight,
  Sparkles,
  Calendar,
  Star,
  Loader2
} from 'lucide-react';

import courseYoga from '@/assets/course-yoga.jpg';
import courseMeditation from '@/assets/course-meditation.jpg';
import courseNutrition from '@/assets/course-nutrition.jpg';
import courseSleep from '@/assets/course-sleep.jpg';

interface UserProgress {
  current_streak: number;
  longest_streak: number;
  total_minutes: number;
  classes_completed: number;
  last_practice_date: string | null;
}

interface UserPreferences {
  preferred_categories: string[] | null;
  experience_level: string | null;
  wellness_goals: string[] | null;
  weekly_goal_days: number | null;
  preferred_session_length: number | null;
}

interface Profile {
  first_name: string | null;
  last_name: string | null;
}

interface Course {
  id: number;
  title: string;
  instructor: string;
  category: string;
  image: string;
  duration: string;
  lessons: number;
  rating: number;
  level: 'Beginner' | 'Intermediate' | 'Advanced';
  matchReason?: string;
}

const allCourses: Course[] = [
  {
    id: 1,
    title: 'Complete Yoga Foundations',
    instructor: 'Sarah Mitchell',
    category: 'Yoga',
    image: courseYoga,
    duration: '8 hours',
    lessons: 42,
    rating: 4.9,
    level: 'Beginner',
  },
  {
    id: 2,
    title: 'Mindfulness Meditation Mastery',
    instructor: 'Dr. James Chen',
    category: 'Meditation',
    image: courseMeditation,
    duration: '6 hours',
    lessons: 35,
    rating: 4.8,
    level: 'Beginner',
  },
  {
    id: 3,
    title: 'Holistic Nutrition Guide',
    instructor: 'Emma Rodriguez',
    category: 'Nutrition',
    image: courseNutrition,
    duration: '10 hours',
    lessons: 56,
    rating: 4.7,
    level: 'Intermediate',
  },
  {
    id: 4,
    title: 'Sleep Science & Recovery',
    instructor: 'Dr. Michael Brown',
    category: 'Sleep',
    image: courseSleep,
    duration: '5 hours',
    lessons: 28,
    rating: 4.9,
    level: 'Beginner',
  },
  {
    id: 5,
    title: 'Advanced Vinyasa Flow',
    instructor: 'Sarah Mitchell',
    category: 'Yoga',
    image: courseYoga,
    duration: '12 hours',
    lessons: 68,
    rating: 4.8,
    level: 'Advanced',
  },
  {
    id: 6,
    title: 'Stress Management & Relaxation',
    instructor: 'Dr. James Chen',
    category: 'Mindfulness',
    image: courseMeditation,
    duration: '4 hours',
    lessons: 24,
    rating: 4.6,
    level: 'Beginner',
  },
];

const Dashboard = () => {
  const [loading, setLoading] = useState(true);
  const [profile, setProfile] = useState<Profile | null>(null);
  const [progress, setProgress] = useState<UserProgress | null>(null);
  const [preferences, setPreferences] = useState<UserPreferences | null>(null);
  const [recentSessions, setRecentSessions] = useState<any[]>([]);
  const [weeklyPracticeCount, setWeeklyPracticeCount] = useState(0);

  const { user, loading: authLoading } = useAuth();
  const navigate = useNavigate();

  useEffect(() => {
    if (!authLoading && !user) {
      navigate('/auth');
    }
  }, [user, authLoading, navigate]);

  useEffect(() => {
    if (user) {
      fetchUserData();
    }
  }, [user]);

  const fetchUserData = async () => {
    if (!user) return;

    try {
      // Fetch all data in parallel
      const [profileRes, progressRes, prefsRes, sessionsRes, weeklySessionsRes] = await Promise.all([
        supabase.from('profiles').select('first_name, last_name').eq('user_id', user.id).maybeSingle(),
        supabase.from('user_progress').select('*').eq('user_id', user.id).maybeSingle(),
        supabase.from('user_preferences').select('*').eq('user_id', user.id).maybeSingle(),
        supabase.from('practice_sessions').select('*').eq('user_id', user.id).order('completed_at', { ascending: false }).limit(5),
        supabase.from('practice_sessions').select('id').eq('user_id', user.id).gte('completed_at', new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString()),
      ]);

      if (profileRes.data) setProfile(profileRes.data);
      if (progressRes.data) setProgress(progressRes.data);
      if (prefsRes.data) setPreferences(prefsRes.data);
      if (sessionsRes.data) setRecentSessions(sessionsRes.data);
      if (weeklySessionsRes.data) setWeeklyPracticeCount(weeklySessionsRes.data.length);
    } catch (error) {
      console.error('Error fetching user data:', error);
    } finally {
      setLoading(false);
    }
  };

  const getRecommendedCourses = (): Course[] => {
    let recommendations = [...allCourses];

    // Filter by experience level
    if (preferences?.experience_level) {
      const levelMap: Record<string, string[]> = {
        'beginner': ['Beginner'],
        'intermediate': ['Beginner', 'Intermediate'],
        'advanced': ['Beginner', 'Intermediate', 'Advanced'],
      };
      const allowedLevels = levelMap[preferences.experience_level] || ['Beginner', 'Intermediate', 'Advanced'];
      recommendations = recommendations.filter(c => allowedLevels.includes(c.level));
    }

    // Score courses based on preferences
    recommendations = recommendations.map(course => {
      let matchReason = '';
      
      if (preferences?.preferred_categories?.includes(course.category)) {
        matchReason = `Matches your interest in ${course.category}`;
      } else if (preferences?.wellness_goals?.some(goal => 
        course.category.toLowerCase().includes(goal.toLowerCase()) ||
        course.title.toLowerCase().includes(goal.toLowerCase())
      )) {
        matchReason = 'Aligns with your wellness goals';
      } else if (course.level === 'Beginner' && preferences?.experience_level === 'beginner') {
        matchReason = 'Perfect for beginners';
      } else {
        matchReason = 'Popular with members like you';
      }

      return { ...course, matchReason };
    });

    // Sort by rating and return top 3
    return recommendations.sort((a, b) => b.rating - a.rating).slice(0, 3);
  };

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    const now = new Date();
    const diffTime = Math.abs(now.getTime() - date.getTime());
    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    return date.toLocaleDateString();
  };

  const weeklyGoal = preferences?.weekly_goal_days || 5;
  const weeklyProgress = Math.min((weeklyPracticeCount / weeklyGoal) * 100, 100);

  if (authLoading || loading) {
    return (
      <div className="min-h-screen bg-background flex items-center justify-center">
        <Loader2 className="w-8 h-8 animate-spin text-primary" />
      </div>
    );
  }

  const recommendedCourses = getRecommendedCourses();
  const greeting = profile?.first_name ? `Welcome back, ${profile.first_name}!` : 'Welcome back!';

  return (
    <div className="min-h-screen bg-background">
      <Navbar />

      <main className="pt-24 pb-16">
        {/* Header */}
        <section className="bg-gradient-to-b from-muted/50 to-background py-12">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5 }}
            >
              <h1 className="heading-section text-foreground mb-2">{greeting}</h1>
              <p className="text-lg text-muted-foreground">
                {progress?.current_streak && progress.current_streak > 0
                  ? `You're on a ${progress.current_streak}-day streak! Keep it up! 🔥`
                  : "Ready to start your wellness journey today?"}
              </p>
            </motion.div>
          </div>
        </section>

        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
          {/* Stats Grid */}
          <motion.div 
            className="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6"
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.5, delay: 0.1 }}
          >
            {/* Current Streak */}
            <div className="bg-gradient-to-br from-primary to-accent rounded-2xl p-6 text-primary-foreground relative overflow-hidden">
              <div className="absolute top-0 right-0 opacity-20">
                <Flame className="w-24 h-24 -mt-4 -mr-4" />
              </div>
              <div className="relative z-10">
                <div className="flex items-center gap-2 mb-3">
                  <Flame className="w-5 h-5" />
                  <span className="text-sm font-medium text-primary-foreground/80">Current Streak</span>
                </div>
                <p className="text-4xl lg:text-5xl font-bold mb-1">{progress?.current_streak || 0}</p>
                <p className="text-sm text-primary-foreground/70">days in a row</p>
              </div>
            </div>

            {/* Total Practice Time */}
            <div className="bg-card rounded-2xl p-6 border border-border/50">
              <div className="flex items-center gap-2 mb-3">
                <div className="p-2 rounded-lg bg-primary/10">
                  <Clock className="w-5 h-5 text-primary" />
                </div>
                <span className="text-sm font-medium text-muted-foreground">Total Practice</span>
              </div>
              <p className="text-4xl lg:text-5xl font-bold text-foreground mb-1">
                {Math.floor((progress?.total_minutes || 0) / 60)}h
              </p>
              <p className="text-sm text-muted-foreground">{(progress?.total_minutes || 0) % 60}m total</p>
            </div>

            {/* Classes Completed */}
            <div className="bg-card rounded-2xl p-6 border border-border/50">
              <div className="flex items-center gap-2 mb-3">
                <div className="p-2 rounded-lg bg-secondary">
                  <BookOpen className="w-5 h-5 text-foreground" />
                </div>
                <span className="text-sm font-medium text-muted-foreground">Classes Done</span>
              </div>
              <p className="text-4xl lg:text-5xl font-bold text-foreground mb-1">
                {progress?.classes_completed || 0}
              </p>
              <p className="text-sm text-muted-foreground">completed sessions</p>
            </div>

            {/* Longest Streak */}
            <div className="bg-card rounded-2xl p-6 border border-border/50">
              <div className="flex items-center gap-2 mb-3">
                <div className="p-2 rounded-lg bg-primary/10">
                  <Trophy className="w-5 h-5 text-primary" />
                </div>
                <span className="text-sm font-medium text-muted-foreground">Best Streak</span>
              </div>
              <p className="text-4xl lg:text-5xl font-bold text-foreground mb-1">
                {progress?.longest_streak || 0}
              </p>
              <p className="text-sm text-muted-foreground">days record</p>
            </div>
          </motion.div>

          {/* Weekly Goal Progress */}
          <motion.div 
            className="bg-card rounded-2xl p-6 lg:p-8 border border-border/50"
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.5, delay: 0.2 }}
          >
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
              <div className="flex items-center gap-3">
                <div className="p-3 rounded-xl bg-primary/10">
                  <Target className="w-6 h-6 text-primary" />
                </div>
                <div>
                  <h2 className="text-xl font-semibold text-foreground">Weekly Goal</h2>
                  <p className="text-sm text-muted-foreground">Practice {weeklyGoal} days this week</p>
                </div>
              </div>
              <div className="flex items-center gap-3">
                <span className="text-3xl font-bold text-primary">{weeklyPracticeCount}</span>
                <span className="text-muted-foreground">/ {weeklyGoal} days</span>
              </div>
            </div>

            <Progress value={weeklyProgress} className="h-3 mb-4" />

            <div className="flex items-center justify-between">
              <p className="text-sm text-muted-foreground">
                {weeklyProgress >= 100 
                  ? "🎉 Goal achieved! Amazing work this week!"
                  : `${weeklyGoal - weeklyPracticeCount} more ${weeklyGoal - weeklyPracticeCount === 1 ? 'day' : 'days'} to reach your goal`}
              </p>
              <div className="flex gap-1">
                {Array.from({ length: 7 }).map((_, i) => (
                  <div 
                    key={i}
                    className={`w-8 h-8 rounded-full flex items-center justify-center text-xs font-medium ${
                      i < weeklyPracticeCount 
                        ? 'bg-primary text-primary-foreground' 
                        : 'bg-muted text-muted-foreground'
                    }`}
                  >
                    {['S', 'M', 'T', 'W', 'T', 'F', 'S'][i]}
                  </div>
                ))}
              </div>
            </div>
          </motion.div>

          {/* Two Column Layout */}
          <div className="grid lg:grid-cols-2 gap-8">
            {/* Recent Activity */}
            <motion.div 
              className="bg-card rounded-2xl p-6 border border-border/50"
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5, delay: 0.3 }}
            >
              <div className="flex items-center justify-between mb-6">
                <div className="flex items-center gap-3">
                  <div className="p-2 rounded-lg bg-primary/10">
                    <Calendar className="w-5 h-5 text-primary" />
                  </div>
                  <h2 className="text-xl font-semibold text-foreground">Recent Activity</h2>
                </div>
                <Link to="/profile">
                  <Button variant="ghost" size="sm" className="gap-1">
                    View All
                    <ChevronRight className="w-4 h-4" />
                  </Button>
                </Link>
              </div>

              {recentSessions.length > 0 ? (
                <div className="space-y-3">
                  {recentSessions.map((session, index) => (
                    <div 
                      key={index} 
                      className="flex items-center justify-between p-4 bg-muted/30 rounded-xl hover:bg-muted/50 transition-colors"
                    >
                      <div className="flex items-center gap-4">
                        <div className="p-2 rounded-full bg-primary/10">
                          <Play className="w-4 h-4 text-primary" />
                        </div>
                        <div>
                          <p className="font-medium text-foreground">{session.class_name}</p>
                          <p className="text-sm text-muted-foreground">{formatDate(session.completed_at)}</p>
                        </div>
                      </div>
                      <Badge variant="secondary" className="bg-muted text-muted-foreground">
                        {session.duration_minutes} min
                      </Badge>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="text-center py-8">
                  <Play className="w-12 h-12 text-muted-foreground mx-auto mb-4" />
                  <p className="text-muted-foreground mb-4">No practice sessions yet</p>
                  <Link to="/courses">
                    <Button className="bg-primary text-primary-foreground hover:bg-primary/90">
                      Start Your First Class
                    </Button>
                  </Link>
                </div>
              )}
            </motion.div>

            {/* Personalized Recommendations */}
            <motion.div 
              className="bg-card rounded-2xl p-6 border border-border/50"
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5, delay: 0.4 }}
            >
              <div className="flex items-center justify-between mb-6">
                <div className="flex items-center gap-3">
                  <div className="p-2 rounded-lg bg-primary/10">
                    <Sparkles className="w-5 h-5 text-primary" />
                  </div>
                  <h2 className="text-xl font-semibold text-foreground">Recommended For You</h2>
                </div>
                <Link to="/courses">
                  <Button variant="ghost" size="sm" className="gap-1">
                    Browse All
                    <ChevronRight className="w-4 h-4" />
                  </Button>
                </Link>
              </div>

              <div className="space-y-4">
                {recommendedCourses.map((course) => (
                  <Link 
                    key={course.id}
                    to={`/courses/${course.id}`}
                    className="flex gap-4 p-3 rounded-xl hover:bg-muted/50 transition-colors group"
                  >
                    <img 
                      src={course.image} 
                      alt={course.title}
                      className="w-20 h-20 rounded-xl object-cover"
                    />
                    <div className="flex-1 min-w-0">
                      <div className="flex items-center gap-2 mb-1">
                        <Badge variant="secondary" className="text-xs">
                          {course.category}
                        </Badge>
                        <Badge variant="outline" className="text-xs">
                          {course.level}
                        </Badge>
                      </div>
                      <h3 className="font-medium text-foreground group-hover:text-primary transition-colors truncate">
                        {course.title}
                      </h3>
                      <p className="text-sm text-muted-foreground mb-1">{course.instructor}</p>
                      <div className="flex items-center gap-3 text-sm">
                        <span className="flex items-center gap-1 text-muted-foreground">
                          <Star className="w-3 h-3 fill-amber-400 text-amber-400" />
                          {course.rating}
                        </span>
                        <span className="text-muted-foreground">{course.duration}</span>
                      </div>
                      {course.matchReason && (
                        <p className="text-xs text-primary mt-1 flex items-center gap-1">
                          <Sparkles className="w-3 h-3" />
                          {course.matchReason}
                        </p>
                      )}
                    </div>
                  </Link>
                ))}
              </div>
            </motion.div>
          </div>

          {/* Quick Actions */}
          <motion.div 
            className="bg-gradient-to-r from-primary/10 via-accent/10 to-primary/10 rounded-2xl p-8"
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.5, delay: 0.5 }}
          >
            <div className="text-center mb-6">
              <h2 className="text-2xl font-semibold text-foreground mb-2">Ready for your next session?</h2>
              <p className="text-muted-foreground">Continue building your wellness practice</p>
            </div>
            <div className="flex flex-wrap justify-center gap-4">
              <Link to="/courses">
                <Button size="lg" className="bg-primary text-primary-foreground hover:bg-primary/90 gap-2">
                  <Play className="w-5 h-5" />
                  Start a Class
                </Button>
              </Link>
              <Link to="/profile">
                <Button size="lg" variant="outline" className="gap-2">
                  <Target className="w-5 h-5" />
                  View Progress
                </Button>
              </Link>
            </div>
          </motion.div>
        </div>
      </main>

      <Footer />
    </div>
  );
};

export default Dashboard;
