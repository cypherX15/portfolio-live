/**
 * ANILA S — PORTFOLIO JAVASCRIPT v2.0
 * Mobile menu · Scroll reveal · Lightbox
 */

document.addEventListener('DOMContentLoaded', () => {

    /* ── 1. Mobile Navigation Toggle ─────────────────────────────────────── */
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks     = document.getElementById('navLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            mobileToggle.classList.toggle('open');
            navLinks.classList.toggle('open');
        });

        // Close on link click
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileToggle.classList.remove('open');
                navLinks.classList.remove('open');
            });
        });
    }

    /* ── 2. Scroll Reveal Animations ─────────────────────────────────────── */
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0 && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
    } else {
        // Fallback for older browsers
        revealElements.forEach(el => el.classList.add('visible'));
    }

    /* ── 3. Lightbox for Screenshots Gallery ─────────────────────────────── */
    const lightbox      = document.getElementById('lightbox');
    const lightboxImg   = document.getElementById('lightboxImg');
    const lightboxClose = document.getElementById('lightboxClose');

    document.querySelectorAll('[data-lightbox]').forEach(item => {
        item.addEventListener('click', () => {
            const src = item.getAttribute('data-lightbox') || item.querySelector('img')?.src;
            if (src && lightbox && lightboxImg) {
                lightboxImg.src = src;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    function closeLightbox() {
        if (lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
    }

    /* ── 3B. Video Expand Modal ──────────────────────────────────────────── */
    const videoLightbox        = document.getElementById('videoLightbox');
    const videoLightboxContent = document.getElementById('videoLightboxContent');
    const videoLightboxClose   = document.getElementById('videoLightboxClose');

    document.querySelectorAll('[data-video-expand]').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.getAttribute('data-video-type') || 'mp4';
            const src  = btn.getAttribute('data-video-expand');
            if (!src || !videoLightbox || !videoLightboxContent) return;

            if (type === 'mp4') {
                const v = document.createElement('video');
                v.controls = true;
                v.autoplay = true;
                v.playsInline = true;
                v.setAttribute('controlsList', 'nodownload');
                const s = document.createElement('source');
                s.src = src;
                s.type = 'video/mp4';
                v.appendChild(s);
                videoLightboxContent.innerHTML = '';
                videoLightboxContent.appendChild(v);
            } else {
                const ifr = document.createElement('iframe');
                ifr.src = src;
                ifr.allowFullscreen = true;
                videoLightboxContent.innerHTML = '';
                videoLightboxContent.appendChild(ifr);
            }
            videoLightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeVideoLightbox() {
        if (videoLightbox) {
            videoLightbox.classList.remove('active');
            if (videoLightboxContent) videoLightboxContent.innerHTML = '';
            document.body.style.overflow = '';
        }
    }

    if (videoLightboxClose) videoLightboxClose.addEventListener('click', closeVideoLightbox);
    if (videoLightbox) {
        videoLightbox.addEventListener('click', (e) => {
            if (e.target === videoLightbox) closeVideoLightbox();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeLightbox();
            closeVideoLightbox();
        }
    });

    /* ── 4. Auto-dismiss Notification Alerts ────────────────────────────── */
    document.querySelectorAll('.alert:not([data-persist])').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, max-height 0.5s ease, padding 0.5s ease, margin 0.5s ease';
            alert.style.opacity = '0';
            alert.style.maxHeight = '0';
            alert.style.padding = '0';
            alert.style.margin = '0';
            setTimeout(() => alert.remove(), 550);
        }, 6000);
    });

    /* ── 5. Sticky Navbar Elevation Effect ───────────────────────────────── */
    const mainNav = document.getElementById('mainNav');
    if (mainNav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                mainNav.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.45)';
            } else {
                mainNav.style.boxShadow = 'none';
            }
        }, { passive: true });
    }

});
