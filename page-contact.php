<?php
/**
 * Template Name: Contact Us Page
 * 
 * Contact Us page template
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
                Contact Us
            </h1>
            
            <div class="prose max-w-none" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                <p class="text-lg mb-8 text-center leading-relaxed">
                    We'd love to hear from you! Whether you have a question, feedback, or need support, our team is here to help.
                </p>
                
                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <!-- Contact Information -->
                    <div>
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-bottom: 1.5rem; color: rgb(74, 56, 54);">
                            Get in Touch
                        </h2>
                        
                        <div class="space-y-6">
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="font-family: 'Inter', sans-serif;">General Inquiries</h3>
                                <p class="leading-relaxed">
                                    <strong>Email:</strong> <a href="mailto:info@floara.com" class="text-primary underline">info@floara.com</a><br>
                                    <strong>Phone:</strong> +1 (555) 123-4567<br>
                                    <strong>Hours:</strong> Monday - Friday, 9 AM - 6 PM EST
                                </p>
                            </div>
                            
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="font-family: 'Inter', sans-serif;">Customer Support</h3>
                                <p class="leading-relaxed">
                                    <strong>Email:</strong> <a href="mailto:support@floara.com" class="text-primary underline">support@floara.com</a><br>
                                    <strong>Response Time:</strong> Within 24 hours
                                </p>
                            </div>
                            
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="font-family: 'Inter', sans-serif;">Press & Media</h3>
                                <p class="leading-relaxed">
                                    <strong>Email:</strong> <a href="mailto:press@floara.com" class="text-primary underline">press@floara.com</a>
                                </p>
                            </div>
                            
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="font-family: 'Inter', sans-serif;">Become an Instructor</h3>
                                <p class="leading-relaxed">
                                    <strong>Email:</strong> <a href="mailto:instructors@floara.com" class="text-primary underline">instructors@floara.com</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Form -->
                    <div>
                        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-bottom: 1.5rem; color: rgb(74, 56, 54);">
                            Send Us a Message
                        </h2>
                        
                        <form class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif;">Name *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                    style="font-family: 'Inter', sans-serif;"
                                >
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif;">Email *</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                    style="font-family: 'Inter', sans-serif;"
                                >
                            </div>
                            
                            <div>
                                <label for="subject" class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif;">Subject *</label>
                                <select 
                                    id="subject" 
                                    name="subject" 
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                    style="font-family: 'Inter', sans-serif;"
                                >
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="billing">Billing Question</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="message" class="block text-sm font-medium mb-2" style="font-family: 'Inter', sans-serif;">Message *</label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="6" 
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                                    style="font-family: 'Inter', sans-serif;"
                                ></textarea>
                            </div>
                            
                            <button 
                                type="submit"
                                class="w-full px-8 py-3 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90"
                                style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif;"
                            >
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Additional Information -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <h2 style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 32px; margin-bottom: 1.5rem; color: rgb(74, 56, 54);">
                        Frequently Asked Questions
                    </h2>
                    <p class="mb-4 leading-relaxed">
                        Before contacting us, you might find the answer to your question in our <a href="<?php echo esc_url(get_permalink(get_page_by_path('faqs'))); ?>" class="text-primary underline">FAQs</a> section.
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>

