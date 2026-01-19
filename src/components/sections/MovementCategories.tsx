import { useState, useCallback, useRef } from 'react';
import { Play, Clock, Heart, ChevronLeft, ChevronRight } from 'lucide-react';
import { motion, useInView } from 'framer-motion';
import {
  Carousel,
  CarouselContent,
  CarouselItem,
  CarouselNext,
  CarouselPrevious,
  type CarouselApi,
} from '@/components/ui/carousel';

const categories = ['Yoga', 'Barre/Pilates', 'Fitness', 'Sculpt', 'Skills', 'Meditation', 'Wellness'];

const allClasses = [
  {
    id: 1,
    title: 'Power Dynamic Core',
    instructor: 'Ashley G.',
    duration: '30 min',
    level: 'Intermediate',
    category: 'Fitness',
    image: 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=800&h=450&fit=crop',
  },
  {
    id: 2,
    title: 'Morning Flow Yoga',
    instructor: 'Sarah M.',
    duration: '45 min',
    level: 'All Levels',
    category: 'Yoga',
    image: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&h=450&fit=crop',
  },
  {
    id: 3,
    title: 'Mindful Meditation',
    instructor: 'Michael T.',
    duration: '20 min',
    level: 'Beginner',
    category: 'Meditation',
    image: 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&h=450&fit=crop',
  },
  {
    id: 4,
    title: 'Full Body Sculpt',
    instructor: 'Jessica L.',
    duration: '35 min',
    level: 'Advanced',
    category: 'Sculpt',
    image: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800&h=450&fit=crop',
  },
  {
    id: 5,
    title: 'Barre Burn',
    instructor: 'Emily R.',
    duration: '40 min',
    level: 'Intermediate',
    category: 'Barre/Pilates',
    image: 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?w=800&h=450&fit=crop',
  },
  {
    id: 6,
    title: 'Flexibility Flow',
    instructor: 'David K.',
    duration: '25 min',
    level: 'All Levels',
    category: 'Skills',
    image: 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=800&h=450&fit=crop',
  },
  {
    id: 7,
    title: 'Wellness Reset',
    instructor: 'Anna W.',
    duration: '50 min',
    level: 'Beginner',
    category: 'Wellness',
    image: 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?w=800&h=450&fit=crop',
  },
];

const MovementCategories = () => {
  const [activeCategory, setActiveCategory] = useState('Fitness');
  const [currentSlide, setCurrentSlide] = useState(0);
  const [api, setApi] = useState<CarouselApi>();
  const [favorites, setFavorites] = useState<number[]>([]);
  
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: '-50px' });

  const filteredClasses = allClasses.filter(
    (c) => activeCategory === 'All' || c.category === activeCategory
  );

  const displayClasses = filteredClasses.length > 0 ? filteredClasses : allClasses;

  const toggleFavorite = (id: number) => {
    setFavorites((prev) =>
      prev.includes(id) ? prev.filter((f) => f !== id) : [...prev, id]
    );
  };

  const onSelect = useCallback(() => {
    if (!api) return;
    setCurrentSlide(api.selectedScrollSnap());
  }, [api]);

  useState(() => {
    if (!api) return;
    api.on('select', onSelect);
  });

  return (
    <section ref={ref} className="section-padding bg-muted">
      <div className="container-wellness">
        <motion.div
          initial={{ opacity: 0, y: 30 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, ease: [0.25, 0.1, 0.25, 1] }}
          className="text-center mb-12"
        >
          <h2 className="heading-section text-foreground mb-4">Movement and More</h2>
          <p className="text-body max-w-2xl mx-auto">
            Come for the workout, stay for the glow. From sculpting and skillbuilding, interval and core training to
            healthy recipes and meditation, find all your wellness needs here.
          </p>
        </motion.div>

        {/* Category Tabs */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, delay: 0.1, ease: [0.25, 0.1, 0.25, 1] }}
          className="flex flex-wrap justify-center gap-2 mb-12"
        >
          {categories.map((category) => (
            <button
              key={category}
              onClick={() => setActiveCategory(category)}
              className={`px-6 py-2.5 rounded-full text-sm font-medium transition-all ${
                activeCategory === category
                  ? 'bg-primary text-primary-foreground'
                  : 'bg-card text-foreground hover:bg-card/80 border border-border'
              }`}
            >
              {category}
            </button>
          ))}
        </motion.div>

        {/* Carousel */}
        <motion.div
          initial={{ opacity: 0, y: 30 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, delay: 0.2, ease: [0.25, 0.1, 0.25, 1] }}
        >
          <Carousel
            setApi={setApi}
            className="w-full max-w-4xl mx-auto"
            opts={{
              align: 'center',
              loop: true,
            }}
          >
            <CarouselContent>
              {displayClasses.map((classItem) => (
                <CarouselItem key={classItem.id}>
                  <div className="relative rounded-2xl overflow-hidden aspect-video">
                    <img
                      src={classItem.image}
                      alt={classItem.title}
                      className="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />

                    {/* Play Button */}
                    <button className="absolute inset-0 flex items-center justify-center group">
                      <div className="w-20 h-20 bg-primary/80 backdrop-blur-sm rounded-full flex items-center justify-center transition-all group-hover:scale-110 group-hover:bg-primary">
                        <Play className="w-8 h-8 text-primary-foreground fill-primary-foreground ml-1" />
                      </div>
                    </button>

                    {/* Info */}
                    <div className="absolute bottom-0 left-0 right-0 p-6 text-white text-center">
                      <p className="text-sm opacity-80 mb-1">{classItem.category}</p>
                      <h3 className="text-xl md:text-2xl font-medium mb-2">{classItem.title}</h3>
                      <div className="flex items-center justify-center gap-4 text-sm opacity-80">
                        <span className="flex items-center gap-1">
                          <Clock className="w-4 h-4" />
                          {classItem.duration}
                        </span>
                        <span>•</span>
                        <span>{classItem.level}</span>
                        <span>•</span>
                        <span>{classItem.instructor}</span>
                      </div>
                    </div>

                    {/* Favorite */}
                    <button
                      onClick={() => toggleFavorite(classItem.id)}
                      className={`absolute top-4 right-4 w-10 h-10 rounded-full flex items-center justify-center transition-colors ${
                        favorites.includes(classItem.id)
                          ? 'bg-primary text-primary-foreground'
                          : 'bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white'
                      }`}
                    >
                      <Heart
                        className={`w-5 h-5 ${favorites.includes(classItem.id) ? 'fill-current' : ''}`}
                      />
                    </button>
                  </div>
                </CarouselItem>
              ))}
            </CarouselContent>

            <CarouselPrevious className="left-4 bg-background/80 backdrop-blur-sm border-border hover:bg-background" />
            <CarouselNext className="right-4 bg-background/80 backdrop-blur-sm border-border hover:bg-background" />
          </Carousel>

          {/* Navigation dots */}
          <div className="flex justify-center gap-2 mt-6">
            {displayClasses.map((_, i) => (
              <button
                key={i}
                onClick={() => api?.scrollTo(i)}
                className={`w-2 h-2 rounded-full transition-all ${
                  i === currentSlide ? 'bg-primary w-6' : 'bg-foreground/30 hover:bg-foreground/50'
                }`}
              />
            ))}
          </div>
        </motion.div>
      </div>
    </section>
  );
};

export default MovementCategories;
