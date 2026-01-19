<?php
/**
 * Template Name: Privacy Policy Page
 * 
 * Privacy Policy page template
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
                Privacy Policy
            </h1>
            
            <div class="prose max-w-none" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                <p class="text-lg mb-6">
                    <strong>Last Updated:</strong> <?php echo esc_html(date('F j, Y')); ?>
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Introduction
                </h2>
                <p class="mb-6 leading-relaxed">
                    At FLOARA, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and use our services.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Information We Collect
                </h2>
                <p class="mb-4 leading-relaxed">
                    We collect information that you provide directly to us, including:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li>Name and contact information</li>
                    <li>Account credentials</li>
                    <li>Payment information</li>
                    <li>Profile information and preferences</li>
                    <li>Communications with us</li>
                </ul>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    How We Use Your Information
                </h2>
                <p class="mb-4 leading-relaxed">
                    We use the information we collect to:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li>Provide, maintain, and improve our services</li>
                    <li>Process transactions and send related information</li>
                    <li>Send you technical notices and support messages</li>
                    <li>Respond to your comments and questions</li>
                    <li>Communicate with you about products, services, and events</li>
                </ul>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Information Sharing
                </h2>
                <p class="mb-6 leading-relaxed">
                    We do not sell, trade, or rent your personal information to third parties. We may share your information only in the following circumstances:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li>With your consent</li>
                    <li>To comply with legal obligations</li>
                    <li>To protect our rights and safety</li>
                    <li>With service providers who assist us in operating our platform</li>
                </ul>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Data Security
                </h2>
                <p class="mb-6 leading-relaxed">
                    We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.
                </p>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Your Rights
                </h2>
                <p class="mb-4 leading-relaxed">
                    You have the right to:
                </p>
                <ul class="list-disc pl-6 mb-6 space-y-2">
                    <li>Access your personal information</li>
                    <li>Correct inaccurate information</li>
                    <li>Request deletion of your information</li>
                    <li>Object to processing of your information</li>
                    <li>Request data portability</li>
                </ul>
                
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-top: 2rem; margin-bottom: 1rem; color: rgb(74, 56, 54);">
                    Contact Us
                </h2>
                <p class="mb-6 leading-relaxed">
                    If you have any questions about this Privacy Policy, please contact us at:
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

