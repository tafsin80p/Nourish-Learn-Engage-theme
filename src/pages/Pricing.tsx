import { useState } from 'react';
import { Check, Zap, Crown, Building, CreditCard, Wallet } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Switch } from '@/components/ui/switch';
import { Badge } from '@/components/ui/badge';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';

const Pricing = () => {
  const [isAnnual, setIsAnnual] = useState(true);

  const plans = [
    {
      name: 'Starter',
      icon: Zap,
      description: 'Perfect for getting started with wellness',
      monthlyPrice: 19,
      annualPrice: 15,
      features: [
        'Access to 50+ courses',
        'Basic community access',
        'Mobile app access',
        'Email support',
        'Course certificates',
      ],
      notIncluded: [
        'Live sessions',
        'Personalized plans',
        'Priority support',
      ],
      cta: 'Start Free Trial',
      popular: false,
    },
    {
      name: 'Professional',
      icon: Crown,
      description: 'For dedicated wellness enthusiasts',
      monthlyPrice: 39,
      annualPrice: 29,
      features: [
        'Access to all 500+ courses',
        'Full community access',
        'Live group sessions (8/month)',
        'Downloadable resources',
        'Priority email support',
        'Progress tracking',
        'Personalized recommendations',
        'Course certificates',
      ],
      notIncluded: [
        '1-on-1 coaching',
      ],
      cta: 'Start Free Trial',
      popular: true,
    },
    {
      name: 'Enterprise',
      icon: Building,
      description: 'For teams and organizations',
      monthlyPrice: 99,
      annualPrice: 79,
      features: [
        'Everything in Professional',
        'Unlimited team members',
        '1-on-1 coaching sessions',
        'Custom learning paths',
        'Team analytics dashboard',
        'Dedicated account manager',
        'API access',
        'Custom integrations',
        'White-label options',
      ],
      notIncluded: [],
      cta: 'Contact Sales',
      popular: false,
    },
  ];

  const faqs = [
    {
      question: 'Can I switch plans at any time?',
      answer: 'Yes! You can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.',
    },
    {
      question: 'Is there a free trial?',
      answer: 'Absolutely! All plans come with a 7-day free trial. No credit card required to start.',
    },
    {
      question: 'What payment methods do you accept?',
      answer: 'We accept all major credit cards, PayPal, Apple Pay, Google Pay, and bank transfers for annual plans.',
    },
    {
      question: 'Can I cancel anytime?',
      answer: 'Yes, you can cancel your subscription at any time. You\'ll continue to have access until the end of your billing period.',
    },
    {
      question: 'Do you offer refunds?',
      answer: 'We offer a 30-day money-back guarantee for all new subscriptions. If you\'re not satisfied, we\'ll refund your payment.',
    },
    {
      question: 'Is there a student discount?',
      answer: 'Yes! Students get 50% off any plan. Just verify your student status during checkout.',
    },
  ];

  const paymentMethods = [
    { name: 'Visa', icon: CreditCard },
    { name: 'Mastercard', icon: CreditCard },
    { name: 'PayPal', icon: Wallet },
    { name: 'Apple Pay', icon: Wallet },
  ];

  return (
    <div className="min-h-screen bg-background">
      <Navbar />
      
      <main className="pt-24 pb-20">
        {/* Header */}
        <section className="py-16 text-center">
          <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <Badge className="bg-primary/20 text-primary mb-6">Pricing</Badge>
            <h1 className="heading-display text-foreground mb-6">
              Invest in Your{' '}
              <span className="text-primary italic">Wellness</span>
            </h1>
            <p className="text-xl text-muted-foreground mb-10 max-w-2xl mx-auto">
              Choose the plan that fits your journey. Start with a free trial and upgrade anytime.
            </p>

            {/* Billing Toggle */}
            <div className="flex items-center justify-center gap-4">
              <span className={`text-sm ${!isAnnual ? 'text-foreground font-medium' : 'text-muted-foreground'}`}>
                Monthly
              </span>
              <Switch checked={isAnnual} onCheckedChange={setIsAnnual} />
              <span className={`text-sm ${isAnnual ? 'text-foreground font-medium' : 'text-muted-foreground'}`}>
                Annual
              </span>
              {isAnnual && (
                <Badge className="bg-olive text-white">Save 25%</Badge>
              )}
            </div>
          </div>
        </section>

        {/* Pricing Cards */}
        <section className="py-8">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {plans.map((plan, index) => (
                <div 
                  key={index}
                  className={`relative bg-card rounded-3xl border-2 p-8 ${
                    plan.popular 
                      ? 'border-primary shadow-xl scale-105' 
                      : 'border-border/50'
                  }`}
                >
                  {plan.popular && (
                    <Badge className="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-primary-foreground">
                      Most Popular
                    </Badge>
                  )}

                  <div className="text-center mb-8">
                    <div className={`w-14 h-14 rounded-2xl mx-auto mb-4 flex items-center justify-center ${
                      plan.popular ? 'bg-primary text-primary-foreground' : 'bg-primary/10 text-primary'
                    }`}>
                      <plan.icon className="w-7 h-7" />
                    </div>
                    <h3 className="font-serif text-2xl font-medium text-foreground mb-2">{plan.name}</h3>
                    <p className="text-muted-foreground text-sm">{plan.description}</p>
                  </div>

                  <div className="text-center mb-8">
                    <div className="flex items-baseline justify-center gap-1">
                      <span className="font-serif text-5xl font-medium text-foreground">
                        ${isAnnual ? plan.annualPrice : plan.monthlyPrice}
                      </span>
                      <span className="text-muted-foreground">/month</span>
                    </div>
                    {isAnnual && (
                      <p className="text-sm text-muted-foreground mt-2">
                        Billed ${plan.annualPrice * 12} annually
                      </p>
                    )}
                  </div>

                  <Button 
                    className={`w-full h-12 mb-8 ${plan.popular ? 'btn-primary' : ''}`}
                    variant={plan.popular ? 'default' : 'outline'}
                  >
                    {plan.cta}
                  </Button>

                  <div className="space-y-4">
                    <p className="text-sm font-medium text-foreground">What's included:</p>
                    <ul className="space-y-3">
                      {plan.features.map((feature, i) => (
                        <li key={i} className="flex items-start gap-3">
                          <Check className="w-5 h-5 text-olive shrink-0 mt-0.5" />
                          <span className="text-sm text-muted-foreground">{feature}</span>
                        </li>
                      ))}
                    </ul>
                    {plan.notIncluded.length > 0 && (
                      <>
                        <p className="text-sm font-medium text-foreground pt-4">Not included:</p>
                        <ul className="space-y-3">
                          {plan.notIncluded.map((feature, i) => (
                            <li key={i} className="flex items-start gap-3 opacity-50">
                              <span className="w-5 h-5 shrink-0 mt-0.5 text-center">—</span>
                              <span className="text-sm text-muted-foreground">{feature}</span>
                            </li>
                          ))}
                        </ul>
                      </>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Payment Methods */}
        <section className="py-12">
          <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p className="text-sm text-muted-foreground mb-4">Secure payments powered by</p>
            <div className="flex items-center justify-center gap-8 flex-wrap">
              {paymentMethods.map((method, index) => (
                <div key={index} className="flex items-center gap-2 text-muted-foreground">
                  <method.icon className="w-6 h-6" />
                  <span className="text-sm">{method.name}</span>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* FAQs */}
        <section className="py-20 bg-muted/30">
          <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 className="heading-section text-foreground text-center mb-12">
              Frequently Asked Questions
            </h2>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
              {faqs.map((faq, index) => (
                <div key={index} className="bg-card rounded-2xl p-6 border border-border/50">
                  <h3 className="font-serif text-lg font-medium text-foreground mb-2">{faq.question}</h3>
                  <p className="text-muted-foreground text-sm">{faq.answer}</p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* CTA */}
        <section className="py-20">
          <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 className="heading-section text-foreground mb-6">
              Still Have Questions?
            </h2>
            <p className="text-xl text-muted-foreground mb-8">
              Our team is here to help you find the perfect plan for your wellness journey.
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Button size="lg" className="btn-primary">
                Contact Sales
              </Button>
              <Button size="lg" variant="outline">
                Schedule a Demo
              </Button>
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};

export default Pricing;
