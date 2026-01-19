<?php
/**
 * Template Name: About Page
 * 
 * About page template with Our Story, Careers, and ALO Cares sections
 *
 * @package NourishLearnEngage
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px; background-color: #F6F6F1;">
    <!-- Hero Section -->
    <section class=" -mt-10 bg-background relative py-20 md:py-28 overflow-hidden">
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background: linear-gradient(135deg, #909A78 0%, transparent 100%);"></div>
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 56px; line-height: 64px; color: rgb(74, 56, 54);">
                    About FLOARA
                </h1>
                <p class="text-xl md:text-2xl leading-relaxed mb-8" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.85;">
                    Empowering wellness journeys through world-class instruction and accessible content.
                </p>
                <div class="flex flex-wrap justify-center gap-8 mt-12">
                    <div class="text-center">
                        <div class="text-4xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: #909A78;">2M+</div>
                        <div class="text-sm uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Members</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: #909A78;">500+</div>
                        <div class="text-sm uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Instructors</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold mb-2" style="font-family: 'Playfair Display', Georgia, serif; color: #909A78;">5K+</div>
                        <div class="text-sm uppercase tracking-wide" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Classes</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section id="our-story" class="py-20 md:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-sm font-medium uppercase tracking-wider mb-4 inline-block" style="font-family: 'Inter', sans-serif; color: #909A78;">Our Journey</span>
                <h2 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 48px; line-height: 56px; color: rgb(74, 56, 54);">
                    Our Story
                </h2>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img 
                            src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&h=600&fit=crop" 
                            alt="Wellness community" 
                            class="w-full h-full object-cover"
                            style="aspect-ratio: 4/3;"
                        >
                    </div>
                </div>
                <div>
                    <p class="text-xl mb-6 leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        FLOARA was born from a simple belief: <strong>everyone deserves access to world-class wellness instruction</strong>, regardless of where they are or what their schedule looks like.
                    </p>
                    <p class="mb-6 leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Founded in 2020, we set out to create a platform that brings together the best instructors from around the world, making their expertise accessible to anyone with an internet connection.
                    </p>
                    <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        What started as a small collection of yoga classes has grown into a comprehensive wellness platform offering thousands of classes across multiple disciplines.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-8 md:p-12 shadow-lg mb-16">
                <h3 class="text-center mb-12" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 36px; color: rgb(74, 56, 54);">
                    Our Mission
                </h3>
                <p class="text-xl text-center max-w-3xl mx-auto leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                    To empower individuals on their wellness journey, providing the tools, guidance, and community support needed to achieve personal health and wellness goals. We believe that wellness is not a destination, but a continuous journey of growth, discovery, and self-care.
                </p>
            </div>

            <div>
                <h3 class="text-center mb-12" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 36px; color: rgb(74, 56, 54);">
                    Our Values
                </h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-full mb-4 flex items-center justify-center" style="background-color: #909A78;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Accessibility</h4>
                        <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                            Making wellness available to everyone, everywhere
                        </p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-full mb-4 flex items-center justify-center" style="background-color: #909A78;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Excellence</h4>
                        <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                            Working with world-class instructors and maintaining high standards
                        </p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-full mb-4 flex items-center justify-center" style="background-color: #909A78;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Community</h4>
                        <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                            Building connections and support networks
                        </p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-full mb-4 flex items-center justify-center" style="background-color: #909A78;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Innovation</h4>
                        <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                            Continuously improving and evolving our platform
                        </p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-full mb-4 flex items-center justify-center" style="background-color: #909A78;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Wellness</h4>
                        <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                            Holistic approach to health and wellbeing
                        </p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-full mb-4 flex items-center justify-center" style="background-color: #909A78;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Growth</h4>
                        <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                            Supporting continuous personal and professional development
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Careers Section -->
    <section id="careers" class="py-20 md:py-28" style="background: linear-gradient(180deg, #F6F6F1 0%, white 50%, #F6F6F1 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-sm font-medium uppercase tracking-wider mb-4 inline-block" style="font-family: 'Inter', sans-serif; color: #909A78;">Join Our Team</span>
                <h2 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 48px; line-height: 56px; color: rgb(74, 56, 54);">
                    Careers
                </h2>
                <p class="text-xl max-w-2xl mx-auto leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                    Join our mission to make wellness accessible to everyone. We're always looking for passionate individuals to join our team.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img 
                            src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=800&h=600&fit=crop" 
                            alt="Team collaboration" 
                            class="w-full h-full object-cover"
                            style="aspect-ratio: 4/3;"
                        >
                    </div>
                </div>
                <div>
                    <h3 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 36px; color: rgb(74, 56, 54);">
                        Why Work at FLOARA?
                    </h3>
                    <p class="text-lg mb-8 leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        At FLOARA, we're building more than just a platform—we're creating a movement that empowers people to live healthier, more balanced lives. Our team is diverse, passionate, and committed to making a positive impact.
                    </p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 rounded-full mb-4 flex items-center justify-center" style="background-color: #F6F6F1;">
                        <svg class="w-7 h-7" style="color: #909A78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Remote-First</h4>
                    <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Work from anywhere in the world with flexible schedules
                    </p>
                </div>
                
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 rounded-full mb-4 flex items-center justify-center" style="background-color: #F6F6F1;">
                        <svg class="w-7 h-7" style="color: #909A78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Growth</h4>
                    <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Continuous learning and professional development opportunities
                    </p>
                </div>
                
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 rounded-full mb-4 flex items-center justify-center" style="background-color: #F6F6F1;">
                        <svg class="w-7 h-7" style="color: #909A78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Wellness</h4>
                    <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Free access to all classes, wellness stipends, and mental health support
                    </p>
                </div>
                
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 rounded-full mb-4 flex items-center justify-center" style="background-color: #F6F6F1;">
                        <svg class="w-7 h-7" style="color: #909A78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Impact</h4>
                    <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Make a difference in millions of lives worldwide
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-8 md:p-12 shadow-xl">
                <h3 class="text-center mb-8" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 36px; color: rgb(74, 56, 54);">
                    Open Positions
                </h3>
                <div class="grid md:grid-cols-2 gap-4 mb-10">
                    <div class="p-4 rounded-lg border" style="border-color: #E5E5E5;">
                        <p class="font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Software Engineering</p>
                        <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Frontend, Backend, Full Stack</p>
                    </div>
                    <div class="p-4 rounded-lg border" style="border-color: #E5E5E5;">
                        <p class="font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Product Design & UX</p>
                        <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">UI/UX Designers</p>
                    </div>
                    <div class="p-4 rounded-lg border" style="border-color: #E5E5E5;">
                        <p class="font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Content Production</p>
                        <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Video Editing & Production</p>
                    </div>
                    <div class="p-4 rounded-lg border" style="border-color: #E5E5E5;">
                        <p class="font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Marketing & Growth</p>
                        <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Digital Marketing Specialists</p>
                    </div>
                </div>
                <div class="text-center">
                    <a 
                        href="mailto:careers@floara.com" 
                        class="inline-block px-10 py-4 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg"
                        style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; text-decoration: none;"
                    >
                        View Open Positions
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ALO Cares Section -->
    <section id="alo-cares" class="py-20 md:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-sm font-medium uppercase tracking-wider mb-4 inline-block" style="font-family: 'Inter', sans-serif; color: #909A78;">Giving Back</span>
                <h2 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 48px; line-height: 56px; color: rgb(74, 56, 54);">
                    ALO Cares
                </h2>
                <p class="text-xl max-w-2xl mx-auto leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                    Giving back to our community and making wellness accessible to those who need it most.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h3 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 36px; color: rgb(74, 56, 54);">
                        Our Commitment
                    </h3>
                    <p class="text-lg mb-6 leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                        ALO Cares is our commitment to making wellness accessible to underserved communities and supporting causes that align with our mission. We believe that wellness is a fundamental right, not a privilege.
                    </p>
                    <p class="leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Through partnerships, donations, and volunteer efforts, we're working to break down barriers and ensure everyone has access to the tools they need for a healthier life.
                    </p>
                </div>
                <div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img 
                            src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=800&h=600&fit=crop" 
                            alt="Community wellness" 
                            class="w-full h-full object-cover"
                            style="aspect-ratio: 4/3;"
                        >
                    </div>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-full mb-6 flex items-center justify-center" style="background-color: #909A78;">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Community Access</h4>
                    <p class="leading-relaxed mb-4" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Partnering with community centers and non-profits to provide free access to our platform.
                    </p>
                    <p class="text-2xl font-bold" style="font-family: 'Playfair Display', Georgia, serif; color: #909A78;">10K+</p>
                    <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Free memberships annually</p>
                </div>
                
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-full mb-6 flex items-center justify-center" style="background-color: #909A78;">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Mental Health</h4>
                    <p class="leading-relaxed mb-4" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Collaborating with mental health organizations to provide mindfulness resources.
                    </p>
                    <p class="text-2xl font-bold" style="font-family: 'Playfair Display', Georgia, serif; color: #909A78;">50+</p>
                    <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Partner organizations</p>
                </div>
                
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="w-14 h-14 rounded-full mb-6 flex items-center justify-center" style="background-color: #909A78;">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-xl mb-3" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">Environment</h4>
                    <p class="leading-relaxed mb-4" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                        Committed to sustainability and carbon-neutral operations.
                    </p>
                    <p class="text-2xl font-bold" style="font-family: 'Playfair Display', Georgia, serif; color: #909A78;">100%</p>
                    <p class="text-sm mt-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Carbon neutral since 2022</p>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-8 md:p-12 shadow-xl text-center">
                <h3 class="mb-6" style="font-family: 'Playfair Display', Georgia, serif; font-weight: 600; font-size: 36px; color: rgb(74, 56, 54);">
                    How You Can Help
                </h3>
                <p class="text-lg mb-8 max-w-2xl mx-auto leading-relaxed" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.8;">
                    There are many ways to get involved with ALO Cares. Whether you want to donate, volunteer, or partner with us, we'd love to hear from you.
                </p>
                <a 
                    href="mailto:alo-cares@floara.com" 
                    class="inline-block px-10 py-4 rounded-xl font-semibold text-sm uppercase tracking-wide transition-all duration-300 hover:opacity-90 hover:shadow-lg"
                    style="background-color: #909A78; color: white; font-family: 'Inter', sans-serif; text-decoration: none;"
                >
                    Get Involved
                </a>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>
