import './bootstrap';

// Core Motion Engine Dependencies
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';
import anime from 'animejs/lib/anime.es.js';

// Register GSAP Plugins
gsap.registerPlugin(ScrollTrigger);

// Global Exposure for modules
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.SplitType = SplitType;
window.anime = anime;

// Initialize Smooth Scroll (Lenis)
const lenis = new Lenis({
    duration: 1.5,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    direction: 'vertical',
    gestureDirection: 'vertical',
    smooth: true,
    mouseMultiplier: 1,
    smoothTouch: false,
    touchMultiplier: 2,
    infinite: false,
});

// Integrate Lenis with GSAP ScrollTrigger
lenis.on('scroll', ScrollTrigger.update);
gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
});
gsap.ticker.lagSmoothing(0);

// Cinematic Cursor
document.addEventListener('DOMContentLoaded', () => {
    const cursor = document.createElement('div');
    cursor.classList.add('custom-cursor');
    document.body.appendChild(cursor);

    document.addEventListener('mousemove', (e) => {
        gsap.to(cursor, {
            x: e.clientX,
            y: e.clientY,
            duration: 0.1,
            ease: 'power2.out'
        });
    });

    // Magnetic interaction
    const magneticElements = document.querySelectorAll('.magnetic-btn');
    magneticElements.forEach(btn => {
        const content = btn.querySelector('.magnetic-content');
        
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            
            gsap.to(btn, { x: x * 0.4, y: y * 0.4, duration: 1, ease: 'power3.out' });
            if (content) {
                gsap.to(content, { x: x * 0.2, y: y * 0.2, duration: 1, ease: 'power3.out' });
            }
            cursor.classList.add('active');
        });
        
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { x: 0, y: 0, duration: 1, ease: 'elastic.out(1, 0.3)' });
            if (content) {
                gsap.to(content, { x: 0, y: 0, duration: 1, ease: 'elastic.out(1, 0.3)' });
            }
            cursor.classList.remove('active');
        });
    });

    window.dispatchEvent(new Event('motion:ready'));
});
