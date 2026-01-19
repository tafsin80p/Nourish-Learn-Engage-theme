import { Check, Sparkles } from 'lucide-react';
import { Button } from '@/components/ui/button';

const plans = [
  {
    name: 'Explorer',
    price: 'Free',
    period: '',
    description: 'Perfect for getting started with wellness',
    features: [
      'Access to 5 free courses',
      'Community forum access',
      'Weekly newsletter',
      'Mobile app access',
    ],
    cta: 'Get Started',
    popular: false,
  },
  {
    name: 'Member',
    price: '$19',
    period: '/month',
    description: 'Unlock your full wellness potential',
    features: [
      'Unlimited course access',
      'Live sessions & workshops',
      'Priority community support',
      'Downloadable resources',
      'Progress tracking',
      'Personal wellness journal',
    ],
    cta: 'Start Free Trial',
    popular: true,
  },
  {
    name: 'Annual',
    price: '$149',
    period: '/year',
    description: 'Best value for committed wellness seekers',
    features: [
      'Everything in Member',
      '2 months free (save $79)',
      '1-on-1 wellness coaching session',
      'Exclusive annual member events',
      'Early access to new courses',
    ],
    cta: 'Get Annual Plan',
    popular: false,
  },
];

const Pricing = () => {
  return (
    <section id="pricing" className="section-padding bg-muted/30">
      <div className="container-wellness">
        {/* Section Header */}
        <div className="text-center max-w-2xl mx-auto mb-16">
          <p className="text-caption mb-4">Pricing</p>
          <h2 className="heading-section text-foreground mb-4">
            Invest in Your Wellbeing
          </h2>
          <p className="text-body">
            Choose the plan that fits your journey. Start free, upgrade when you're ready.
          </p>
        </div>

        {/* Pricing Grid */}
        <div className="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
          {plans.map((plan, index) => (
            <div
              key={index}
              className={`relative bg-card rounded-3xl p-8 shadow-[var(--shadow-card)] border transition-all duration-300 hover:shadow-[var(--shadow-elevated)] ${
                plan.popular
                  ? 'border-primary shadow-[var(--shadow-elevated)] scale-105'
                  : 'border-border/50'
              }`}
            >
              {/* Popular Badge */}
              {plan.popular && (
                <div className="absolute -top-4 left-1/2 -translate-x-1/2">
                  <span className="inline-flex items-center gap-1 px-4 py-1.5 bg-primary text-primary-foreground text-xs font-medium rounded-full">
                    <Sparkles className="w-3 h-3" />
                    Most Popular
                  </span>
                </div>
              )}

              {/* Plan Header */}
              <div className="text-center mb-8">
                <h3 className="font-serif text-xl font-medium text-foreground mb-2">
                  {plan.name}
                </h3>
                <div className="flex items-baseline justify-center gap-1 mb-2">
                  <span className="font-serif text-4xl font-medium text-foreground">
                    {plan.price}
                  </span>
                  <span className="text-muted-foreground">{plan.period}</span>
                </div>
                <p className="text-sm text-muted-foreground">{plan.description}</p>
              </div>

              {/* Features */}
              <ul className="space-y-4 mb-8">
                {plan.features.map((feature, i) => (
                  <li key={i} className="flex items-start gap-3">
                    <Check className="w-5 h-5 text-olive flex-shrink-0 mt-0.5" />
                    <span className="text-sm text-muted-foreground">{feature}</span>
                  </li>
                ))}
              </ul>

              {/* CTA */}
              <Button
                className={`w-full ${
                  plan.popular ? 'btn-primary' : 'btn-secondary'
                }`}
              >
                {plan.cta}
              </Button>
            </div>
          ))}
        </div>

        {/* Payment Methods */}
        <div className="text-center mt-12">
          <p className="text-sm text-muted-foreground mb-4">
            Secure payments powered by
          </p>
          <div className="flex items-center justify-center gap-6 text-muted-foreground">
            <span className="font-medium">PayPal</span>
            <span className="font-medium">Visa</span>
            <span className="font-medium">Mastercard</span>
            <span className="font-medium">Apple Pay</span>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Pricing;
