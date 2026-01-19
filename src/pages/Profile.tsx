import { useState, useEffect } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Progress } from '@/components/ui/progress';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Switch } from '@/components/ui/switch';
import { useAuth } from '@/hooks/useAuth';
import { supabase } from '@/integrations/supabase/client';
import { useToast } from '@/hooks/use-toast';
import { 
  User, 
  Settings, 
  Heart, 
  Trophy, 
  Clock, 
  Play, 
  BookOpen,
  TrendingUp,
  Target,
  Flame,
  Camera,
  Loader2
} from 'lucide-react';

import courseMeditation from '@/assets/course-meditation.jpg';
import courseYoga from '@/assets/course-yoga.jpg';
import courseNutrition from '@/assets/course-nutrition.jpg';
import courseSleep from '@/assets/course-sleep.jpg';

interface Profile {
  first_name: string | null;
  last_name: string | null;
  avatar_url: string | null;
  phone: string | null;
  plan: string | null;
  member_since: string | null;
}

interface UserProgress {
  current_streak: number;
  longest_streak: number;
  total_minutes: number;
  classes_completed: number;
}

interface UserPreferences {
  email_notifications: boolean;
  practice_reminders: boolean;
  newsletter: boolean;
  weekly_goal_days: number;
}

const classImages: Record<string, string> = {
  'yoga': courseYoga,
  'meditation': courseMeditation,
  'nutrition': courseNutrition,
  'sleep': courseSleep,
};

const achievements = [
  { id: 'early_bird', name: 'Early Bird', description: 'Complete 10 morning classes', icon: '🌅' },
  { id: 'streak_7', name: 'Streak Master', description: '7-day practice streak', icon: '🔥' },
  { id: 'meditation_20', name: 'Zen Mind', description: 'Complete 20 meditation sessions', icon: '🧘' },
  { id: 'yoga_beginner', name: 'Flexible Flow', description: 'Complete all beginner yoga series', icon: '🌊' },
  { id: 'century', name: 'Century Club', description: 'Complete 100 classes', icon: '💯' },
  { id: 'night_owl', name: 'Night Owl', description: 'Complete 10 evening classes', icon: '🌙' },
];

