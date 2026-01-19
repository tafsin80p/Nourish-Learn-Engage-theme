import { Button } from '@/components/ui/button';
import { Link } from 'react-router-dom';
import { motion, useInView } from 'framer-motion';
import { useRef } from 'react';
import wellnessJourneyImage from '@/assets/wellness-journey.jpg';

const WellnessJourneyCTA = () => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: '-100px' });

  return (
    <section ref={ref} className="relative w-full min-h-[70vh] flex items-center overflow-hidden">
      {/* Full-width Background Image */}
      <div className="absolute inset-0 z-0">
        <img
          src={wellnessJourneyImage}
          alt="Woman practicing yoga outdoors with ocean view"
          className="w-full h-full object-cover object-center"
        />
      </div>

      {/* Content */}
      <div className="relative z-10 w-full">
        <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
          {/* White Card on Left */}
          <motion.div
            initial={{ opacity: 0, x: -50 }}
            animate={isInView ? { opacity: 1, x: 0 } : {}}
            transition={{ duration: 0.8, ease: [0.25, 0.1, 0.25, 1] }}
            className="bg-white p-10 md:p-14 max-w-md"
          >
            <motion.h2
              initial={{ opacity: 0, y: 20 }}
              animate={isInView ? { opacity: 1, y: 0 } : {}}
              transition={{ duration: 0.6, delay: 0.2, ease: [0.25, 0.1, 0.25, 1] }}
              className="text-foreground text-3xl md:text-4xl font-bold uppercase tracking-tight leading-tight mb-6"
            >
              Start Your
              <br />
              Wellness
              <br />
              Journey
            </motion.h2>

            <motion.p
              initial={{ opacity: 0, y: 20 }}
              animate={isInView ? { opacity: 1, y: 0 } : {}}
              transition={{ duration: 0.6, delay: 0.3, ease: [0.25, 0.1, 0.25, 1] }}
              className="text-muted-foreground text-base mb-8"
            >
              Get after your goals and explore our complete library of content.
            </motion.p>

            <motion.div
              initial={{ opacity: 0, y: 20 }}
              animate={isInView ? { opacity: 1, y: 0 } : {}}
              transition={{ duration: 0.6, delay: 0.4, ease: [0.25, 0.1, 0.25, 1] }}
            >
              <Link to="/auth">
                <Button className="bg-foreground text-background hover:bg-foreground/90 px-8 py-6 text-sm font-semibold uppercase tracking-wider">
                  Join Now
                </Button>
              </Link>
            </motion.div>

            <motion.p
              initial={{ opacity: 0, y: 20 }}
              animate={isInView ? { opacity: 1, y: 0 } : {}}
              transition={{ duration: 0.6, delay: 0.5, ease: [0.25, 0.1, 0.25, 1] }}
              className="text-muted-foreground text-sm mt-8"
            >
              Already a FLOARA member?
              <br />
              <Link to="/auth" className="text-foreground underline hover:text-foreground/80 transition-colors font-medium">
                Link Your Account
              </Link>
            </motion.p>
          </motion.div>
        </div>
      </div>
    </section>
  );
};

export default WellnessJourneyCTA;
