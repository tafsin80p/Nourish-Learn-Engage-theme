<?php
/**
 * FAQ Section Template
 *
 * @package NourishLearnEngage
 */
?>

<section class="section-padding bg-background">
    <div class="container-wellness">
        <div class="text-center mb-16">
            <h2 class="heading-section text-foreground mb-4" style="font-family: 'Playfair Display', serif;">Frequently Asked Questions</h2>
        </div>
        <div class="max-w-3xl mx-auto space-y-4">
            <?php
            $faqs = array(
                array(
                    'question' => 'How do I join FLOARA?',
                    'answer' => 'Simply create a free account on our website or download our mobile app. No credit card required to get started.',
                ),
                array(
                    'question' => 'How much does it cost to join FLOARA?',
                    'answer' => 'FLOARA is completely free! Access hundreds of classes and programs without any subscription fees.',
                ),
                array(
                    'question' => 'What type of content is included in FLOARA?',
                    'answer' => 'Our library includes yoga, fitness, meditation, barre, pilates, strength training, mindfulness, nutrition guides, and much more.',
                ),
                array(
                    'question' => 'What types of instructors does FLOARA work with?',
                    'answer' => 'We partner with world-renowned instructors who are experts in their fields, including certified yoga teachers, personal trainers, and wellness coaches.',
                ),
                array(
                    'question' => 'On what devices can I play classes?',
                    'answer' => 'Stream classes on your desktop, laptop, tablet, or mobile device. We also support casting to smart TVs.',
                ),
            );
            foreach ($faqs as $faq) :
            ?>
                <details class="bg-card rounded-lg p-6 border border-border/50">
                    <summary class="font-semibold text-foreground cursor-pointer list-none" style="font-family: 'Inter', sans-serif;">
                        <div class="flex items-center justify-between">
                            <span><?php echo esc_html($faq['question']); ?></span>
                            <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </summary>
                    <p class="mt-4 text-sm text-muted-foreground" style="font-family: 'Inter', sans-serif;"><?php echo esc_html($faq['answer']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-8">
            <p class="text-xs text-muted-foreground" style="font-family: 'Inter', sans-serif;">
                Need more help? <a href="#" class="underline">Contact Support</a>
            </p>
        </div>
        </div>
    </div>
</section>