const Profile = () => {
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [profile, setProfile] = useState<Profile | null>(null);
  const [progress, setProgress] = useState<UserProgress | null>(null);
  const [preferences, setPreferences] = useState<UserPreferences | null>(null);
  const [earnedAchievements, setEarnedAchievements] = useState<string[]>([]);
  const [recentSessions, setRecentSessions] = useState<any[]>([]);
  const [formData, setFormData] = useState({
    firstName: '',
    lastName: '',
    phone: '',
  });

  const { user, loading: authLoading } = useAuth();
  const navigate = useNavigate();
  const { toast } = useToast();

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
      // Fetch profile
      const { data: profileData } = await supabase
        .from('profiles')
        .select('*')
        .eq('user_id', user.id)
        .single();

      if (profileData) {
        setProfile(profileData);
        setFormData({
          firstName: profileData.first_name || '',
          lastName: profileData.last_name || '',
          phone: profileData.phone || '',
        });
      }

      // Fetch progress
      const { data: progressData } = await supabase
        .from('user_progress')
        .select('*')
        .eq('user_id', user.id)
        .single();

      if (progressData) {
        setProgress(progressData);
      }

      // Fetch preferences
      const { data: prefsData } = await supabase
        .from('user_preferences')
        .select('*')
        .eq('user_id', user.id)
        .single();

      if (prefsData) {
        setPreferences(prefsData);
      }

      // Fetch achievements
      const { data: achievementsData } = await supabase
        .from('user_achievements')
        .select('achievement_id')
        .eq('user_id', user.id);

      if (achievementsData) {
        setEarnedAchievements(achievementsData.map(a => a.achievement_id));
      }

      // Fetch recent sessions
      const { data: sessionsData } = await supabase
        .from('practice_sessions')
        .select('*')
        .eq('user_id', user.id)
        .order('completed_at', { ascending: false })
        .limit(5);

      if (sessionsData) {
        setRecentSessions(sessionsData);
      }
    } catch (error) {
      console.error('Error fetching user data:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSaveProfile = async () => {
    if (!user) return;

    setSaving(true);
    try {
      const { error } = await supabase
        .from('profiles')
        .update({
          first_name: formData.firstName,
          last_name: formData.lastName,
          phone: formData.phone,
        })
        .eq('user_id', user.id);

      if (error) throw error;

      toast({
        title: "Profile updated",
        description: "Your changes have been saved.",
      });

      fetchUserData();
    } catch (error) {
      toast({
        title: "Error",
        description: "Failed to update profile.",
        variant: "destructive",
      });
    } finally {
      setSaving(false);
    }
  };

  const handleTogglePreference = async (key: keyof UserPreferences, value: boolean) => {
    if (!user || !preferences) return;

    try {
      const { error } = await supabase
        .from('user_preferences')
        .update({ [key]: value })
        .eq('user_id', user.id);

      if (error) throw error;

      setPreferences({ ...preferences, [key]: value });
    } catch (error) {
      toast({
        title: "Error",
        description: "Failed to update preference.",
        variant: "destructive",
      });
    }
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

  if (authLoading || loading) {
    return (
      <div className="min-h-screen bg-background flex items-center justify-center">
        <Loader2 className="w-8 h-8 animate-spin text-primary" />
      </div>
    );
  }

  const userInitials = formData.firstName && formData.lastName
    ? `${formData.firstName[0]}${formData.lastName[0]}`
    : user?.email?.[0]?.toUpperCase() || 'U';

  const memberSince = profile?.member_since 
    ? new Date(profile.member_since).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
    : 'Recently joined';

  return (
    <div className="min-h-screen bg-background">
      <Navbar />

      {/* Profile Header */}
      <section className="bg-muted/30 pt-24 pb-8">
        <div className="container-wellness">
          <div className="flex flex-col md:flex-row items-start md:items-center gap-6">
            <div className="relative group">
              <Avatar className="w-24 h-24 md:w-32 md:h-32 border-4 border-background shadow-lg">
                <AvatarImage src={profile?.avatar_url || ''} alt="Profile" />
                <AvatarFallback className="text-2xl bg-primary text-primary-foreground">
                  {userInitials}
                </AvatarFallback>
              </Avatar>
              <button className="absolute bottom-0 right-0 p-2 bg-primary text-primary-foreground rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                <Camera className="w-4 h-4" />
              </button>
            </div>

            <div className="flex-1">
              <div className="flex flex-col md:flex-row md:items-center gap-3 mb-2">
                <h1 className="heading-section">
                  {formData.firstName && formData.lastName 
                    ? `${formData.firstName} ${formData.lastName}`
                    : 'Welcome!'}
                </h1>
                <Badge className="w-fit bg-primary/10 text-primary border-0">
                  {profile?.plan === 'premium' ? 'Premium' : 'Free'} Member
                </Badge>
              </div>
              <p className="text-muted-foreground mb-1">{user?.email}</p>
              <p className="text-sm text-muted-foreground">Member since {memberSince}</p>
            </div>

            <div className="flex gap-3">
              <Button variant="outline" size="sm" className="gap-2">
                <Settings className="w-4 h-4" />
                Settings
              </Button>
            </div>
          </div>

          {/* Quick Stats */}
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
            <div className="bg-card rounded-xl p-4 border border-border/50">
              <div className="flex items-center gap-3">
                <div className="p-2 rounded-lg bg-primary/10">
                  <Flame className="w-5 h-5 text-primary" />
                </div>
                <div>
                  <p className="text-2xl font-bold">{progress?.current_streak || 0}</p>
                  <p className="text-sm text-muted-foreground">Day Streak</p>
                </div>
              </div>
            </div>
            <div className="bg-card rounded-xl p-4 border border-border/50">
              <div className="flex items-center gap-3">
                <div className="p-2 rounded-lg bg-accent/10">
                  <Clock className="w-5 h-5 text-accent" />
                </div>
                <div>
                  <p className="text-2xl font-bold">{Math.floor((progress?.total_minutes || 0) / 60)}h</p>
                  <p className="text-sm text-muted-foreground">Total Practice</p>
                </div>
              </div>
            </div>
            <div className="bg-card rounded-xl p-4 border border-border/50">
              <div className="flex items-center gap-3">
                <div className="p-2 rounded-lg bg-secondary">
                  <BookOpen className="w-5 h-5 text-foreground" />
                </div>
                <div>
                  <p className="text-2xl font-bold">{progress?.classes_completed || 0}</p>
                  <p className="text-sm text-muted-foreground">Classes Done</p>
                </div>
              </div>
            </div>
            <div className="bg-card rounded-xl p-4 border border-border/50">
              <div className="flex items-center gap-3">
                <div className="p-2 rounded-lg bg-primary/10">
                  <Trophy className="w-5 h-5 text-primary" />
                </div>
                <div>
                  <p className="text-2xl font-bold">{earnedAchievements.length}</p>
                  <p className="text-sm text-muted-foreground">Achievements</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Main Content */}
      <section className="section-padding">
        <div className="container-wellness">
          <Tabs defaultValue="overview" className="space-y-8">
            <TabsList className="bg-muted/50 p-1 rounded-full w-fit">
              <TabsTrigger value="overview" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <TrendingUp className="w-4 h-4 mr-2" />
                Overview
              </TabsTrigger>
              <TabsTrigger value="saved" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <Heart className="w-4 h-4 mr-2" />
                Saved Classes
              </TabsTrigger>
              <TabsTrigger value="progress" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <Target className="w-4 h-4 mr-2" />
                Progress
              </TabsTrigger>
              <TabsTrigger value="account" className="rounded-full px-6 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground">
                <User className="w-4 h-4 mr-2" />
                Account
              </TabsTrigger>
            </TabsList>

            {/* Overview Tab */}
            <TabsContent value="overview" className="space-y-8">
              <div className="grid lg:grid-cols-3 gap-8">
                {/* Weekly Goal */}
                <div className="lg:col-span-2 bg-card rounded-2xl p-6 border border-border/50">
                  <div className="flex items-center justify-between mb-6">
                    <h3 className="heading-card">Weekly Progress</h3>
                    <Badge variant="outline" className="gap-1">
                      <Target className="w-3 h-3" />
                      Practice {preferences?.weekly_goal_days || 5} days a week
                    </Badge>
                  </div>

                  <div className="flex items-center justify-between mb-4">
                    <div>
                      <p className="text-sm text-muted-foreground">Weekly Goal Progress</p>
                      <p className="text-lg font-semibold">Keep going!</p>
                    </div>
                  </div>
                  <Progress value={40} className="h-2" />
                </div>

                {/* Current Streak */}
                <div className="bg-gradient-to-br from-primary to-accent rounded-2xl p-6 text-primary-foreground">
                  <div className="flex items-center gap-3 mb-4">
                    <Flame className="w-8 h-8" />
                    <h3 className="heading-card text-primary-foreground">Current Streak</h3>
                  </div>
                  <p className="text-6xl font-bold mb-2">{progress?.current_streak || 0}</p>
                  <p className="text-primary-foreground/80">days in a row</p>
                  <p className="text-sm text-primary-foreground/60 mt-4">
                    {progress?.current_streak ? "Keep it up! You're on fire! 🔥" : "Start your streak today!"}
                  </p>
                </div>
              </div>

              {/* Recent Activity */}
              <div className="bg-card rounded-2xl p-6 border border-border/50">
                <h3 className="heading-card mb-6">Recent Activity</h3>
                {recentSessions.length > 0 ? (
                  <div className="space-y-4">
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
                            <p className="font-medium">{session.class_name}</p>
                            <p className="text-sm text-muted-foreground">
                              {formatDate(session.completed_at)}
                            </p>
                          </div>
                        </div>
                        <div className="flex items-center gap-4">
                          <span className="text-sm text-muted-foreground">{session.duration_minutes} min</span>
                          <Badge variant="secondary" className="bg-primary/10 text-primary border-0">
                            Completed
                          </Badge>
                        </div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <div className="text-center py-8">
                    <p className="text-muted-foreground mb-4">No practice sessions yet</p>
                    <Link to="/courses">
                      <Button className="bg-primary text-primary-foreground">
                        Start Your First Class
                      </Button>
                    </Link>
                  </div>
                )}
              </div>
            </TabsContent>

            {/* Saved Classes Tab */}
            <TabsContent value="saved" className="space-y-6">
              <div className="text-center py-12">
                <Heart className="w-12 h-12 text-muted-foreground mx-auto mb-4" />
                <h3 className="heading-card mb-2">No saved classes yet</h3>
                <p className="text-muted-foreground mb-6">Browse our classes and save your favorites</p>
                <Link to="/courses">
                  <Button className="bg-primary text-primary-foreground">
                    Explore Classes
                  </Button>
                </Link>
              </div>
            </TabsContent>

            {/* Progress Tab */}
            <TabsContent value="progress" className="space-y-8">
              {/* Achievements */}
              <div className="bg-card rounded-2xl p-6 border border-border/50">
                <div className="flex items-center justify-between mb-6">
                  <h3 className="heading-card">Achievements</h3>
                  <span className="text-sm text-muted-foreground">
                    {earnedAchievements.length}/{achievements.length} Earned
                  </span>
                </div>
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                  {achievements.map((achievement) => {
                    const earned = earnedAchievements.includes(achievement.id);
                    return (
                      <div
                        key={achievement.id}
                        className={`p-4 rounded-xl border transition-all ${
                          earned
                            ? 'bg-primary/5 border-primary/20'
                            : 'bg-muted/30 border-border/50 opacity-60'
                        }`}
                      >
                        <div className="flex items-start gap-3">
                          <span className="text-3xl">{achievement.icon}</span>
                          <div>
                            <h4 className="font-semibold">{achievement.name}</h4>
                            <p className="text-sm text-muted-foreground">{achievement.description}</p>
                            {earned && (
                              <Badge className="mt-2 bg-primary/10 text-primary border-0 text-xs">
                                Earned
                              </Badge>
                            )}
                          </div>
                        </div>
                      </div>
                    );
                  })}
                </div>
              </div>

              {/* Stats */}
              <div className="grid md:grid-cols-2 gap-6">
                <div className="bg-card rounded-2xl p-6 border border-border/50">
                  <h3 className="heading-card mb-4">Practice Stats</h3>
                  <div className="space-y-4">
                    <div className="flex justify-between items-center">
                      <span className="text-muted-foreground">Total Practice Time</span>
                      <span className="font-semibold">{Math.floor((progress?.total_minutes || 0) / 60)} hours</span>
                    </div>
                    <div className="flex justify-between items-center">
                      <span className="text-muted-foreground">Classes Completed</span>
                      <span className="font-semibold">{progress?.classes_completed || 0}</span>
                    </div>
                    <div className="flex justify-between items-center">
                      <span className="text-muted-foreground">Longest Streak</span>
                      <span className="font-semibold">{progress?.longest_streak || 0} days</span>
                    </div>
                  </div>
                </div>

                <div className="bg-card rounded-2xl p-6 border border-border/50">
                  <h3 className="heading-card mb-4">Your Goals</h3>
                  <div className="space-y-4">
                    <div className="flex justify-between items-center">
                      <span className="text-muted-foreground">Weekly Goal</span>
                      <span className="font-semibold">{preferences?.weekly_goal_days || 5} days/week</span>
                    </div>
                  </div>
                </div>
              </div>
            </TabsContent>

            {/* Account Tab */}
            <TabsContent value="account" className="space-y-8">
              <div className="grid lg:grid-cols-2 gap-8">
                {/* Personal Information */}
                <div className="bg-card rounded-2xl p-6 border border-border/50">
                  <h3 className="heading-card mb-6">Personal Information</h3>
                  <div className="space-y-4">
                    <div className="grid grid-cols-2 gap-4">
                      <div className="space-y-2">
                        <Label htmlFor="firstName">First Name</Label>
                        <Input 
                          id="firstName" 
                          value={formData.firstName}
                          onChange={(e) => setFormData({ ...formData, firstName: e.target.value })}
                        />
                      </div>
                      <div className="space-y-2">
                        <Label htmlFor="lastName">Last Name</Label>
                        <Input 
                          id="lastName" 
                          value={formData.lastName}
                          onChange={(e) => setFormData({ ...formData, lastName: e.target.value })}
                        />
                      </div>
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="email">Email</Label>
                      <Input id="email" type="email" value={user?.email || ''} disabled />
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="phone">Phone Number</Label>
                      <Input 
                        id="phone" 
                        type="tel" 
                        placeholder="+1 (555) 000-0000"
                        value={formData.phone}
                        onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                      />
                    </div>
                    <Button 
                      onClick={handleSaveProfile}
                      disabled={saving}
                      className="bg-primary text-primary-foreground hover:bg-primary/90 mt-4"
                    >
                      {saving ? 'Saving...' : 'Save Changes'}
                    </Button>
                  </div>
                </div>

                {/* Subscription */}
                <div className="bg-card rounded-2xl p-6 border border-border/50">
                  <h3 className="heading-card mb-6">Subscription</h3>
                  <div className="p-4 rounded-xl bg-primary/5 border border-primary/20 mb-6">
                    <div className="flex items-center justify-between mb-2">
                      <h4 className="font-semibold">
                        {profile?.plan === 'premium' ? 'Premium Plan' : 'Free Plan'}
                      </h4>
                      <Badge className="bg-primary text-primary-foreground">Active</Badge>
                    </div>
                    <p className="text-sm text-muted-foreground mb-4">
                      {profile?.plan === 'premium' 
                        ? 'Unlimited access to all classes, programs, and features'
                        : 'Limited access to free classes'}
                    </p>
                  </div>
                  <div className="space-y-3">
                    <Link to="/pricing">
                      <Button variant="outline" className="w-full">
                        {profile?.plan === 'premium' ? 'Manage Plan' : 'Upgrade to Premium'}
                      </Button>
                    </Link>
                  </div>
                </div>

                {/* Preferences */}
                <div className="bg-card rounded-2xl p-6 border border-border/50 lg:col-span-2">
                  <h3 className="heading-card mb-6">Preferences</h3>
                  <div className="grid md:grid-cols-3 gap-4">
                    <div className="flex items-center justify-between p-4 bg-muted/30 rounded-lg">
                      <div>
                        <p className="font-medium">Email Notifications</p>
                        <p className="text-sm text-muted-foreground">Receive updates and reminders</p>
                      </div>
                      <Switch 
                        checked={preferences?.email_notifications ?? true}
                        onCheckedChange={(checked) => handleTogglePreference('email_notifications', checked)}
                      />
                    </div>
                    <div className="flex items-center justify-between p-4 bg-muted/30 rounded-lg">
                      <div>
                        <p className="font-medium">Practice Reminders</p>
                        <p className="text-sm text-muted-foreground">Daily practice notifications</p>
                      </div>
                      <Switch 
                        checked={preferences?.practice_reminders ?? true}
                        onCheckedChange={(checked) => handleTogglePreference('practice_reminders', checked)}
                      />
                    </div>
                    <div className="flex items-center justify-between p-4 bg-muted/30 rounded-lg">
                      <div>
                        <p className="font-medium">Newsletter</p>
                        <p className="text-sm text-muted-foreground">Weekly wellness tips</p>
                      </div>
                      <Switch 
                        checked={preferences?.newsletter ?? false}
                        onCheckedChange={(checked) => handleTogglePreference('newsletter', checked)}
                      />
                    </div>
                  </div>
                </div>
              </div>
            </TabsContent>
          </Tabs>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default Profile;
