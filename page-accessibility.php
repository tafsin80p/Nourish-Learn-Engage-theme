<?php
/**
 * Template Name: Accessibility Statement Page
 * 
 * Accessibility Statement page template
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
                Accessibility Statement
            </h1>
            
            <div class="prose max-w-none" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                <p class="text-lg mb-6">
                    <strong>Last Updated:</strong> <?php echo esc_html(date('F j, Y')); ?>
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Our Commitment
                </h2>
                <p class="mb-6 leading-relaxed">
                    FLOARA is committed to ensuring digital accessibility for people with disabilities. We are continually improving the user experience for everyone and applying the relevant accessibility standards to achieve these goals.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Standards
                </h2>
                <p class="mb-6 leading-relaxed">
                    We aim to conform to the Web Content Accessibility Guidelines (WCAG) 2.1 Level AA standards. These guidelines explain how to make web content more accessible for people with disabilities and user-friendly for everyone.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Accessibility Features
                </h2>
                <p class="mb-4 leading-relaxed">
                    Our website includes the following accessibility features:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li>Alternative text for images and visual content</li>
                    <li>Keyboard navigation support</li>
                    <li>Clear heading structure and page organization</li>
                    <li>Sufficient color contrast for text readability</li>
                    <li>Resizable text and responsive design</li>
                    <li>Descriptive link text and form labels</li>
                </ul>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Ongoing Efforts
                </h2>
                <p class="mb-6 leading-relaxed">
                    We are actively working to increase the accessibility and usability of our website. Our team regularly reviews and updates our content to ensure it meets accessibility standards. We welcome feedback on how we can improve accessibility.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Known Issues
                </h2>
                <p class="mb-6 leading-relaxed">
                    We are aware that some parts of our website may not be fully accessible. We are working to address these issues and improve the overall accessibility of our platform. If you encounter any accessibility barriers, please contact us.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Feedback
                </h2>
                <p class="mb-6 leading-relaxed">
                    We welcome your feedback on the accessibility of our website. If you encounter any accessibility barriers or have suggestions for improvement, please contact us:
                </p>
                <p class="mb-6">
                    <strong>Email:</strong> accessibility@floara.com<br>
                    <strong>Phone:</strong> [Your Phone Number]<br>
                    <strong>Address:</strong> FLOARA Wellness, Accessibility Department
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Third-Party Content
                </h2>
                <p class="mb-6 leading-relaxed">
                    Some content on our website may be provided by third parties. While we strive to ensure all content is accessible, we cannot guarantee the accessibility of third-party content. We encourage third-party providers to maintain accessible content.
                </p>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>

