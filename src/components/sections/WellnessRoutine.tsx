import { Check } from 'lucide-react';

const features = [
  {
    title: 'Unlimited On-Demand Access',
    description: 'More than 3,400 classes and 130 programs for every fitness level',
  },
  {
    title: 'Guided by Experts',
    description: 'World-class instructors including yogis, fitness trainers and wellness experts',
  },
  {
    title: '360 Wellness',
    description: 'Fitness, yoga, meditation, sleep, nutrition, and movement to one place',
  },
  {
    title: 'Personalized Content',
    description: 'Workouts tailored to your fitness level, goals and preferences',
  },
  {
    title: 'Stream Free',
    description: 'All you need is internet. No subscriptions, no credit card required',
  },
];

const WellnessRoutine = () => {
  return (
    <section className="section-padding bg-background">
      <div className="container-wellness">
        <div className="text-center mb-16">
          <h2 className="heading-section text-foreground mb-4">
            Your Wellness Routine, Upgraded
          </h2>
          <p className="text-body max-w-2xl mx-auto">
            Finally a no premier wellness experience right at your fingertips. Access your practice
            anytime, anywhere and stream classes on desktop, mobile and more.
          </p>
        </div>

        <div className="grid lg:grid-cols-2 gap-12 items-center">
          {/* Phone Mockup */}
          <div className="relative flex justify-center">
            <div className="relative w-64 md:w-80">
              <div className="bg-muted rounded-[3rem] p-3 shadow-[var(--shadow-elevated)]">
                <div className="bg-foreground rounded-[2.5rem] aspect-[9/19] flex items-center justify-center overflow-hidden">
                  <div className="text-background text-center p-6">
                    <p className="text-sm font-medium mb-2">FLOARA</p>
                    <p className="text-xs opacity-70">Wellness On The Go</p>
                  </div>
                </div>
              </div>
              {/* Floating Elements */}
              <div className="absolute -right-8 top-1/4 bg-card rounded-xl p-3 shadow-[var(--shadow-card)] border border-border">
                <div className="flex items-center gap-2">
                  <div className="w-8 h-8 bg-primary/20 rounded-full flex items-center justify-center">
                    <span className="text-xs">🧘</span>
                  </div>
                  <span className="text-xs font-medium">Yoga Flow</span>
                </div>
              </div>
              <div className="absolute -left-4 bottom-1/3 bg-card rounded-xl p-3 shadow-[var(--shadow-card)] border border-border">
                <div className="flex items-center gap-2">
                  <div className="w-8 h-8 bg-accent/20 rounded-full flex items-center justify-center">
                    <span className="text-xs">🏃</span>
                  </div>
                  <span className="text-xs font-medium">HIIT</span>
                </div>
              </div>
            </div>
          </div>

          {/* Features List */}
          <div className="space-y-2">
            <p className="text-caption mb-6">Your go-to wellness coach, on the go</p>
            {features.map((feature, index) => (
              <div key={index} className="flex gap-4 py-4 border-b border-border/50 last:border-0">
                <div className="w-6 h-6 rounded-full bg-olive/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <Check className="w-3.5 h-3.5 text-olive" />
                </div>
                <div>
                  <h3 className="font-medium text-foreground mb-1">{feature.title}</h3>
                  <p className="text-sm text-muted-foreground">{feature.description}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};

export default WellnessRoutine;
