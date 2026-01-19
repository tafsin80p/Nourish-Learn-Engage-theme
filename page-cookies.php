<?php
/**
 * Template Name: Cookies Policy Page
 * 
 * Cookies Policy page template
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
                Cookies Policy
            </h1>
            
            <div class="prose max-w-none" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                <p class="text-lg mb-6">
                    <strong>Last Updated:</strong> <?php echo esc_html(date('F j, Y')); ?>
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    What Are Cookies?
                </h2>
                <p class="mb-6 leading-relaxed">
                    Cookies are small text files that are placed on your computer or mobile device when you visit a website. They are widely used to make websites work more efficiently and provide information to website owners.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    How We Use Cookies
                </h2>
                <p class="mb-4 leading-relaxed">
                    We use cookies for the following purposes:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li><strong>Essential Cookies:</strong> Required for the website to function properly</li>
                    <li><strong>Performance Cookies:</strong> Help us understand how visitors interact with our website</li>
                    <li><strong>Functionality Cookies:</strong> Remember your preferences and settings</li>
                    <li><strong>Targeting Cookies:</strong> Used to deliver relevant advertisements</li>
                </ul>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Types of Cookies We Use
                </h2>
                <div class="mb-6">
                    <h3 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif;">Session Cookies</h3>
                    <p class="mb-4 leading-relaxed">
                        These cookies are temporary and are deleted when you close your browser. They help maintain your session while you navigate our website.
                    </p>
                    
                    <h3 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif;">Persistent Cookies</h3>
                    <p class="mb-4 leading-relaxed">
                        These cookies remain on your device for a set period or until you delete them. They help us remember your preferences and improve your experience.
                    </p>
                </div>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Third-Party Cookies
                </h2>
                <p class="mb-6 leading-relaxed">
                    We may also use third-party cookies from trusted partners to help us analyze website usage, provide social media features, and deliver personalized content. These cookies are subject to the respective third parties' privacy policies.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Managing Cookies
                </h2>
                <p class="mb-4 leading-relaxed">
                    You can control and manage cookies in various ways:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li>Browser settings allow you to refuse or accept cookies</li>
                    <li>You can delete cookies that have already been set</li>
                    <li>Most browsers provide options to block third-party cookies</li>
                    <li>You can opt-out of certain tracking cookies through our cookie preferences</li>
                </ul>
                <p class="mb-6 leading-relaxed">
                    Please note that disabling cookies may affect the functionality of our website and your user experience.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Contact Us
                </h2>
                <p class="mb-6 leading-relaxed">
                    If you have any questions about our use of cookies, please contact us at:
                </p>
                <p class="mb-6">
                    <strong>Email:</strong> privacy@floara.com<br>
                    <strong>Address:</strong> FLOARA Wellness, Privacy Department
                </p>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>

