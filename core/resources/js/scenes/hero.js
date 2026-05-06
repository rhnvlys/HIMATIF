import gsap from 'gsap';
import SplitType from 'split-type';
import ScrollTrigger from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export const initHeroScene = () => {
    // Split text for animation
    const title = new SplitType('.hero-title', { types: 'words, chars' });
    const subtitle = new SplitType('.hero-subtitle', { types: 'lines, words' });

    // Initial state
    gsap.set('.hero-title .char', { yPercent: 100, opacity: 0 });
    gsap.set('.hero-subtitle .word', { yPercent: 100, opacity: 0 });
    gsap.set('.hero-overlay', { opacity: 1 });
    gsap.set('.ambient-light', { opacity: 0, scale: 0.8 });
    gsap.set('.explore-line', { width: 0 });

    // Wait for loader to complete
    window.addEventListener('loader:complete', () => {
        const tl = gsap.timeline({
            defaults: { ease: 'power4.out' }
        });

        tl.to('.hero-overlay', {
            opacity: 0,
            duration: 1.5,
            ease: 'power2.inOut'
        })
        .to('.ambient-light', {
            opacity: 1,
            scale: 1,
            duration: 2.5,
            stagger: 0.2,
            ease: 'sine.inOut'
        }, "-=1")
        .to('.hero-subtitle .word', {
            yPercent: 0,
            opacity: 1,
            duration: 1,
            stagger: 0.02,
        }, "-=2")
        .to('.hero-title .char', {
            yPercent: 0,
            opacity: 1,
            duration: 1.2,
            stagger: 0.02,
        }, "-=1.5")
        .to('.explore-line', {
            width: '100%',
            duration: 1,
            ease: 'power3.inOut'
        }, "-=1");

        // Parallax effect on scroll
        gsap.to('.hero-content', {
            yPercent: -20,
            opacity: 0,
            ease: 'none',
            scrollTrigger: {
                trigger: '.hero-section',
                start: 'top top',
                end: 'bottom top',
                scrub: true
            }
        });
        
        // Mouse reactive movement
        const heroSection = document.querySelector('.hero-section');
        if (heroSection) {
            heroSection.addEventListener('mousemove', (e) => {
                const x = (e.clientX / window.innerWidth - 0.5) * 40;
                const y = (e.clientY / window.innerHeight - 0.5) * 40;
                
                gsap.to('.ambient-light', {
                    x: x,
                    y: y,
                    duration: 1.5,
                    ease: 'power2.out'
                });
            });
        }
    });
};
