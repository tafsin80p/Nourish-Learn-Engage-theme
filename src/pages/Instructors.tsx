import { useState, useMemo } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Search, Star, Users, Play, Instagram, Youtube, Globe, Filter } from 'lucide-react';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';
import { instructors, Instructor } from '@/data/instructors';

const categories = ['All', 'Yoga', 'Fitness', 'Meditation', 'Pilates', 'Nutrition', 'Sleep', 'Recovery'];

const Instructors = () => {
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('All');
  const [sortBy, setSortBy] = useState('popular');

  const filteredInstructors = useMemo(() => {
    let result = [...instructors];

    // Filter by search
    if (searchQuery) {
      const query = searchQuery.toLowerCase();
      result = result.filter(
        (instructor) =>
          instructor.name.toLowerCase().includes(query) ||
          instructor.specialty.toLowerCase().includes(query) ||
          instructor.categories.some((cat) => cat.toLowerCase().includes(query))
      );
    }

    // Filter by category
    if (selectedCategory !== 'All') {
      result = result.filter((instructor) =>
        instructor.categories.some((cat) => cat.toLowerCase() === selectedCategory.toLowerCase())
      );
    }

    // Sort
    switch (sortBy) {
      case 'popular':
        result.sort((a, b) => b.students - a.students);
        break;
      case 'rating':
        result.sort((a, b) => b.rating - a.rating);
        break;
      case 'classes':
        result.sort((a, b) => b.classes - a.classes);
        break;
      case 'name':
        result.sort((a, b) => a.name.localeCompare(b.name));
        break;
    }

    return result;
  }, [searchQuery, selectedCategory, sortBy]);

  const containerVariants = {
    hidden: {},
    visible: {
      transition: {
        staggerChildren: 0.1,
      },
    },
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: {
      opacity: 1,
      y: 0,
      transition: {
        duration: 0.5,
        ease: 'easeOut',
      },
    },
  };

  return (
    <div className="min-h-screen bg-background">
      <Navbar />

      {/* Hero Section */}
      <section className="pt-24 pb-12 bg-gradient-to-b from-muted/50 to-background">
        <div className="container-wellness">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            className="text-center max-w-3xl mx-auto"
          >
            <p className="text-caption text-primary mb-3">World-Class Teachers</p>
            <h1 className="heading-display text-foreground mb-6">Meet Our Instructors</h1>
            <p className="text-body text-lg">
              Learn from the best in the industry. Our instructors bring decades of experience
              and passion to help you achieve your wellness goals.
            </p>
          </motion.div>
        </div>
      </section>

      {/* Filters Section */}
      <section className="py-8 border-b border-border/50 bg-card/50 sticky top-16 z-40 backdrop-blur-md">
        <div className="container-wellness">
          <div className="flex flex-col md:flex-row gap-4 items-center justify-between">
            {/* Search */}
            <div className="relative w-full md:w-80">
              <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
              <Input
                placeholder="Search instructors..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className="pl-10"
              />
            </div>

            {/* Category Filters */}
            <div className="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 w-full md:w-auto">
              {categories.map((category) => (
                <Button
                  key={category}
                  variant={selectedCategory === category ? 'default' : 'outline'}
                  size="sm"
                  onClick={() => setSelectedCategory(category)}
                  className="whitespace-nowrap"
                >
                  {category}
                </Button>
              ))}
            </div>

            {/* Sort */}
            <Select value={sortBy} onValueChange={setSortBy}>
              <SelectTrigger className="w-40">
                <SelectValue placeholder="Sort by" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="popular">Most Popular</SelectItem>
                <SelectItem value="rating">Highest Rated</SelectItem>
                <SelectItem value="classes">Most Classes</SelectItem>
                <SelectItem value="name">Name A-Z</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>
      </section>

      {/* Instructors Grid */}
      <section className="section-padding">
        <div className="container-wellness">
          <div className="flex items-center justify-between mb-8">
            <p className="text-muted-foreground">
              {filteredInstructors.length} instructor{filteredInstructors.length !== 1 ? 's' : ''} found
            </p>
          </div>

          <motion.div
            variants={containerVariants}
            initial="hidden"
            animate="visible"
            className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
          >
            {filteredInstructors.map((instructor) => (
              <InstructorCard key={instructor.id} instructor={instructor} variants={itemVariants} />
            ))}
          </motion.div>

          {filteredInstructors.length === 0 && (
            <div className="text-center py-16">
              <p className="text-muted-foreground text-lg">No instructors found matching your criteria.</p>
              <Button
                variant="outline"
                className="mt-4"
                onClick={() => {
                  setSearchQuery('');
                  setSelectedCategory('All');
                }}
              >
                Clear Filters
              </Button>
            </div>
          )}
        </div>
      </section>

      {/* CTA Section */}
      <section className="section-padding bg-primary/5">
        <div className="container-wellness text-center">
          <h2 className="heading-section text-foreground mb-4">Become an Instructor</h2>
          <p className="text-body max-w-2xl mx-auto mb-8">
            Share your expertise with our global community. Join our team of world-class instructors
            and inspire thousands of students on their wellness journey.
          </p>
          <Link to="/auth">
            <Button size="lg" className="bg-primary text-primary-foreground">
              Apply to Teach
            </Button>
          </Link>
        </div>
      </section>

      <Footer />
    </div>
  );
};

interface InstructorCardProps {
  instructor: Instructor;
  variants: any;
}

const InstructorCard = ({ instructor, variants }: InstructorCardProps) => {
  return (
    <motion.div variants={variants}>
      <Link
        to={`/instructors/${instructor.id}`}
        className="group block bg-card rounded-2xl overflow-hidden border border-border/50 hover:shadow-[var(--shadow-elevated)] hover:-translate-y-1 transition-all duration-300"
      >
        {/* Image */}
        <div className="relative aspect-[3/4] overflow-hidden">
          <img
            src={instructor.image}
            alt={instructor.name}
            className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />

          {/* Overlay Content */}
          <div className="absolute inset-x-0 bottom-0 p-5">
            <Badge className="bg-primary/90 text-primary-foreground mb-2">
              {instructor.specialty}
            </Badge>
            <h3 className="text-white text-xl font-serif font-medium mb-1">{instructor.name}</h3>
            <p className="text-white/70 text-sm">{instructor.bio}</p>
          </div>

          {/* Social Links */}
          <div className="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
            {instructor.socialLinks.instagram && (
              <span className="p-2 rounded-full bg-white/20 backdrop-blur-sm">
                <Instagram className="w-4 h-4 text-white" />
              </span>
            )}
            {instructor.socialLinks.youtube && (
              <span className="p-2 rounded-full bg-white/20 backdrop-blur-sm">
                <Youtube className="w-4 h-4 text-white" />
              </span>
            )}
          </div>
        </div>

        {/* Stats */}
        <div className="p-4 bg-card border-t border-border/50">
          <div className="flex items-center justify-between text-sm">
            <div className="flex items-center gap-1 text-amber-500">
              <Star className="w-4 h-4 fill-current" />
              <span className="font-medium">{instructor.rating}</span>
            </div>
            <div className="flex items-center gap-1 text-muted-foreground">
              <Users className="w-4 h-4" />
              <span>{(instructor.students / 1000).toFixed(0)}k students</span>
            </div>
            <div className="flex items-center gap-1 text-muted-foreground">
              <Play className="w-4 h-4" />
              <span>{instructor.classes} classes</span>
            </div>
          </div>
        </div>
      </Link>
    </motion.div>
  );
};

export default Instructors;
