import { Star, ChevronLeft, ChevronRight } from 'lucide-react';
import { motion, useInView, AnimatePresence } from 'framer-motion';
import { useRef, useState, useCallback, useEffect } from 'react';
import useEmblaCarousel from 'embla-carousel-react';

const testimonials = [
  {
    quote: "Outstanding workouts for all levels, goals, moods and intentions.",
    author: "Sarah D.",
    location: "Los Angeles, CA"
  },
  {
    quote: "This platform has completely transformed my daily wellness routine. I've never felt better!",
    author: "Michael T.",
    location: "New York, NY"
  },
  {
    quote: "The variety of classes and instructors keeps me motivated every single day.",
    author: "Emma R.",
    location: "Chicago, IL"
  },
  {
    quote: "Finally found a wellness platform that fits my busy schedule. Absolutely love it!",
    author: "James L.",
    location: "Miami, FL"
  },
  {
    quote: "The meditation sessions have helped me manage stress like never before.",
    author: "Olivia K.",
    location: "Seattle, WA"
  }
];

const ReviewsSection = () => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: '-100px' });
  const [selectedIndex, setSelectedIndex] = useState(0);

  const [emblaRef, emblaApi] = useEmblaCarousel({ 
    loop: true,
    align: 'center'
  });

  const scrollPrev = useCallback(() => {
    if (emblaApi) emblaApi.scrollPrev();
  }, [emblaApi]);

  const scrollNext = useCallback(() => {
    if (emblaApi) emblaApi.scrollNext();
  }, [emblaApi]);

  const onSelect = useCallback(() => {
    if (!emblaApi) return;
    setSelectedIndex(emblaApi.selectedScrollSnap());
  }, [emblaApi]);

  useEffect(() => {
    if (!emblaApi) return;
    onSelect();
    emblaApi.on('select', onSelect);
    return () => {
      emblaApi.off('select', onSelect);
    };
  }, [emblaApi, onSelect]);

  // Auto-play
  useEffect(() => {
    if (!emblaApi) return;
    const interval = setInterval(() => {
      emblaApi.scrollNext();
    }, 5000);
    return () => clearInterval(interval);
  }, [emblaApi]);

  return (
    <section ref={ref} className="py-20 bg-foreground text-background overflow-hidden">
      <div className="container-wellness">
        <div className="text-center max-w-4xl mx-auto">
          {/* Rating */}
          <motion.div
            initial={{ opacity: 0, scale: 0.8 }}
            animate={isInView ? { opacity: 1, scale: 1 } : {}}
            transition={{ duration: 0.6, ease: [0.25, 0.1, 0.25, 1] }}
            className="mb-8"
          >
            <motion.p
              initial={{ opacity: 0, y: 20 }}
              animate={isInView ? { opacity: 1, y: 0 } : {}}
              transition={{ duration: 0.5, delay: 0.1 }}
              className="text-4xl font-bold mb-2"
            >
              25K
            </motion.p>
            <motion.div
              initial={{ opacity: 0, scale: 0 }}
              animate={isInView ? { opacity: 1, scale: 1 } : {}}
              transition={{ duration: 0.5, delay: 0.2 }}
              className="flex justify-center gap-1 mb-2"
            >
              {[1, 2, 3, 4, 5].map((star, index) => (
                <motion.div
                  key={star}
                  initial={{ opacity: 0, rotate: -180 }}
                  animate={isInView ? { opacity: 1, rotate: 0 } : {}}
                  transition={{ duration: 0.4, delay: 0.2 + index * 0.1 }}
                >
                  <Star className="w-5 h-5 fill-current text-yellow-400" />
                </motion.div>
              ))}
            </motion.div>
            <motion.p
              initial={{ opacity: 0 }}
              animate={isInView ? { opacity: 0.7 } : {}}
              transition={{ duration: 0.5, delay: 0.4 }}
              className="text-sm"
            >
              5-Star Reviews
            </motion.p>
          </motion.div>

          {/* Carousel */}
          <motion.div
            initial={{ opacity: 0, y: 30 }}
            animate={isInView ? { opacity: 1, y: 0 } : {}}
            transition={{ duration: 0.7, delay: 0.3 }}
            className="overflow-hidden"
            ref={emblaRef}
          >
            <div className="flex">
              {testimonials.map((testimonial, index) => (
                <div
                  key={index}
                  className="flex-[0_0_100%] min-w-0 px-4"
                >
                  <AnimatePresence mode="wait">
                    <motion.div
                      key={selectedIndex === index ? 'active' : 'inactive'}
                      initial={{ opacity: 0.5 }}
                      animate={{ opacity: selectedIndex === index ? 1 : 0.5 }}
                      transition={{ duration: 0.3 }}
                    >
                      <blockquote className="text-xl md:text-2xl font-medium leading-relaxed mb-6">
                        "{testimonial.quote}"
                      </blockquote>
                      <p className="text-sm opacity-70">
                        — {testimonial.author}
                        {testimonial.location && (
                          <span className="ml-2 opacity-50">• {testimonial.location}</span>
                        )}
                      </p>
                    </motion.div>
                  </AnimatePresence>
                </div>
              ))}
            </div>
          </motion.div>

          {/* Dots Indicator */}
          <motion.div
            initial={{ opacity: 0 }}
            animate={isInView ? { opacity: 1 } : {}}
            transition={{ duration: 0.5, delay: 0.5 }}
            className="flex justify-center gap-2 mt-8 mb-6"
          >
            {testimonials.map((_, index) => (
              <button
                key={index}
                onClick={() => emblaApi?.scrollTo(index)}
                className={`w-2 h-2 rounded-full transition-all duration-300 ${
                  selectedIndex === index 
                    ? 'bg-background w-6' 
                    : 'bg-background/30 hover:bg-background/50'
                }`}
                aria-label={`Go to testimonial ${index + 1}`}
              />
            ))}
          </motion.div>

          {/* Navigation */}
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={isInView ? { opacity: 1, y: 0 } : {}}
            transition={{ duration: 0.5, delay: 0.6 }}
            className="flex justify-center gap-4"
          >
            <button 
              onClick={scrollPrev}
              className="w-10 h-10 rounded-full border border-background/30 flex items-center justify-center hover:bg-background/10 transition-colors"
              aria-label="Previous testimonial"
            >
              <ChevronLeft className="w-5 h-5" />
            </button>
            <button 
              onClick={scrollNext}
              className="w-10 h-10 rounded-full border border-background/30 flex items-center justify-center hover:bg-background/10 transition-colors"
              aria-label="Next testimonial"
            >
              <ChevronRight className="w-5 h-5" />
            </button>
          </motion.div>
        </div>
      </div>
    </section>
  );
};

export default ReviewsSection;
