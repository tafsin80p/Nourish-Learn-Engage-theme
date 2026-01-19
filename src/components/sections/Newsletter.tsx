import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Leaf, ArrowRight } from 'lucide-react';

const Newsletter = () => {
  const [email, setEmail] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle newsletter subscription
    console.log('Subscribing:', email);
    setEmail('');
  };

  return (
    <section className="section-padding">
      <div className="container-wellness">
        <div className="relative bg-gradient-to-br from-secondary/50 via-muted to-accent/20 rounded-[2.5rem] p-8 md:p-16 overflow-hidden">
          {/* Decorative Elements */}
          <div className="absolute top-0 right-0 w-64 h-64 bg-olive/10 rounded-full blur-3xl" />
          <div className="absolute bottom-0 left-0 w-48 h-48 bg-primary/10 rounded-full blur-3xl" />
          
          {/* Content */}
          <div className="relative z-10 max-w-2xl mx-auto text-center">
            <div className="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-olive/10 mb-8">
              <Leaf className="w-8 h-8 text-olive" />
            </div>
            
            <h2 className="heading-section text-foreground mb-4">
              Begin Your Wellness Journey Today
            </h2>
            <p className="text-body text-lg mb-8">
              Join our newsletter for weekly wellness tips, exclusive content, 
              and early access to new courses.
            </p>

            <form onSubmit={handleSubmit} className="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
              <Input
                type="email"
                placeholder="Enter your email"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                className="flex-1 h-12 px-6 rounded-full border-border bg-card text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20"
                required
              />
              <Button type="submit" className="btn-olive group h-12">
                Subscribe
                <ArrowRight className="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" />
              </Button>
            </form>

            <p className="text-xs text-muted-foreground mt-4">
              No spam, unsubscribe at any time. We respect your privacy.
            </p>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Newsletter;
