import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { Button } from '@/components/ui/button';
import { Progress } from '@/components/ui/progress';
import { useAuth } from '@/hooks/useAuth';
import { supabase } from '@/integrations/supabase/client';
import { ArrowRight, ArrowLeft, Sparkles, Target, Clock, Dumbbell, Leaf, Moon, Brain, Heart } from 'lucide-react';
import { useToast } from '@/hooks/use-toast';

const experienceLevels = [
  { id: 'beginner', label: 'Beginner', description: "I'm just starting my wellness journey" },
  { id: 'intermediate', label: 'Intermediate', description: "I've practiced regularly before" },
  { id: 'advanced', label: 'Advanced', description: "I have years of experience" },
];

const wellnessGoals = [
  { id: 'stress-relief', label: 'Stress Relief', icon: Brain },
  { id: 'flexibility', label: 'Improve Flexibility', icon: Leaf },
  { id: 'strength', label: 'Build Strength', icon: Dumbbell },
  { id: 'better-sleep', label: 'Better Sleep', icon: Moon },
  { id: 'mindfulness', label: 'Mindfulness', icon: Sparkles },
  { id: 'weight-loss', label: 'Weight Management', icon: Heart },
];

const categories = [
  { id: 'yoga', label: 'Yoga', image: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=300&h=200&fit=crop' },
  { id: 'meditation', label: 'Meditation', image: 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=300&h=200&fit=crop' },
  { id: 'fitness', label: 'Fitness', image: 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=300&h=200&fit=crop' },
  { id: 'pilates', label: 'Pilates', image: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=300&h=200&fit=crop' },
];

const sessionLengths = [
  { id: 15, label: '15 min', description: 'Quick practice' },
  { id: 30, label: '30 min', description: 'Standard session' },
  { id: 45, label: '45 min', description: 'Extended practice' },
  { id: 60, label: '60 min', description: 'Full experience' },
];

const weeklyGoals = [
  { id: 3, label: '3 days', description: 'Getting started' },
  { id: 5, label: '5 days', description: 'Recommended' },
  { id: 7, label: 'Daily', description: 'Maximum commitment' },
];

const Onboarding = () => {
  const [step, setStep] = useState(1);
  const [selectedLevel, setSelectedLevel] = useState('');
  const [selectedGoals, setSelectedGoals] = useState<string[]>([]);
  const [selectedCategories, setSelectedCategories] = useState<string[]>([]);
  const [selectedSessionLength, setSelectedSessionLength] = useState(30);
  const [selectedWeeklyGoal, setSelectedWeeklyGoal] = useState(5);
  const [saving, setSaving] = useState(false);

  const { user, loading } = useAuth();
  const navigate = useNavigate();
  const { toast } = useToast();

  const totalSteps = 5;
  const progress = (step / totalSteps) * 100;

  useEffect(() => {
    if (!loading && !user) {
      navigate('/auth');
    }
  }, [user, loading, navigate]);

  const toggleGoal = (goalId: string) => {
    setSelectedGoals(prev => 
      prev.includes(goalId) 
        ? prev.filter(g => g !== goalId)
        : [...prev, goalId]
    );
  };

  const toggleCategory = (categoryId: string) => {
    setSelectedCategories(prev => 
      prev.includes(categoryId) 
        ? prev.filter(c => c !== categoryId)
        : [...prev, categoryId]
    );
  };

  const handleComplete = async () => {
    if (!user) return;
    
    setSaving(true);
    try {
      const { error } = await supabase
        .from('user_preferences')
        .update({
          experience_level: selectedLevel,
          wellness_goals: selectedGoals,
          preferred_categories: selectedCategories,
          preferred_session_length: selectedSessionLength,
          weekly_goal_days: selectedWeeklyGoal,
        })
        .eq('user_id', user.id);

      if (error) throw error;

      const { error: profileError } = await supabase
        .from('profiles')
        .update({ onboarding_completed: true })
        .eq('user_id', user.id);

      if (profileError) throw profileError;

      toast({
        title: "Welcome aboard! 🎉",
        description: "Your preferences have been saved. Let's begin your wellness journey!",
      });

      navigate('/');
    } catch (error) {
      console.error('Error saving preferences:', error);
      toast({
        title: "Error",
        description: "Failed to save preferences. Please try again.",
        variant: "destructive",
      });
    } finally {
      setSaving(false);
    }
  };

  const canProceed = () => {
    switch (step) {
      case 1: return selectedLevel !== '';
      case 2: return selectedGoals.length > 0;
      case 3: return selectedCategories.length > 0;
      case 4: return true;
      case 5: return true;
      default: return false;
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-background flex items-center justify-center">
        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-background flex flex-col">
      {/* Progress Bar */}
      <div className="fixed top-0 left-0 right-0 z-50 bg-background/95 backdrop-blur-md border-b border-border/50">
        <div className="container-wellness py-4">
          <div className="flex items-center justify-between mb-2">
            <span className="text-sm text-muted-foreground">Step {step} of {totalSteps}</span>
            <button 
              onClick={() => navigate('/')}
              className="text-sm text-muted-foreground hover:text-foreground"
            >
              Skip for now
            </button>
          </div>
          <Progress value={progress} className="h-1" />
        </div>
      </div>

      {/* Content */}
      <div className="flex-1 flex items-center justify-center pt-24 pb-32 px-4">
        <div className="max-w-2xl w-full">
          {/* Step 1: Experience Level */}
          {step === 1 && (
            <div className="animate-fade-up">
              <div className="text-center mb-10">
                <Target className="w-12 h-12 text-primary mx-auto mb-4" />
                <h1 className="heading-section mb-3">What's your experience level?</h1>
                <p className="text-body">This helps us recommend the right classes for you</p>
              </div>
              
              <div className="grid gap-4">
                {experienceLevels.map((level) => (
                  <button
                    key={level.id}
                    onClick={() => setSelectedLevel(level.id)}
                    className={`p-6 rounded-2xl border-2 text-left transition-all ${
                      selectedLevel === level.id
                        ? 'border-primary bg-primary/5'
                        : 'border-border hover:border-primary/50'
                    }`}
                  >
                    <h3 className="text-lg font-semibold mb-1">{level.label}</h3>
                    <p className="text-muted-foreground">{level.description}</p>
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Step 2: Goals */}
          {step === 2 && (
            <div className="animate-fade-up">
              <div className="text-center mb-10">
                <Sparkles className="w-12 h-12 text-primary mx-auto mb-4" />
                <h1 className="heading-section mb-3">What are your wellness goals?</h1>
                <p className="text-body">Select all that apply</p>
              </div>
              
              <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
                {wellnessGoals.map((goal) => {
                  const Icon = goal.icon;
                  return (
                    <button
                      key={goal.id}
                      onClick={() => toggleGoal(goal.id)}
                      className={`p-5 rounded-2xl border-2 text-center transition-all ${
                        selectedGoals.includes(goal.id)
                          ? 'border-primary bg-primary/5'
                          : 'border-border hover:border-primary/50'
                      }`}
                    >
                      <Icon className={`w-8 h-8 mx-auto mb-3 ${
                        selectedGoals.includes(goal.id) ? 'text-primary' : 'text-muted-foreground'
                      }`} />
                      <span className="font-medium">{goal.label}</span>
                    </button>
                  );
                })}
              </div>
            </div>
          )}

          {/* Step 3: Categories */}
          {step === 3 && (
            <div className="animate-fade-up">
              <div className="text-center mb-10">
                <Leaf className="w-12 h-12 text-primary mx-auto mb-4" />
                <h1 className="heading-section mb-3">What interests you most?</h1>
                <p className="text-body">Pick the categories you'd like to explore</p>
              </div>
              
              <div className="grid grid-cols-2 gap-4">
                {categories.map((category) => (
                  <button
                    key={category.id}
                    onClick={() => toggleCategory(category.id)}
                    className={`relative rounded-2xl overflow-hidden border-2 transition-all aspect-video ${
                      selectedCategories.includes(category.id)
                        ? 'border-primary'
                        : 'border-transparent hover:border-primary/50'
                    }`}
                  >
                    <img 
                      src={category.image} 
                      alt={category.label}
                      className="w-full h-full object-cover"
                    />
                    <div className={`absolute inset-0 flex items-center justify-center transition-colors ${
                      selectedCategories.includes(category.id)
                        ? 'bg-primary/60'
                        : 'bg-black/40 hover:bg-black/30'
                    }`}>
                      <span className="text-white font-semibold text-lg">{category.label}</span>
                    </div>
                    {selectedCategories.includes(category.id) && (
                      <div className="absolute top-3 right-3 w-6 h-6 bg-white rounded-full flex items-center justify-center">
                        <svg className="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                        </svg>
                      </div>
                    )}
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Step 4: Session Length */}
          {step === 4 && (
            <div className="animate-fade-up">
              <div className="text-center mb-10">
                <Clock className="w-12 h-12 text-primary mx-auto mb-4" />
                <h1 className="heading-section mb-3">How long do you like to practice?</h1>
                <p className="text-body">Choose your preferred session length</p>
              </div>
              
              <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                {sessionLengths.map((length) => (
                  <button
                    key={length.id}
                    onClick={() => setSelectedSessionLength(length.id)}
                    className={`p-6 rounded-2xl border-2 text-center transition-all ${
                      selectedSessionLength === length.id
                        ? 'border-primary bg-primary/5'
                        : 'border-border hover:border-primary/50'
                    }`}
                  >
                    <span className="text-2xl font-bold block mb-1">{length.label}</span>
                    <span className="text-sm text-muted-foreground">{length.description}</span>
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Step 5: Weekly Goal */}
          {step === 5 && (
            <div className="animate-fade-up">
              <div className="text-center mb-10">
                <Target className="w-12 h-12 text-primary mx-auto mb-4" />
                <h1 className="heading-section mb-3">Set your weekly goal</h1>
                <p className="text-body">How many days a week would you like to practice?</p>
              </div>
              
              <div className="grid grid-cols-3 gap-4">
                {weeklyGoals.map((goal) => (
                  <button
                    key={goal.id}
                    onClick={() => setSelectedWeeklyGoal(goal.id)}
                    className={`p-6 rounded-2xl border-2 text-center transition-all ${
                      selectedWeeklyGoal === goal.id
                        ? 'border-primary bg-primary/5'
                        : 'border-border hover:border-primary/50'
                    }`}
                  >
                    <span className="text-2xl font-bold block mb-1">{goal.label}</span>
                    <span className="text-sm text-muted-foreground">{goal.description}</span>
                  </button>
                ))}
              </div>
            </div>
          )}
        </div>
      </div>

      {/* Navigation */}
      <div className="fixed bottom-0 left-0 right-0 bg-background/95 backdrop-blur-md border-t border-border/50 py-4">
        <div className="container-wellness flex justify-between items-center">
          <Button
            variant="ghost"
            onClick={() => setStep(step - 1)}
            disabled={step === 1}
            className="gap-2"
          >
            <ArrowLeft className="w-4 h-4" />
            Back
          </Button>

          {step < totalSteps ? (
            <Button
              onClick={() => setStep(step + 1)}
              disabled={!canProceed()}
              className="gap-2 bg-primary text-primary-foreground hover:bg-primary/90"
            >
              Continue
              <ArrowRight className="w-4 h-4" />
            </Button>
          ) : (
            <Button
              onClick={handleComplete}
              disabled={saving}
              className="gap-2 bg-primary text-primary-foreground hover:bg-primary/90"
            >
              {saving ? 'Saving...' : 'Complete Setup'}
              <Sparkles className="w-4 h-4" />
            </Button>
          )}
        </div>
      </div>
    </div>
  );
};

export default Onboarding;
