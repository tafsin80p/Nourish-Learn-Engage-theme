import { Star, Quote } from 'lucide-react';

const testimonials = [
  {
    name: 'Jennifer Williams',
    role: 'Yoga Enthusiast',
    avatar: 'JW',
    content: 'Floara transformed my morning routine. The courses are beautifully designed and the community support keeps me motivated every single day.',
    rating: 5,
  },
  {
    name: 'David Chen',
    role: 'Wellness Seeker',
    avatar: 'DC',
    content: 'I\'ve tried many wellness platforms, but Floara stands out with its holistic approach. The meditation courses have helped me manage stress like never before.',
    rating: 5,
  },
  {
    name: 'Amanda Foster',
    role: 'Busy Professional',
    avatar: 'AF',
    content: 'As a working mom, I needed flexibility. Floara\'s on-the-go approach lets me practice wellness anywhere, anytime. It\'s been life-changing.',
    rating: 5,
  },
];

const Testimonials = () => {
  return (
    <section className="section-padding">
      <div className="container-wellness">
        {/* Section Header */}
        <div className="text-center max-w-2xl mx-auto mb-16">
          <p className="text-caption mb-4">Testimonials</p>
          <h2 className="heading-section text-foreground mb-4">
            Stories of Transformation
          </h2>
          <p className="text-body">
            Hear from our community members who have embarked on their wellness journey with Floara.
          </p>
        </div>

        {/* Testimonials Grid */}
        <div className="grid md:grid-cols-3 gap-8">
          {testimonials.map((testimonial, index) => (
            <div
              key={index}
              className="bg-card rounded-3xl p-8 shadow-[var(--shadow-card)] border border-border/50 relative"
            >
              {/* Quote Icon */}
              <Quote className="absolute top-6 right-6 w-8 h-8 text-muted/50" />

              {/* Rating */}
              <div className="flex gap-1 mb-6">
                {[...Array(testimonial.rating)].map((_, i) => (
                  <Star key={i} className="w-4 h-4 fill-primary text-primary" />
                ))}
              </div>

              {/* Content */}
              <p className="text-foreground leading-relaxed mb-8">
                "{testimonial.content}"
              </p>

              {/* Author */}
              <div className="flex items-center gap-4">
                <div className="w-12 h-12 rounded-full bg-secondary flex items-center justify-center font-medium text-foreground">
                  {testimonial.avatar}
                </div>
                <div>
                  <p className="font-medium text-foreground">{testimonial.name}</p>
                  <p className="text-sm text-muted-foreground">{testimonial.role}</p>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Testimonials;
