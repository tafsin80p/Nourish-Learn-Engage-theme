/**
 * Main JavaScript File
 *
 * @package NourishLearnEngage
 */

(function() {
    'use strict';

    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');

    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
            if (menuIcon) menuIcon.classList.toggle('hidden');
            if (closeIcon) closeIcon.classList.toggle('hidden');
        });
    }

    // Video controls - Hero section
    const heroVideo = document.getElementById('hero-video');
    const playPauseBtn = document.getElementById('video-play-pause');
    const muteUnmuteBtn = document.getElementById('video-mute-unmute');
    const playIcon = document.getElementById('play-icon');
    const pauseIcon = document.getElementById('pause-icon');
    const muteIcon = document.getElementById('mute-icon');
    const unmuteIcon = document.getElementById('unmute-icon');
    const fallbackImage = document.getElementById('hero-fallback-image');

    // Ensure video plays
    if (heroVideo) {
        // Try to play video
        const playPromise = heroVideo.play();
        if (playPromise !== undefined) {
            playPromise
                .then(() => {
                    console.log('Hero video playing');
                })
                .catch(error => {
                    console.error('Error playing hero video:', error);
                    // Show fallback image if video fails
                    if (fallbackImage) {
                        fallbackImage.style.display = 'block';
                    }
                });
        }

        // Handle video error
        heroVideo.addEventListener('error', function() {
            console.error('Video failed to load');
            if (fallbackImage) {
                fallbackImage.style.display = 'block';
            }
        });

        // Handle video load
        heroVideo.addEventListener('loadeddata', function() {
            console.log('Video loaded successfully');
            if (fallbackImage) {
                fallbackImage.style.display = 'none';
            }
        });
    }

    if (heroVideo && playPauseBtn) {
        playPauseBtn.addEventListener('click', function() {
            if (heroVideo.paused) {
                heroVideo.play().catch(error => {
                    console.error('Error playing video:', error);
                });
                if (playIcon) playIcon.classList.add('hidden');
                if (pauseIcon) pauseIcon.classList.remove('hidden');
                playPauseBtn.setAttribute('aria-label', 'Pause video');
            } else {
                heroVideo.pause();
                if (playIcon) playIcon.classList.remove('hidden');
                if (pauseIcon) pauseIcon.classList.add('hidden');
                playPauseBtn.setAttribute('aria-label', 'Play video');
            }
        });
    }

    if (heroVideo && muteUnmuteBtn) {
        muteUnmuteBtn.addEventListener('click', function() {
            heroVideo.muted = !heroVideo.muted;
            if (heroVideo.muted) {
                if (muteIcon) muteIcon.classList.remove('hidden');
                if (unmuteIcon) unmuteIcon.classList.add('hidden');
                muteUnmuteBtn.setAttribute('aria-label', 'Unmute video');
            } else {
                if (muteIcon) muteIcon.classList.add('hidden');
                if (unmuteIcon) unmuteIcon.classList.remove('hidden');
                muteUnmuteBtn.setAttribute('aria-label', 'Mute video');
            }
        });
    }

    // Newsletter form
    const newsletterForm = document.querySelector('form[data-newsletter]');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
            fetch(nleAjax.ajaxurl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'nle_newsletter_subscribe',
                    nonce: nleAjax.nonce,
                    email: email,
                }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.data.message);
                    this.reset();
                } else {
                    alert(data.data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });
    }

    // Movement Categories Section - Video functionality is handled inline in the template
})();

