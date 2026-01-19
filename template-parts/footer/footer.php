<?php
/**
 * Footer Template
 *
 * @package NourishLearnEngage
 */

$footer_links = array(
    'Shop' => array('Yoga', 'Fitness', 'Wellness', 'Instructors'),
    'About' => array('Our Story', 'Careers', 'ALO Cares'),
    'Support' => array('FAQs', 'Contact Us', 'Accessibility'),
    'Legal' => array('Privacy Policy', 'Terms of Use'),
);

$social_links = array(
    array('name' => 'Instagram', 'url' => '#', 'icon' => 'instagram'),
    array('name' => 'Twitter', 'url' => '#', 'icon' => 'twitter'),
    array('name' => 'YouTube', 'url' => '#', 'icon' => 'youtube'),
    array('name' => 'Facebook', 'url' => '#', 'icon' => 'facebook'),
);
?>

<footer class="bg-foreground text-background">
    <div class="container-wellness py-16">
        <!-- Main Footer -->
        <div class="grid grid-cols-2 md:grid-cols-6 gap-8 pb-12 border-b border-background/10">
            <!-- Brand -->
            <div class="col-span-2">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block mb-4">
                    <?php 
                    $logo_url = get_template_directory_uri() . '/assets/images/floara-logo.png';
                    $logo_path = get_template_directory() . '/assets/images/floara-logo.png';
                    ?>
                    <?php if (file_exists($logo_path)) : ?>
                        <img 
                            src="<?php echo esc_url($logo_url); ?>" 
                            alt="FLOARA" 
                            class="h-10 w-auto"
                            style="max-width: 150px; height: auto; display: block;"
                        />
                    <?php else : ?>
                        <span class="text-background text-xl font-bold" style="font-family: 'Inter', sans-serif;">FLOARA</span>
                    <?php endif; ?>
                </a>
                <p class="text-sm text-background/60 mb-4 max-w-xs" style="font-family: 'Inter', sans-serif;">
                    <a href="https://wellness.floara.com" class="underline hover:text-background">wellness.floara.com</a>
                </p>
                <!-- App Store Button -->
                <button class="flex items-center gap-2 bg-background/10 hover:bg-background/20 transition-colors rounded-lg px-4 py-2 text-sm" style="font-family: 'Inter', sans-serif;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.05 20.28c-.98.95-2.05.88-3.08.4-1.09-.5-2.08-.48-3.24 0-1.44.66-2.78.48-3.24-.4C7.36 19.25 6.79 5 17.05 5c1.15 0 2.18.16 3.08 1.1.9.94.78 2.12-.12 3.18-.9 1.06-2.12 1.48-2.12 2.41 0 .93 1.22 1.35 2.12 2.41.9 1.06 1.02 2.24.12 3.18z"/>
                    </svg>
                    <span>App Store</span>
                </button>
            </div>

            <!-- Links -->
            <?php foreach ($footer_links as $title => $links) : ?>
                <div>
                    <h3 class="font-medium text-background mb-4 text-sm uppercase tracking-wide" style="font-family: 'Inter', sans-serif;"><?php echo esc_html($title); ?></h3>
                    <ul class="space-y-3">
                        <?php foreach ($links as $link) : ?>
                            <li>
                                <?php
                                // Get page URL for Legal, Support, and About section links
                                $link_url = '#';
                                if ($title === 'Legal') {
                                    if ($link === 'Privacy Policy') {
                                        $privacy_page = get_page_by_path('privacy');
                                        $link_url = $privacy_page ? esc_url(get_permalink($privacy_page->ID)) : '#';
                                    } elseif ($link === 'Terms of Use') {
                                        $terms_page = get_page_by_path('terms-of-use');
                                        if (!$terms_page) {
                                            $terms_page = get_page_by_path('terms');
                                        }
                                        $link_url = $terms_page ? esc_url(get_permalink($terms_page->ID)) : '#';
                                    }
                                } elseif ($title === 'About') {
                                    $about_page = get_page_by_path('about');
                                    if ($about_page) {
                                        if ($link === 'Our Story') {
                                            $link_url = esc_url(get_permalink($about_page->ID)) . '#our-story';
                                        } elseif ($link === 'Careers') {
                                            $link_url = esc_url(get_permalink($about_page->ID)) . '#careers';
                                        } elseif ($link === 'ALO Cares') {
                                            $link_url = esc_url(get_permalink($about_page->ID)) . '#alo-cares';
                                        }
                                    }
                                } elseif ($title === 'Support') {
                                    if ($link === 'FAQs') {
                                        $faqs_page = get_page_by_path('faqs');
                                        $link_url = $faqs_page ? esc_url(get_permalink($faqs_page->ID)) : '#';
                                    } elseif ($link === 'Contact Us') {
                                        $contact_page = get_page_by_path('contact-us');
                                        if (!$contact_page) {
                                            $contact_page = get_page_by_path('contact');
                                        }
                                        $link_url = $contact_page ? esc_url(get_permalink($contact_page->ID)) : '#';
                                    } elseif ($link === 'Accessibility') {
                                        $accessibility_page = get_page_by_path('accessibility-statement');
                                        if (!$accessibility_page) {
                                            $accessibility_page = get_page_by_path('accessibility');
                                        }
                                        $link_url = $accessibility_page ? esc_url(get_permalink($accessibility_page->ID)) : '#';
                                    }
                                }
                                ?>
                                <a href="<?php echo $link_url; ?>" class="text-sm text-background/60 hover:text-background transition-colors" style="font-family: 'Inter', sans-serif;">
                                    <?php echo esc_html($link); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Bottom Footer -->
        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-background/60" style="font-family: 'Inter', sans-serif;">
                © <?php echo esc_html(date('Y')); ?> FLOARA, Wellness On The Go.
            </p>
            <div class="flex items-center gap-6 text-sm text-background/60">
                <?php 
                $privacy_page = get_page_by_path('privacy');
                $cookies_page = get_page_by_path('cookies');
                $accessibility_page = get_page_by_path('accessibility-statement');
                ?>
                <a href="<?php echo $privacy_page ? esc_url(get_permalink($privacy_page->ID)) : '#'; ?>" class="hover:text-background transition-colors" style="font-family: 'Inter', sans-serif;">Privacy</a>
                <a href="<?php echo $cookies_page ? esc_url(get_permalink($cookies_page->ID)) : '#'; ?>" class="hover:text-background transition-colors" style="font-family: 'Inter', sans-serif;">Cookies</a>
                <a href="<?php echo $accessibility_page ? esc_url(get_permalink($accessibility_page->ID)) : '#'; ?>" class="hover:text-background transition-colors" style="font-family: 'Inter', sans-serif;">Accessibility Statement</a>
            </div>
        </div>
        
        <!-- Social Media Icons -->
        <div class="pt-6 flex justify-end gap-4">
            <a href="#" class="text-background/60 hover:text-background transition-colors" aria-label="Instagram">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
            </a>
            <a href="#" class="text-background/60 hover:text-background transition-colors" aria-label="Twitter">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                </svg>
            </a>
            <a href="#" class="text-background/60 hover:text-background transition-colors" aria-label="YouTube">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
            </a>
            <a href="#" class="text-background/60 hover:text-background transition-colors" aria-label="Facebook">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
            </a>
        </div>
    </div>
</footer>

