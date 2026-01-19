import { ArrowUpRight } from 'lucide-react';

const categories = [
  {
    name: 'Yoga & Movement',
    count: 24,
    color: 'bg-primary/10 hover:bg-primary/20',
    textColor: 'text-primary',
  },
  {
    name: 'Meditation',
    count: 18,
    color: 'bg-olive/10 hover:bg-olive/20',
    textColor: 'text-olive',
  },
  {
    name: 'Nutrition',
    count: 12,
    color: 'bg-secondary/80 hover:bg-secondary',
    textColor: 'text-foreground',
  },
  {
    name: 'Sleep & Rest',
    count: 8,
    color: 'bg-accent/30 hover:bg-accent/50',
    textColor: 'text-foreground',
  },
  {
    name: 'Stress Management',
    count: 15,
    color: 'bg-muted hover:bg-muted/80',
    textColor: 'text-foreground',
  },
  {
    name: 'Breathwork',
    count: 10,
    color: 'bg-olive/10 hover:bg-olive/20',
    textColor: 'text-olive',
  },
];

const Categories = () => {
  return (
    <section className="section-padding bg-muted/30">
      <div className="container-wellness">
        {/* Section Header */}
        <div className="text-center max-w-2xl mx-auto mb-12">
          <p className="text-caption mb-4">Explore</p>
          <h2 className="heading-section text-foreground mb-4">
            Browse by Category
          </h2>
          <p className="text-body">
            Find the perfect program for your wellness goals across our diverse range of categories.
          </p>
        </div>

        {/* Categories Grid */}
        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
          {categories.map((category) => (
            <button
              key={category.name}
              className={`group p-6 rounded-2xl ${category.color} transition-all duration-300 text-left`}
            >
              <div className="flex items-start justify-between mb-4">
                <span className="text-2xl font-serif font-medium text-foreground">
                  {category.count}
                </span>
                <ArrowUpRight className="w-5 h-5 text-muted-foreground group-hover:text-foreground group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all" />
              </div>
              <h3 className={`font-medium text-sm ${category.textColor}`}>
                {category.name}
              </h3>
              <p className="text-xs text-muted-foreground mt-1">courses</p>
            </button>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Categories;
