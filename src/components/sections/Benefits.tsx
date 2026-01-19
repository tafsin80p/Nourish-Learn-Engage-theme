import { Button } from '@/components/ui/button';
import { Link } from 'react-router-dom';
import { motion, useInView } from 'framer-motion';
import { useRef } from 'react';

const tiers = [
  {
    name: 'VIP',
    level: 'Level 1',
    icon: '💎',
  },
  {
    name: 'Access',
    level: 'Level 2',
    icon: '⭐',
  },
  {
    name: 'ALO Access',
    level: 'Level 3',
    icon: '👑',
  },
];

const Benefits = () => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: '-50px' });

  return (
    <section ref={ref} className="section-padding bg-muted">
      <div className="container-wellness">
        <div className="grid lg:grid-cols-2 gap-12 items-center">
          {/* Left Content */}
          <motion.div
            initial={{ opacity: 0, x: -30 }}
            animate={isInView ? { opacity: 1, x: 0 } : {}}
            transition={{ duration: 0.6, ease: [0.25, 0.1, 0.25, 1] }}
          >
            <h2 className="heading-section text-foreground mb-4">
              One Account,
              <br />
              Maximum Benefits
            </h2>
            <p className="text-body mb-6 max-w-md">
              Join FLOARA to start your wellness journey and earn points with
              every purchase online for rewards and
              unlock even more exclusive benefits.
            </p>
            <div className="flex flex-col gap-4">
              <Link to="/auth">
                <Button className="bg-foreground text-background hover:bg-foreground/90 px-8 py-6 text-sm font-semibold uppercase tracking-wide w-fit">
                  Join Now
                </Button>
              </Link>
              <p className="text-sm text-muted-foreground">
                Already a FLOARA member?{' '}
                <Link to="/auth" className="underline hover:text-foreground">
                  Link Your Account
                </Link>
              </p>
            </div>
          </motion.div>

          {/* Right Content - Tiers */}
          <motion.div
            initial={{ opacity: 0, x: 30 }}
            animate={isInView ? { opacity: 1, x: 0 } : {}}
            transition={{ duration: 0.6, delay: 0.2, ease: [0.25, 0.1, 0.25, 1] }}
          >
            <p className="text-caption mb-8">Three Levels of Benefits</p>
            <div className="flex justify-center gap-4">
              {tiers.map((tier, index) => (
                <motion.div
                  key={index}
                  initial={{ opacity: 0, y: 20 }}
                  animate={isInView ? { opacity: 1, y: 0 } : {}}
                  transition={{ duration: 0.5, delay: 0.3 + index * 0.1, ease: [0.25, 0.1, 0.25, 1] }}
                  className="text-center"
                >
                  <div className="w-20 h-20 md:w-24 md:h-24 bg-card rounded-full flex items-center justify-center mb-3 shadow-[var(--shadow-card)] border border-border mx-auto transition-transform hover:scale-110">
                    <span className="text-3xl">{tier.icon}</span>
                  </div>
                  <p className="text-xs text-muted-foreground">{tier.level}</p>
                  <p className="font-medium text-sm text-foreground">{tier.name}</p>
                </motion.div>
              ))}
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  );
};

export default Benefits;
