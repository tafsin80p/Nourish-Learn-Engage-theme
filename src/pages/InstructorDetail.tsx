import { useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { 
  Instagram, Globe, ChevronDown, Clock, Lock
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import {
  Collapsible,
  CollapsibleContent,
  CollapsibleTrigger,
} from "@/components/ui/collapsible";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';
import { getInstructorById, instructors } from '@/data/instructors';

// Mock classes for the instructor
const mockClasses = [
  {
    id: 1,
    title: 'Full Body Light Weights',
    image: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600',
    duration: '22:15',
    level: 'Moderate',
    category: 'STRENGTH',
    isPremium: true,
  },
  {
    id: 2,
    title: 'Banded Booty Work',
    image: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600',
    duration: '11:06',
    level: 'Moderate',
    category: 'STRENGTH',
    isPremium: true,
  },
  {
    id: 3,
    title: 'Quick Core Crunch',
    image: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
    duration: '14:53',
    level: 'Beginner',
    category: 'STRENGTH',
    series: 'Glow & Go',
    isPremium: true,
  },
  {
    id: 4,
    title: 'Rapid Booty Burnout',
    image: 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
    duration: '17:11',
    level: 'Beginner',
    category: 'STRENGTH',
    series: 'Glow & Go',
    isPremium: true,
  },
  {
    id: 5,
    title: 'Upper Body On the Go',
    image: 'https://images.unsplash.com/photo-1599447421416-3414500d18a5?w=600',
    duration: '18:24',
    level: 'Beginner',
    category: 'STRENGTH',
    series: 'Glow & Go',
    isPremium: true,
  },
  {
    id: 6,
    title: 'Full Body Express',
    image: 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?w=600',
    duration: '17:55',
    level: 'Beginner',
    category: 'STRENGTH',
    series: 'Glow & Go',
    isPremium: true,
  },
];

const filterCategories = [
  { name: 'YOGA', count: 12 },
  { name: 'FITNESS', count: 8 },
  { name: 'DURATION', count: 0 },
  { name: 'FOCUS AREA', count: 0 },
  { name: 'EQUIPMENT', count: 0 },
  { name: 'DIFFICULTY', count: 0 },
  { name: 'INTENSITY', count: 0 },
];

const InstructorDetail = () => {
  const { id } = useParams<{ id: string }>();
  const instructor = getInstructorById(id || '');
  const [activeFilters, setActiveFilters] = useState<string[]>([]);
  const [sortBy, setSortBy] = useState('newest');

  if (!instructor) {
    return (
      <div className="min-h-screen bg-background">
        <Navbar />
        <div className="container mx-auto px-4 py-32 text-center">
          <h1 className="text-3xl font-serif font-medium text-foreground mb-4">Instructor Not Found</h1>
          <p className="text-muted-foreground mb-8">
            The instructor you're looking for doesn't exist.
          </p>
          <Link to="/instructors">
            <Button>Back to Instructors</Button>
          </Link>
        </div>
        <Footer />
      </div>
    );
  }

  const clearFilters = () => {
    setActiveFilters([]);
  };

  return (
    <div className="min-h-screen bg-background">
      <Navbar />

      {/* Hero Banner Section */}
      <section className="relative h-[50vh] md:h-[60vh] w-full overflow-hidden">
        {/* Background Image */}
        <div className="absolute inset-0">
          <img
            src={instructor.image}
            alt={instructor.name}
            className="w-full h-full object-cover object-top"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-black/50 via-black/20 to-transparent" />
        </div>

        {/* Centered Name & Social Icons */}
        <div className="absolute inset-0 flex flex-col items-center justify-center text-center">
          <motion.h1
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            className="text-4xl md:text-5xl lg:text-6xl font-serif font-medium text-white tracking-wide uppercase"
          >
            {instructor.name}
          </motion.h1>
          
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ duration: 0.6, delay: 0.2 }}
            className="flex items-center gap-4 mt-4"
          >
            {instructor.socialLinks.instagram && (
              <a
                href={instructor.socialLinks.instagram}
                target="_blank"
                rel="noopener noreferrer"
                className="text-white/80 hover:text-white transition-colors"
              >
                <Instagram className="w-5 h-5" />
              </a>
            )}
            {instructor.socialLinks.website && (
              <a
                href={instructor.socialLinks.website}
                target="_blank"
                rel="noopener noreferrer"
                className="text-white/80 hover:text-white transition-colors"
              >
                <Globe className="w-5 h-5" />
              </a>
            )}
          </motion.div>
        </div>
      </section>

      {/* Bio Section with Overlapping Profile Image */}
      <section className="relative bg-background">
        <div className="container mx-auto px-4 md:px-8 lg:px-16">
          <div className="flex flex-col md:flex-row gap-6 md:gap-10 py-8 md:py-12">
            {/* Profile Image - Overlapping */}
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5 }}
              className="flex-shrink-0 -mt-20 md:-mt-24 z-10"
            >
              <div className="w-32 h-32 md:w-40 md:h-40 lg:w-48 lg:h-48 rounded-full overflow-hidden border-4 border-background shadow-lg">
                <img
                  src={instructor.image}
                  alt={instructor.name}
                  className="w-full h-full object-cover"
                />
              </div>
            </motion.div>

            {/* Bio Text */}
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.5, delay: 0.1 }}
              className="flex-1 pt-2 md:pt-4"
            >
              <p className="text-foreground leading-relaxed text-sm md:text-base">
                {instructor.name.split(' ')[0]} is a certified strength coach and wellness instructor based in the wellness community. 
                {instructor.fullBio || instructor.bio} Through dedicated efforts to become certified, 
                they have built a loyal following and aim to inspire and uplift all students. 
                Their bright personality and fun energy will encourage you through every session. 
                You'll leave their classes feeling strong, accomplished, and motivated to keep coming back for more.
              </p>
            </motion.div>
          </div>
        </div>

        {/* Divider */}
        <div className="border-t border-border" />
      </section>

      {/* Classes Section */}
      <section className="py-12 md:py-16">
        <div className="container mx-auto px-4 md:px-8 lg:px-16">
          {/* Section Title */}
          <h2 className="text-2xl md:text-3xl font-serif font-medium text-foreground text-center mb-6 uppercase tracking-wide">
            {instructor.name.split(' ')[0]}'s Classes & Series
          </h2>

          {/* Tabs */}
          <Tabs defaultValue="classes" className="w-full">
            <div className="flex justify-center mb-8">
              <TabsList className="bg-transparent border-b border-border rounded-none p-0 h-auto">
                <TabsTrigger 
                  value="classes" 
                  className="rounded-none border-b-2 border-transparent data-[state=active]:border-foreground data-[state=active]:bg-transparent px-6 py-3 text-sm font-medium uppercase tracking-wide"
                >
                  Classes
                </TabsTrigger>
                <TabsTrigger 
                  value="series"
                  className="rounded-none border-b-2 border-transparent data-[state=active]:border-foreground data-[state=active]:bg-transparent px-6 py-3 text-sm font-medium uppercase tracking-wide"
                >
                  Series
                </TabsTrigger>
              </TabsList>
            </div>

            <TabsContent value="classes">
              <div className="flex flex-col lg:flex-row gap-8">
                {/* Filters Sidebar */}
                <div className="lg:w-56 flex-shrink-0">
                  <div className="flex items-center justify-between mb-4">
                    <span className="text-sm text-muted-foreground">
                      Filters ({activeFilters.length})
                    </span>
                    <button 
                      onClick={clearFilters}
                      className="text-sm text-foreground underline hover:no-underline"
                    >
                      Clear All
                    </button>
                  </div>

                  <div className="space-y-1">
                    {filterCategories.map((filter) => (
                      <Collapsible key={filter.name}>
                        <CollapsibleTrigger className="flex items-center justify-between w-full py-3 text-sm font-medium text-foreground hover:text-muted-foreground transition-colors">
                          <span>{filter.name}</span>
                          <ChevronDown className="w-4 h-4" />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pb-3">
                          <div className="pl-2 space-y-2 text-sm text-muted-foreground">
                            <label className="flex items-center gap-2 cursor-pointer">
                              <input type="checkbox" className="rounded" />
                              <span>Option 1</span>
                            </label>
                            <label className="flex items-center gap-2 cursor-pointer">
                              <input type="checkbox" className="rounded" />
                              <span>Option 2</span>
                            </label>
                          </div>
                        </CollapsibleContent>
                      </Collapsible>
                    ))}
                  </div>
                </div>

                {/* Classes Grid */}
                <div className="flex-1">
                  {/* Sort Header */}
                  <div className="flex items-center justify-between mb-6">
                    <span className="text-sm text-muted-foreground">
                      {mockClasses.length} Classes
                    </span>
                    <Select value={sortBy} onValueChange={setSortBy}>
                      <SelectTrigger className="w-32 h-9 text-sm">
                        <SelectValue />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="newest">Newest</SelectItem>
                        <SelectItem value="oldest">Oldest</SelectItem>
                        <SelectItem value="popular">Popular</SelectItem>
                        <SelectItem value="duration">Duration</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>

                  {/* Grid */}
                  <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {mockClasses.map((classItem) => (
                      <Link
                        key={classItem.id}
                        to={`/courses/${classItem.id}`}
                        className="group"
                      >
                        {/* Thumbnail */}
                        <div className="relative aspect-video rounded-lg overflow-hidden mb-3">
                          <img
                            src={classItem.image}
                            alt={classItem.title}
                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                          />
                          
                          {/* Duration Badge */}
                          <div className="absolute bottom-3 left-3 bg-black/70 text-white text-xs px-2 py-1 rounded">
                            {classItem.duration}
                          </div>
                          
                          {/* Premium Badge */}
                          {classItem.isPremium && (
                            <div className="absolute bottom-3 right-3 bg-black/70 text-white text-xs px-2 py-1 rounded flex items-center gap-1">
                              <Lock className="w-3 h-3" />
                              <span>Premium</span>
                            </div>
                          )}
                        </div>

                        {/* Class Info */}
                        <h3 className="font-medium text-foreground group-hover:text-primary transition-colors mb-1">
                          {classItem.title}
                        </h3>
                        <p className="text-sm text-muted-foreground mb-1">
                          {instructor.name}
                        </p>
                        <p className="text-sm text-muted-foreground mb-2">
                          {classItem.level}
                        </p>
                        
                        {classItem.series && (
                          <p className="text-sm text-muted-foreground mb-2">
                            Series: <span className="underline">{classItem.series}</span>
                          </p>
                        )}
                        
                        <Badge variant="outline" className="text-xs font-medium">
                          {classItem.category}
                        </Badge>
                      </Link>
                    ))}
                  </div>

                  {/* Load More Button */}
                  <div className="text-center mt-12">
                    <Button 
                      variant="ghost" 
                      className="text-sm font-medium uppercase tracking-wide underline hover:no-underline"
                    >
                      See More of {instructor.name.split(' ')[0]}'s Classes
                    </Button>
                  </div>
                </div>
              </div>
            </TabsContent>

            <TabsContent value="series">
              <div className="text-center py-16">
                <p className="text-muted-foreground">Series content coming soon...</p>
              </div>
            </TabsContent>
          </Tabs>
        </div>
      </section>

      {/* Other Instructors */}
      <section className="py-12 md:py-16 bg-muted/30">
        <div className="container mx-auto px-4 md:px-8 lg:px-16">
          <h2 className="text-2xl md:text-3xl font-serif font-medium text-foreground text-center mb-8 uppercase tracking-wide">
            Other Instructors You May Like
          </h2>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            {instructors
              .filter((i) => i.id !== instructor.id)
              .slice(0, 4)
              .map((otherInstructor) => (
                <Link
                  key={otherInstructor.id}
                  to={`/instructors/${otherInstructor.id}`}
                  className="group"
                >
                  <div className="relative aspect-[3/4] rounded-xl overflow-hidden mb-3">
                    <img
                      src={otherInstructor.image}
                      alt={otherInstructor.name}
                      className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
                    <div className="absolute bottom-3 left-3 right-3">
                      <p className="text-white font-medium">{otherInstructor.name}</p>
                      <p className="text-white/70 text-sm">{otherInstructor.specialty}</p>
                    </div>
                  </div>
                </Link>
              ))}
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default InstructorDetail;
