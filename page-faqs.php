<?php
/**
 * Template Name: FAQs Page
 * 
 * Frequently Asked Questions page template
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px; background-color: #F6F6F1;">
    <section class="py-16 md:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="mb-8 text-center" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 48px; line-height: 56px; color: rgb(74, 56, 54);">
                Frequently Asked Questions
            </h1>
            
            <div class="prose max-w-none" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            What is FLOARA?
                        </h2>
                        <p class="leading-relaxed">
                            FLOARA is a comprehensive wellness platform offering yoga, fitness, mindfulness, and wellness classes taught by world-class instructors. We provide on-demand and live classes to help you achieve your wellness goals.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            How do I get started?
                        </h2>
                        <p class="leading-relaxed">
                            Getting started is easy! Simply create a free account, browse our library of classes, and start your wellness journey. You can access free content immediately, and premium memberships unlock our full library of classes.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            What types of classes are available?
                        </h2>
                        <p class="leading-relaxed">
                            We offer a wide variety of classes including yoga (Vinyasa, Power, Hatha, Yin), fitness (HIIT, Strength Training, Cardio), mindfulness (Meditation, Breathing), Pilates, Nutrition, Sleep, and Recovery classes.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            Do I need any equipment?
                        </h2>
                        <p class="leading-relaxed">
                            Most of our classes can be done with minimal or no equipment. Some fitness classes may recommend weights or resistance bands, but we always provide modifications. A yoga mat is recommended for yoga and Pilates classes.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            Can I cancel my subscription?
                        </h2>
                        <p class="leading-relaxed">
                            Yes, you can cancel your subscription at any time. Your access will continue until the end of your current billing period. You can manage your subscription in your account settings.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            Are classes suitable for beginners?
                        </h2>
                        <p class="leading-relaxed">
                            Absolutely! We offer classes for all levels, from complete beginners to advanced practitioners. You can filter classes by difficulty level to find the perfect class for your experience level.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            Can I download classes to watch offline?
                        </h2>
                        <p class="leading-relaxed">
                            Yes, premium members can download classes to watch offline on our mobile app. This is perfect for when you're traveling or don't have internet access.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            How do I track my progress?
                        </h2>
                        <p class="leading-relaxed">
                            Your account dashboard tracks your completed classes, favorite instructors, saved classes, and your wellness journey. You can set goals and monitor your progress over time.
                        </p>
                    </div>
                    
                    <div class="border-b border-gray-200 pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            What devices can I use?
                        </h2>
                        <p class="leading-relaxed">
                            FLOARA is available on web browsers, iOS, and Android devices. You can access your account and classes from any device, and your progress syncs across all platforms.
                        </p>
                    </div>
                    
                    <div class="pb-6">
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 24px; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                            How do I contact support?
                        </h2>
                        <p class="leading-relaxed">
                            You can reach our support team through our <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact-us'))); ?>" class="text-primary underline">Contact Us</a> page, or email us directly at support@floara.com. We typically respond within 24 hours.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>

