import { useState } from 'react';
import { X, ChevronDown, Lock } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Link } from 'react-router-dom';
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

import courseYoga from '@/assets/course-yoga.jpg';
import courseMeditation from '@/assets/course-meditation.jpg';
import courseNutrition from '@/assets/course-nutrition.jpg';
import courseSleep from '@/assets/course-sleep.jpg';

interface Course {
  id: number;
  title: string;
  instructor: string;
  category: string;
  image: string;
  duration: string;
  level: 'Beginner' | 'Moderate' | 'Advanced';
  series?: string;
  isPremium?: boolean;
}

const filterCategories = [
  { name: 'YOGA', key: 'yoga' },
  { name: 'FITNESS', key: 'fitness' },
  { name: 'MINDFULNESS', key: 'mindfulness' },
  { name: 'WELLNESS', key: 'wellness' },
  { name: 'SKILLS', key: 'skills' },
  { name: 'DURATION', key: 'duration' },
  { name: 'FOCUS AREA', key: 'focus' },
  { name: 'EQUIPMENT', key: 'equipment' },
  { name: 'DIFFICULTY', key: 'difficulty' },
  { name: 'INTENSITY', key: 'intensity' },
  { name: 'INSTRUCTORS', key: 'instructors' },
];

const Courses = () => {
  const [activeFilters, setActiveFilters] = useState<string[]>(['Wellness']);
  const [sortBy, setSortBy] = useState('newest');

  const courses: Course[] = [
    {
      id: 1,
      title: 'Morning Elixir',
      instructor: 'Diana Wiler',
      category: 'NUTRITION',
      image: courseNutrition,
      duration: '5:14',
      level: 'Beginner',
      series: '3 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 2,
      title: 'Glow & Radiate',
      instructor: 'Diana Wiler',
      category: 'SELF-CARE',
      image: courseMeditation,
      duration: '7:18',
      level: 'Beginner',
      series: '3 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 3,
      title: 'Breath of Presence',
      instructor: 'Diana Wiler',
      category: 'SELF-CARE',
      image: courseYoga,
      duration: '10:05',
      level: 'Beginner',
      series: '3 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 4,
      title: 'Fire Within',
      instructor: 'Diana Wiler',
      category: 'SELF-CARE',
      image: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
      duration: '8:16',
      level: 'Beginner',
      series: '3 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 5,
      title: 'Circulation & Renewal',
      instructor: 'Diana Wiler',
      category: 'SELF-CARE',
      image: 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
      duration: '2:03',
      level: 'Beginner',
      series: '3 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 6,
      title: 'Essence of Hydration',
      instructor: 'Diana Wiler',
      category: 'SELF-CARE',
      image: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600',
      duration: '3:37',
      level: 'Beginner',
      series: '3 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 7,
      title: 'The Art of Renewal',
      instructor: 'Diana Wiler',
      category: 'SELF-CARE',
      image: courseSleep,
      duration: '3:25',
      level: 'Beginner',
      series: '7 Day Reset Ritual',
      isPremium: true,
    },
    {
      id: 8,
      title: 'Stress Relief Protocol',
      instructor: 'Emily Stone',
      category: 'SELF-CARE',
      image: 'https://images.unsplash.com/photo-1599447421416-3414500d18a5?w=600',
      duration: '6:21',
      level: 'Beginner',
      series: 'Embodied Recovery',
      isPremium: true,
    },
    {
      id: 9,
      title: 'Acupressure Wind Down',
      instructor: 'Emily Stone',
      category: 'SELF-CARE',
      image: 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?w=600',
      duration: '5:17',
      level: 'Beginner',
      series: 'Embodied Recovery',
      isPremium: true,
    },
    {
      id: 10,
      title: 'Energy & Immunity Tea',
      instructor: 'Emily Stone',
      category: 'NUTRITION',
      image: 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600',
      duration: '2:09',
      level: 'Beginner',
      series: 'Embodied Recovery',
      isPremium: true,
    },
    {
      id: 11,
      title: 'Gua Sha Tension Release',
      instructor: 'Emily Stone',
      category: 'SELF-CARE',
      image: 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?w=600',
      duration: '7:45',
      level: 'Beginner',
      series: 'Embodied Recovery',
      isPremium: true,
    },
    {
      id: 12,
      title: 'How To Nourish Your Microbiome',
      instructor: 'Dr. Amy Shah',
      category: 'NUTRITION',
      image: 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=600',
      duration: '3:18',
      level: 'Beginner',
      series: '7 Days to Gut Health',
      isPremium: true,
    },
  ];

  const removeFilter = (filter: string) => {
    setActiveFilters(activeFilters.filter(f => f !== filter));
  };

  const clearFilters = () => {
    setActiveFilters([]);
  };

  return (
    <div className="min-h-screen bg-background">
      <Navbar />
      
      <main className="pt-16">
        {/* Dark Header Banner */}
        <section className="bg-foreground py-12 md:py-16">
          <div className="container mx-auto px-4 md:px-8 lg:px-16 text-center">
            <h1 className="text-3xl md:text-4xl lg:text-5xl font-serif font-medium text-background uppercase tracking-wider mb-4">
              Class Finder
            </h1>
            <p className="text-background/70 text-sm md:text-base uppercase tracking-wide">
              Find the perfect workout or wellness class to match your mood.
            </p>
          </div>
        </section>

        {/* Active Filter Pills */}
        {activeFilters.length > 0 && (
          <div className="border-b border-border">
            <div className="container mx-auto px-4 md:px-8 lg:px-16 py-4">
              <div className="flex flex-wrap items-center gap-2">
                {activeFilters.map((filter) => (
                  <button
                    key={filter}
                    onClick={() => removeFilter(filter)}
                    className="inline-flex items-center gap-1.5 px-3 py-1.5 bg-muted rounded text-sm text-foreground hover:bg-muted/80 transition-colors"
                  >
                    {filter}
                    <X className="w-3.5 h-3.5" />
                  </button>
                ))}
              </div>
            </div>
          </div>
        )}

        {/* Main Content */}
        <section className="py-8 md:py-12">
          <div className="container mx-auto px-4 md:px-8 lg:px-16">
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

                <div className="space-y-0">
                  {filterCategories.map((filter) => (
                    <Collapsible key={filter.key}>
                      <CollapsibleTrigger className="flex items-center justify-between w-full py-3 text-sm font-medium text-foreground hover:text-muted-foreground transition-colors border-b border-border/50">
                        <span>{filter.name}</span>
                        <ChevronDown className="w-4 h-4" />
                      </CollapsibleTrigger>
                      <CollapsibleContent className="py-3">
                        <div className="space-y-2 text-sm text-muted-foreground">
                          <label className="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" className="rounded border-border" />
                            <span>All</span>
                          </label>
                          <label className="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" className="rounded border-border" />
                            <span>Beginner</span>
                          </label>
                          <label className="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" className="rounded border-border" />
                            <span>Intermediate</span>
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
                    {courses.length} Classes
                  </span>
                  <Select value={sortBy} onValueChange={setSortBy}>
                    <SelectTrigger className="w-32 h-9 text-sm border-border">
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
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-8">
                  {courses.map((course) => (
                    <Link
                      key={course.id}
                      to={`/courses/${course.id}`}
                      className="group"
                    >
                      {/* Thumbnail */}
                      <div className="relative aspect-video rounded-lg overflow-hidden mb-3">
                        <img
                          src={course.image}
                          alt={course.title}
                          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        />
                        
                        {/* Duration Badge */}
                        <div className="absolute bottom-3 left-3 bg-black/70 text-white text-xs px-2 py-1 rounded">
                          {course.duration}
                        </div>
                        
                        {/* Premium Badge */}
                        {course.isPremium && (
                          <div className="absolute bottom-3 right-3 bg-black/70 text-white text-xs px-2 py-1 rounded flex items-center gap-1">
                            <Lock className="w-3 h-3" />
                            <span>Premium</span>
                          </div>
                        )}
                      </div>

                      {/* Class Info */}
                      <h3 className="font-medium text-foreground group-hover:text-primary transition-colors mb-1">
                        {course.title}
                      </h3>
                      <p className="text-sm text-muted-foreground mb-0.5">
                        {course.instructor}
                      </p>
                      <p className="text-sm text-muted-foreground mb-1.5">
                        {course.level}
                      </p>
                      
                      {course.series && (
                        <p className="text-sm text-muted-foreground mb-2">
                          Series: <span className="underline hover:no-underline">{course.series}</span>
                        </p>
                      )}
                      
                      <Badge variant="outline" className="text-xs font-medium uppercase">
                        {course.category}
                      </Badge>
                    </Link>
                  ))}
                </div>

                {/* Load More Button */}
                <div className="text-center mt-12">
                  <button className="text-sm font-medium uppercase tracking-wide underline hover:no-underline text-foreground">
                    See More Classes
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};

export default Courses;
