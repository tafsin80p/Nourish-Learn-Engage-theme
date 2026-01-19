import { Heart, Users, Award, Globe, Target, Sparkles } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Link } from 'react-router-dom';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';

const About = () => {
  const stats = [
    { value: '50K+', label: 'Active Members' },
    { value: '100+', label: 'Expert Instructors' },
    { value: '500+', label: 'Courses Available' },
    { value: '95%', label: 'Satisfaction Rate' },
  ];

  const values = [
    {
      icon: Heart,
      title: 'Wellness First',
      description: 'We believe true wellness encompasses mind, body, and spirit. Our holistic approach ensures you grow in every dimension.',
    },
    {
      icon: Users,
      title: 'Community Driven',
      description: 'Learning is better together. Our vibrant community supports, motivates, and celebrates each other\'s wellness journey.',
    },
    {
      icon: Award,
      title: 'Expert Quality',
      description: 'Every course is crafted by certified professionals with years of real-world experience in their respective fields.',
    },
    {
      icon: Globe,
      title: 'Accessible to All',
      description: 'Wellness should be accessible to everyone. We offer flexible pricing and courses for all skill levels.',
    },
  ];

  const team = [
    {
      name: 'Dr. Sarah Mitchell',
      role: 'Founder & CEO',
      bio: 'Former wellness clinic director with 20+ years in holistic health.',
      avatar: 'SM',
    },
    {
      name: 'James Chen',
      role: 'Head of Education',
      bio: 'PhD in Health Education, passionate about accessible learning.',
      avatar: 'JC',
    },
    {
      name: 'Emma Rodriguez',
      role: 'Community Director',
      bio: 'Building inclusive wellness communities for over a decade.',
      avatar: 'ER',
    },
    {
      name: 'Michael Brown',
      role: 'Chief Wellness Officer',
      bio: 'Certified in 12 wellness modalities, lifelong practitioner.',
      avatar: 'MB',
    },
  ];

  return (
    <div className="min-h-screen bg-background">
      <Navbar />
      
      <main className="pt-24">
        {/* Hero Section */}
        <section className="py-20 bg-gradient-to-b from-muted/50 to-background">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="max-w-3xl">
              <h1 className="heading-display text-foreground mb-6">
                Transforming Lives Through{' '}
                <span className="text-primary italic">Mindful</span> Learning
              </h1>
              <p className="text-xl text-muted-foreground mb-8">
                Floara was founded with a simple mission: to make high-quality wellness education 
                accessible to everyone, everywhere. We believe that when people have the tools to 
                take care of their well-being, they can transform not just their own lives, but 
                the world around them.
              </p>
              <div className="flex flex-wrap gap-4">
                <Button asChild className="btn-primary">
                  <Link to="/courses">Explore Courses</Link>
                </Button>
                <Button asChild variant="outline">
                  <Link to="/community">Join Community</Link>
                </Button>
              </div>
            </div>
          </div>
        </section>

        {/* Stats */}
        <section className="py-16 border-y border-border/50">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
              {stats.map((stat, index) => (
                <div key={index} className="text-center">
                  <p className="font-serif text-4xl md:text-5xl font-medium text-primary mb-2">
                    {stat.value}
                  </p>
                  <p className="text-muted-foreground">{stat.label}</p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Our Story */}
        <section className="py-20">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
              <div>
                <div className="flex items-center gap-2 text-primary mb-4">
                  <Sparkles className="w-5 h-5" />
                  <span className="text-sm font-medium uppercase tracking-wider">Our Story</span>
                </div>
                <h2 className="heading-section text-foreground mb-6">
                  From a Small Studio to a Global Movement
                </h2>
                <div className="space-y-4 text-muted-foreground">
                  <p>
                    Floara began in 2018 as a small yoga studio in San Francisco. Our founder, 
                    Dr. Sarah Mitchell, noticed that many people wanted to improve their well-being 
                    but couldn't access quality instruction due to time, location, or financial constraints.
                  </p>
                  <p>
                    What started as online recordings of studio classes quickly evolved into a 
                    comprehensive wellness platform. Today, Floara offers hundreds of courses across 
                    yoga, meditation, nutrition, sleep science, and holistic health.
                  </p>
                  <p>
                    But we're more than just courses. We've built a thriving community of wellness 
                    enthusiasts who support each other on their journeys. From daily practice groups 
                    to live workshops with world-renowned experts, Floara is where transformation happens.
                  </p>
                </div>
              </div>
              <div className="relative">
                <div className="aspect-square rounded-3xl bg-gradient-to-br from-primary/20 via-sage/20 to-olive/20 flex items-center justify-center">
                  <div className="text-center p-8">
                    <Target className="w-16 h-16 text-primary mx-auto mb-4" />
                    <h3 className="font-serif text-2xl font-medium text-foreground mb-2">Our Mission</h3>
                    <p className="text-muted-foreground">
                      To empower 1 million people to live healthier, more balanced lives by 2030.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* Values */}
        <section className="py-20 bg-muted/30">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="text-center max-w-2xl mx-auto mb-16">
              <h2 className="heading-section text-foreground mb-4">Our Core Values</h2>
              <p className="text-muted-foreground text-lg">
                These principles guide everything we do at Floara
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
              {values.map((value, index) => (
                <div 
                  key={index} 
                  className="bg-card rounded-2xl p-8 border border-border/50 text-center hover:shadow-lg transition-shadow"
                >
                  <div className="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center mx-auto mb-6">
                    <value.icon className="w-7 h-7 text-primary" />
                  </div>
                  <h3 className="font-serif text-xl font-medium text-foreground mb-3">{value.title}</h3>
                  <p className="text-muted-foreground text-sm">{value.description}</p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Team */}
        <section className="py-20">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="text-center max-w-2xl mx-auto mb-16">
              <h2 className="heading-section text-foreground mb-4">Meet Our Team</h2>
              <p className="text-muted-foreground text-lg">
                Passionate experts dedicated to your wellness journey
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
              {team.map((member, index) => (
                <div 
                  key={index} 
                  className="bg-card rounded-2xl p-8 border border-border/50 text-center hover:shadow-lg transition-shadow"
                >
                  <div className="w-20 h-20 rounded-full bg-gradient-to-br from-primary/30 to-olive/30 flex items-center justify-center mx-auto mb-6">
                    <span className="font-serif text-xl font-medium text-foreground">{member.avatar}</span>
                  </div>
                  <h3 className="font-serif text-lg font-medium text-foreground mb-1">{member.name}</h3>
                  <p className="text-primary text-sm mb-3">{member.role}</p>
                  <p className="text-muted-foreground text-sm">{member.bio}</p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* CTA */}
        <section className="py-20 bg-gradient-to-r from-primary/10 via-sage/10 to-olive/10">
          <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 className="heading-section text-foreground mb-6">
              Ready to Start Your Wellness Journey?
            </h2>
            <p className="text-xl text-muted-foreground mb-8">
              Join thousands of members who are transforming their lives every day.
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Button asChild size="lg" className="btn-primary">
                <Link to="/pricing">View Pricing</Link>
              </Button>
              <Button asChild size="lg" variant="outline">
                <Link to="/courses">Browse Courses</Link>
              </Button>
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};

export default About;
