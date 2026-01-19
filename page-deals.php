<?php
/**
 * Template Name: Deals & Pricing
 * 
 * This template displays deals and pricing information
 *
 * @package NourishLearnEngage
 */

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px; background-color: #F6F6F1;">
    <!-- Hero Section -->
    <section class="py-16 md:py-20 text-center" style="background-color: #F6F6F1;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-6" style="background-color: #909A7820; color: #909A78; font-family: 'Inter', sans-serif;">
                Pricing
            </span>
            <h1 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 500; font-style: normal; font-size: 60px; line-height: 60px; color: rgb(74, 56, 54);">
                Invest in Your
                <span style="color: #909A78; font-style: italic;">Wellness</span>
            </h1>
            <p class="text-lg md:text-xl mb-10 max-w-2xl mx-auto" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.8;">
                Choose the plan that fits your journey. Start with a free trial and upgrade anytime.
            </p>

            <!-- Billing Toggle -->
            <div class="flex items-center justify-center gap-4 mb-8 flex-wrap">
                <span class="text-sm font-medium transition-all" id="monthly-label" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.7; line-height: 1.5;">Monthly</span>
                <button
                    id="pricing-toggle"
                    class="relative w-16 h-8 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 cursor-pointer flex-shrink-0"
                    style="background-color: #909A78; align-self: center;"
                    role="switch"
                    aria-checked="true"
                    aria-labelledby="monthly-label annual-label"
                >
                    <span
                        class="absolute left-1 w-6 h-6 bg-white rounded-full shadow-lg transform transition-transform duration-300 flex items-center justify-center"
                        style="top: 3px; transform: translateX(32px);"
                        id="toggle-thumb"
                    ></span>
                </button>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium transition-all" id="annual-label" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); line-height: 1.5;">Annual</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold text-white transition-all" id="save-badge" style="background-color: #909A78; font-family: 'Inter', sans-serif; display: inline-block; line-height: 1.5;">
                        Save 25%
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Cards -->
    <section class="py-8 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
                <?php
                // Pricing plans data
                $plans = [
                    [
                        'name' => 'Starter',
                        'icon_svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>',
                        'description' => 'Perfect for getting started with wellness',
                        'monthly_price' => 19,
                        'annual_price' => 15,
                        'annual_billed' => 180,
                        'features' => [
                            'Access to 50+ courses',
                            'Basic community access',
                            'Mobile app access',
                            'Email support',
                            'Course certificates',
                        ],
                        'not_included' => [
                            'Live sessions',
                            'Personalized plans',
                            'Priority support',
                        ],
                        'cta' => 'Start Free Trial',
                        'popular' => false,
                    ],
                    [
                        'name' => 'Professional',
                        'icon_svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>',
                        'description' => 'For dedicated wellness enthusiasts',
                        'monthly_price' => 39,
                        'annual_price' => 29,
                        'annual_billed' => 348,
                        'features' => [
                            'Access to all 500+ courses',
                            'Full community access',
                            'Live group sessions (8/month)',
                            'Downloadable resources',
                            'Priority email support',
                            'Progress tracking',
                            'Personalized recommendations',
                            'Course certificates',
                        ],
                        'not_included' => [
                            '1-on-1 coaching',
                        ],
                        'cta' => 'Start Free Trial',
                        'popular' => true,
                    ],
                    [
                        'name' => 'Enterprise',
                        'icon_svg' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>',
                        'description' => 'For teams and organizations',
                        'monthly_price' => 99,
                        'annual_price' => 79,
                        'annual_billed' => 948,
                        'features' => [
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
                        'not_included' => [],
                        'cta' => 'Contact Sales',
                        'popular' => false,
                    ],
                ];

                foreach ($plans as $index => $plan) :
                ?>
                    <div 
                        class="relative bg-white rounded-3xl border-2 p-8 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 <?php echo $plan['popular'] ? 'border-primary shadow-lg scale-105 z-10' : 'border-gray-200 shadow-sm hover:border-gray-300'; ?>"
                        style="<?php echo $plan['popular'] ? 'border-color: #909A78;' : ''; ?>"
                    >
                        <?php if ($plan['popular']) : ?>
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-20">
                                <span class="px-4 py-1.5 rounded-full text-xs font-semibold text-white shadow-md" style="background-color: #909A78; font-family: 'Inter', sans-serif;">
                                    Most Popular
                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="text-center mb-8">
                            <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center transition-all duration-300 <?php echo $plan['popular'] ? 'bg-primary text-white' : 'bg-primary/10 text-primary'; ?>" style="<?php echo $plan['popular'] ? 'background-color: #909A78;' : 'background-color: #909A7820; color: #909A78;'; ?>">
                                <?php echo $plan['icon_svg']; ?>
                            </div>
                            <h3 class="text-2xl font-medium mb-2" style="font-family: 'Playfair Display', serif; color: rgb(42, 37, 34);"><?php echo esc_html($plan['name']); ?></h3>
                            <p class="text-sm leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.7;"><?php echo esc_html($plan['description']); ?></p>
                        </div>

                        <div class="text-center mb-8 pb-8 border-b border-gray-100">
                            <div class="flex items-baseline justify-center gap-1">
                                <span class="text-5xl font-medium pricing-monthly" style="font-family: 'Playfair Display', serif; color: rgb(42, 37, 34);">
                                    $<?php echo esc_html($plan['monthly_price']); ?>
                                </span>
                                <span class="text-5xl font-medium pricing-annual hidden" style="font-family: 'Playfair Display', serif; color: rgb(42, 37, 34);">
                                    $<?php echo esc_html($plan['annual_price']); ?>
                                </span>
                                <span class="text-lg text-gray-600" style="font-family: 'Inter', sans-serif;">/month</span>
                            </div>
                            <p class="text-sm mt-2 pricing-annual-text hidden" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.7;">
                                Billed $<?php echo esc_html($plan['annual_billed']); ?> annually
                            </p>
                        </div>

                        <a 
                            href="<?php echo $plan['cta'] === 'Contact Sales' ? '#' : esc_url(wp_registration_url()); ?>" 
                            class="block w-full text-center px-6 py-4 rounded-xl mb-8 transition-all duration-300 font-semibold text-sm uppercase tracking-wide <?php echo $plan['popular'] ? 'hover:opacity-90 hover:shadow-lg' : 'hover:bg-gray-50 hover:border-gray-300'; ?>"
                            style="font-family: 'Inter', sans-serif; <?php echo $plan['popular'] ? 'background-color: #909A78; color: white;' : 'background-color: #F6F6F1; color: rgb(42, 37, 34); border: 2px solid #E5E5E5;'; ?>"
                        >
                            <?php echo esc_html($plan['cta']); ?>
                        </a>

                        <div class="space-y-5">
                            <p class="text-sm font-semibold uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); letter-spacing: 0.05em;">What's included:</p>
                            <ul class="space-y-3.5">
                                <?php foreach ($plan['features'] as $feature) : ?>
                                    <li class="flex items-start gap-3">
                                        <svg class="w-5 h-5 shrink-0 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #909A78;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-sm leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.75;"><?php echo esc_html($feature); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if (!empty($plan['not_included'])) : ?>
                                <div class="pt-5 border-t border-gray-100">
                                    <p class="text-sm font-semibold uppercase tracking-wide mb-3" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.6; letter-spacing: 0.05em;">Not included:</p>
                                    <ul class="space-y-3.5">
                                        <?php foreach ($plan['not_included'] as $feature) : ?>
                                            <li class="flex items-start gap-3">
                                                <span class="w-5 h-5 shrink-0 mt-0.5 text-center text-gray-400 flex-shrink-0" style="font-family: 'Inter', sans-serif; font-size: 18px;">—</span>
                                                <span class="text-sm leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.5;"><?php echo esc_html($feature); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Payment Methods -->
    <section class="py-12 md:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm mb-6 uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.6; letter-spacing: 0.1em;">Secure payments powered by</p>
            <div class="flex items-center justify-center gap-8 md:gap-10 flex-wrap">
                <!-- Visa -->
                <div class="transition-opacity hover:opacity-100" style="opacity: 0.8;">
                    <svg class="h-8 w-auto" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100" height="40" rx="3" fill="#1434CB"/>
                        <text x="50" y="26" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="white" text-anchor="middle" letter-spacing="4px">VISA</text>
                    </svg>
                </div>
                <!-- Mastercard -->
                <div class="transition-opacity hover:opacity-100" style="opacity: 0.8;">
                    <svg class="h-8 w-auto" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100" height="60" rx="3" fill="white" stroke="#E0E0E0" stroke-width="1"/>
                        <circle cx="38" cy="30" r="18" fill="#EB001B"/>
                        <circle cx="62" cy="30" r="18" fill="#F79E1B"/>
                    </svg>
                </div>
                <!-- PayPal -->
                <div class="transition-opacity hover:opacity-100" style="opacity: 0.8;">
                    <svg class="h-8 w-auto" viewBox="0 0 120 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="120" height="40" rx="3" fill="#003087"/>
                        <text x="30" y="26" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#009CDE" text-anchor="middle">Pay</text>
                        <text x="75" y="26" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="white" text-anchor="middle">Pal</text>
                    </svg>
                </div>
                <!-- Apple Pay -->
                <div class="transition-opacity hover:opacity-100" style="opacity: 0.8;">
                    <svg class="h-8 w-auto" viewBox="0 0 120 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="120" height="40" rx="3" fill="#000"/>
                        <path d="M20 12c-.7 0-1.6.5-2.1 1.1-.6.7-.9 1.6-.7 2.5.7.1 1.4-.2 1.9-.8.5-.7.7-1.5 1-2.2-.2 0-.5-.3-.6-.3-.4-.2-.7-.3-1.5-.3zm-1.8 9c-1 0-1.8.5-2.5.5-1.1 0-1.7-.5-2.6-.5-2.2 0-2.7 1.3-3.6 2.3-1.5 2.1-1.2 5.2.8 6.9.6.7 1.3 1.6 2.3 1.6.9 0 1.1-.5 2.1-.5 1 0 1.2.5 2.1.5 1 0 1.6-.9 2.2-1.6.7-.9 1-1.8 1-1.9 0 0-1.6-.6-1.6-2.5 0-1.4 1.2-2.3 1.3-2.4-.8-1.2-2-1.3-2.4-1.3z" fill="white"/>
                        <text x="70" y="26" font-family="Arial, sans-serif" font-size="18" font-weight="600" fill="white" text-anchor="middle" letter-spacing="1px">Pay</text>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="py-20 md:py-24 relative overflow-hidden" style="background-color: #e0d5d1;">
        <!-- Decorative elements -->
        <div class="absolute top-0 left-0 w-full h-full opacity-5">
            <div class="absolute top-20 left-10 w-64 h-64 rounded-full" style="background: linear-gradient(135deg, #909A78, #A17F7A); transform: translate(-50%, -50%);"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 rounded-full" style="background: linear-gradient(135deg, #A17F7A, #CEACA1); transform: translate(50%, 50%);"></div>
        </div>
        
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-6" style="background-color: #FFFFFF40; color: rgb(74, 56, 54); font-family: 'Inter', sans-serif; backdrop-filter: blur(10px);">
                    Support
                </span>
                <h2 class="mb-4" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 38px; line-height: 42px; color: rgb(74, 56, 54);">
                    Frequently Asked Questions
                </h2>
                <p class="text-lg max-w-2xl mx-auto" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                    Everything you need to know about our wellness plans and services
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <?php
                $faqs = [
                    [
                        'question' => 'Can I switch plans at any time?',
                        'answer' => 'Yes! You can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.',
                    ],
                    [
                        'question' => 'Is there a free trial?',
                        'answer' => 'Absolutely! All plans come with a 7-day free trial. No credit card required to start.',
                    ],
                    [
                        'question' => 'What payment methods do you accept?',
                        'answer' => 'We accept all major credit cards, PayPal, Apple Pay, Google Pay, and bank transfers for annual plans.',
                    ],
                    [
                        'question' => 'Can I cancel anytime?',
                        'answer' => 'Yes, you can cancel your subscription at any time. You\'ll continue to have access until the end of your billing period.',
                    ],
                    [
                        'question' => 'Do you offer refunds?',
                        'answer' => 'We offer a 30-day money-back guarantee for all new subscriptions. If you\'re not satisfied, we\'ll refund your payment.',
                    ],
                    [
                        'question' => 'Is there a student discount?',
                        'answer' => 'Yes! Students get 50% off any plan. Just verify your student status during checkout.',
                    ],
                ];

                foreach ($faqs as $index => $faq) :
                ?>
                    <div class="group bg-white/95 backdrop-blur-sm rounded-3xl p-8 md:p-9 border border-white/50 shadow-lg transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:border-white/80" style="background: rgba(255, 255, 255, 0.95);">
                        <h3 class="text-xl font-medium mb-4 leading-tight" style="font-family: 'Playfair Display', Georgia, serif; color: rgb(74, 56, 54);"><?php echo esc_html($faq['question']); ?></h3>
                        <p class="text-base leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.75; line-height: 1.7;"><?php echo esc_html($faq['answer']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 md:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-style: normal; font-size: 38px; line-height: 42px; color: rgb(74, 56, 54);">
                Still Have Questions?
            </h2>
            <p class="text-lg md:text-xl mb-10 max-w-2xl mx-auto" style="font-family: 'Inter', sans-serif; color: rgb(42, 37, 34); opacity: 0.8;">
                Our team is here to help you find the perfect plan for your wellness journey.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a 
                    href="#" 
                    class="px-8 py-4 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; display: inline-block; text-decoration: none;"
                >
                    Contact Sales
                </a>
                <a 
                    href="#" 
                    class="px-8 py-4 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 border-2 hover:bg-gray-50 hover:border-gray-400"
                    style="background-color: white; color: rgb(42, 37, 34); border-color: #E5E5E5; font-family: 'Inter', sans-serif; display: inline-block; text-decoration: none;"
                >
                    Schedule a Demo
                </a>
            </div>
        </div>
    </section>
</div>

<style>
.button-57 {
    position: relative;
    overflow: hidden;
}

.button-57:after {
    content: "";
    position: absolute;
    bottom: -50%;
    left: 0;
    width: 100%;
    height: 100%;
    transform-origin: bottom center;
    transition: transform 600ms cubic-bezier(0.48, 0, 0.12, 1);
    transform: skewY(9.3deg) scaleY(0);
    z-index: 50;
}

.button-57-primary:after {
    background-color: #909A78;
}

.button-57-secondary:after {
    background-color: rgb(42, 37, 34);
}

.button-57:hover:after {
    transform-origin: bottom center;
    transform: skewY(9.3deg) scaleY(2);
}

.button-57:hover span:last-child {
    transform: translateX(-50%) translateY(-100%);
    opacity: 1;
    transition: all 900ms cubic-bezier(0.48, 0, 0.12, 1);
}

.button-57:hover span:first-child,
.button-57:hover .text {
    color: white !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('pricing-toggle');
    const thumb = document.getElementById('toggle-thumb');
    const monthlyLabel = document.getElementById('monthly-label');
    const annualLabel = document.getElementById('annual-label');
    const saveBadge = document.getElementById('save-badge');
    let isAnnual = true;

    // Pricing elements
    const monthlyPrices = document.querySelectorAll('.pricing-monthly');
    const annualPrices = document.querySelectorAll('.pricing-annual');
    const annualTexts = document.querySelectorAll('.pricing-annual-text');

    function updatePricing() {
        if (isAnnual) {
            // Show annual pricing
            monthlyPrices.forEach(el => el.classList.add('hidden'));
            annualPrices.forEach(el => el.classList.remove('hidden'));
            annualTexts.forEach(el => el.classList.remove('hidden'));
            thumb.style.transform = 'translateX(32px)';
            thumb.style.top = '3px';
            monthlyLabel.style.opacity = '0.7';
            monthlyLabel.style.fontWeight = '500';
            annualLabel.style.opacity = '1';
            annualLabel.style.fontWeight = '600';
            toggle.style.backgroundColor = '#909A78';
            saveBadge.style.display = 'inline-block';
        } else {
            // Show monthly pricing
            monthlyPrices.forEach(el => el.classList.remove('hidden'));
            annualPrices.forEach(el => el.classList.add('hidden'));
            annualTexts.forEach(el => el.classList.add('hidden'));
            thumb.style.transform = 'translateX(2px)';
            thumb.style.top = '3px';
            monthlyLabel.style.opacity = '1';
            monthlyLabel.style.fontWeight = '600';
            annualLabel.style.opacity = '0.7';
            annualLabel.style.fontWeight = '500';
            saveBadge.style.display = 'none';
            toggle.style.backgroundColor = '#D1D5DB';
        }
    }

    toggle.addEventListener('click', function() {
        isAnnual = !isAnnual;
        toggle.setAttribute('aria-checked', isAnnual);
        updatePricing();
    });
});
</script>

<?php
get_footer();
?>
