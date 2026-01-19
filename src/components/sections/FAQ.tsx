import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from '@/components/ui/accordion';
import { motion, useInView } from 'framer-motion';
import { useRef } from 'react';

const faqs = [
  {
    question: 'How do I join FLOARA?',
    answer: 'Simply create a free account on our website or download our mobile app. No credit card required to get started.',
  },
  {
    question: 'How much does it cost to join FLOARA?',
    answer: 'FLOARA is completely free! Access hundreds of classes and programs without any subscription fees.',
  },
  {
    question: 'What type of content is included in FLOARA?',
    answer: 'Our library includes yoga, fitness, meditation, barre, pilates, strength training, mindfulness, nutrition guides, and much more.',
  },
  {
    question: 'What types of instructors does FLOARA work with?',
    answer: 'We partner with world-renowned instructors who are experts in their fields, including certified yoga teachers, personal trainers, and wellness coaches.',
  },
  {
    question: 'On what devices can I play classes?',
    answer: 'Stream classes on your desktop, laptop, tablet, or mobile device. We also support casting to smart TVs.',
  },
];

const FAQ = () => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: '-100px' });

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1,
        delayChildren: 0.2,
      },
    },
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.5, ease: 'easeOut' as const },
    },
  };

  return (
    <section ref={ref} className="section-padding bg-background">
      <div className="container-wellness max-w-3xl">
        <motion.h2
          initial={{ opacity: 0, y: 30 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, ease: [0.25, 0.1, 0.25, 1] }}
          className="heading-section text-foreground text-center mb-12"
        >
          Frequently Asked Questions
        </motion.h2>

        <motion.div
          variants={containerVariants}
          initial="hidden"
          animate={isInView ? 'visible' : 'hidden'}
        >
          <Accordion type="single" collapsible className="space-y-2">
            {faqs.map((faq, index) => (
              <motion.div key={index} variants={itemVariants}>
                <AccordionItem
                  value={`item-${index}`}
                  className="border border-border rounded-lg px-6 bg-card"
                >
                  <AccordionTrigger className="text-left font-medium hover:no-underline py-5">
                    {faq.question}
                  </AccordionTrigger>
                  <AccordionContent className="text-muted-foreground pb-5">
                    {faq.answer}
                  </AccordionContent>
                </AccordionItem>
              </motion.div>
            ))}
          </Accordion>
        </motion.div>

        <motion.p
          initial={{ opacity: 0, y: 20 }}
          animate={isInView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6, delay: 0.6, ease: [0.25, 0.1, 0.25, 1] }}
          className="text-center mt-8 text-sm text-muted-foreground"
        >
          Having trouble joining?{' '}
          <a href="#" className="underline hover:text-foreground transition-colors">
            Check out some common troubleshooting steps.
          </a>
        </motion.p>
      </div>
    </section>
  );
};

export default FAQ;
