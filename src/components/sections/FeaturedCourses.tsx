import { ArrowRight, Clock, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import courseYoga from '@/assets/course-yoga.jpg';
import courseMeditation from '@/assets/course-meditation.jpg';
import courseNutrition from '@/assets/course-nutrition.jpg';
import courseSleep from '@/assets/course-sleep.jpg';

const courses = [
  {
    id: 1,
    title: 'Foundations of Yoga',
    category: 'Movement',
    image: courseYoga,
    duration: '8 weeks',
    students: 2340,
    description: 'Build strength, flexibility, and mindfulness through foundational yoga practices.',
  },
  {
    id: 2,
    title: 'Mindful Meditation',
    category: 'Mindfulness',
    image: courseMeditation,
    duration: '6 weeks',
    students: 3120,
    description: 'Discover inner peace and clarity with guided meditation techniques.',
  },
  {
    id: 3,
    title: 'Nourishing Nutrition',
    category: 'Nutrition',
    image: courseNutrition,
    duration: '4 weeks',
    students: 1890,
    description: 'Transform your relationship with food through mindful eating practices.',
  },
  {
    id: 4,
    title: 'Restorative Sleep',
    category: 'Rest',
    image: courseSleep,
    duration: '3 weeks',
    students: 2560,
    description: 'Unlock the secrets to deep, rejuvenating sleep and wake refreshed.',
  },
];

const FeaturedCourses = () => {
  return (
    <section id="courses" className="section-padding bg-muted/30">
      <div className="container-wellness">
        {/* Section Header */}
        <div className="text-center max-w-2xl mx-auto mb-16">
          <p className="text-caption mb-4">Featured Programs</p>
          <h2 className="heading-section text-foreground mb-4">
            Transform Your Wellness Journey
          </h2>
          <p className="text-body">
            Explore our curated collection of expert-led courses designed to nurture 
            your mind, body, and spirit.
          </p>
        </div>

        {/* Course Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          {courses.map((course, index) => (
            <article
              key={course.id}
              className="card-wellness group cursor-pointer"
              style={{ animationDelay: `${index * 0.1}s` }}
            >
              {/* Image */}
              <div className="relative aspect-square overflow-hidden">
                <img
                  src={course.image}
                  alt={course.title}
                  className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                <div className="absolute top-4 left-4">
                  <span className="px-3 py-1 bg-background/90 backdrop-blur-sm rounded-full text-xs font-medium text-foreground">
                    {course.category}
                  </span>
                </div>
              </div>

              {/* Content */}
              <div className="p-6">
                <h3 className="heading-card text-foreground mb-2 group-hover:text-primary transition-colors">
                  {course.title}
                </h3>
                <p className="text-sm text-muted-foreground mb-4 line-clamp-2">
                  {course.description}
                </p>

                {/* Meta */}
                <div className="flex items-center gap-4 text-xs text-muted-foreground">
                  <div className="flex items-center gap-1">
                    <Clock className="w-3.5 h-3.5" />
                    <span>{course.duration}</span>
                  </div>
                  <div className="flex items-center gap-1">
                    <Users className="w-3.5 h-3.5" />
                    <span>{course.students.toLocaleString()} students</span>
                  </div>
                </div>
              </div>
            </article>
          ))}
        </div>

        {/* CTA */}
        <div className="text-center mt-12">
          <Button className="btn-secondary group">
            View All Courses
            <ArrowRight className="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" />
          </Button>
        </div>
      </div>
    </section>
  );
};

export default FeaturedCourses;
