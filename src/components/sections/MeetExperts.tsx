import { Button } from '@/components/ui/button';
import { Link } from 'react-router-dom';
import { Instagram, ArrowRight } from 'lucide-react';
import { motion, useInView } from 'framer-motion';
import { useRef } from 'react';

const experts = [
  {
    id: 1,
    name: 'Bianca Wise',
    specialty: 'Yoga & Mindfulness',
    bio: '15+ years of teaching experience',
    image: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=500&fit=crop&crop=face',
    classes: 120,
  },
  {
    id: 2,
    name: 'Jake Smith',
    specialty: 'Strength & HIIT',
    bio: 'Certified personal trainer',
    image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=500&fit=crop&crop=face',
    classes: 85,
  },
  {
    id: 3,
    name: 'Laura Chen',
    specialty: 'Pilates & Barre',
    bio: 'Former professional dancer',
    image: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=500&fit=crop&crop=face',
    classes: 95,
  },
  {
    id: 4,
    name: 'Louis Chandler',
    specialty: 'Fitness & Mobility',
    bio: 'Sports medicine specialist',
    image: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop&crop=face',
    classes: 72,
  },
];

const MeetExperts = () => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: '-50px' });

  const containerVariants = {
    hidden: {},
    visible: {
      transition: {
        staggerChildren: 0.1,
      },
    },
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 30 },
    visible: {
      opacity: 1,
      y: 0,
      transition: {
        duration: 0.6,
        ease: 'easeOut' as const,
      },
    },
  };

  return (
    <section ref={ref} className="section-padding bg-muted/30">
      <div className="container-wellness">
        {/* Header */}
        <motion.div
          initial={{ opacity: 0, y: 30 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, ease: [0.25, 0.1, 0.25, 1] }}
          className="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12"
        >
          <div>
            <p className="text-caption text-primary mb-3">World-Class Instructors</p>
            <h2 className="heading-section text-foreground">Meet Our Experts</h2>
          </div>
          <p className="text-body max-w-md">
            Learn from award-winning, industry-acclaimed instructors who are the best in their field.
          </p>
        </motion.div>

        {/* Experts Grid */}
        <motion.div
          variants={containerVariants}
          initial="hidden"
          animate={isInView ? 'visible' : 'hidden'}
          className="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-12"
        >
          {experts.map((expert) => (
            <motion.div key={expert.id} variants={itemVariants}>
              <Link
                to="/community"
                className="group relative rounded-2xl overflow-hidden aspect-[3/4] cursor-pointer block"
              >
                {/* Image */}
                <img
                  src={expert.image}
                  alt={expert.name}
                  className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                
                {/* Gradient Overlay */}
                <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent" />
                
                {/* Content */}
                <div className="absolute inset-x-0 bottom-0 p-4 md:p-6">
                  <p className="text-primary text-xs font-medium uppercase tracking-wider mb-1">
                    {expert.specialty}
                  </p>
                  <h3 className="text-white text-lg md:text-xl font-semibold mb-1">
                    {expert.name}
                  </h3>
                  <p className="text-white/70 text-sm hidden md:block">
                    {expert.bio}
                  </p>
                  <div className="flex items-center gap-3 mt-3">
                    <span className="text-white/60 text-xs">{expert.classes} classes</span>
                    <button className="p-1.5 rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                      <Instagram className="w-3.5 h-3.5 text-white" />
                    </button>
                  </div>
                </div>

                {/* Hover Arrow */}
                <div className="absolute top-4 right-4 p-2 rounded-full bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity">
                  <ArrowRight className="w-4 h-4 text-white" />
                </div>
              </Link>
            </motion.div>
          ))}
        </motion.div>

        {/* CTA */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, delay: 0.4, ease: [0.25, 0.1, 0.25, 1] }}
          className="text-center"
        >
          <Link to="/community">
            <Button className="bg-primary text-primary-foreground hover:bg-primary/90 px-8 py-6 text-sm font-semibold uppercase tracking-wide gap-2">
              Browse All Instructors
              <ArrowRight className="w-4 h-4" />
            </Button>
          </Link>
        </motion.div>
      </div>
    </section>
  );
};

export default MeetExperts;
