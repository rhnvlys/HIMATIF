import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export const initNavbarMotion = () => {
    const navbar = document.querySelector('.cinematic-navbar');
    if (!navbar) return;

    // Initial state hidden, will reveal after loader
    gsap.set(navbar, { yPercent: -100, opacity: 0 });

    window.addEventListener('loader:complete', () => {
        gsap.to(navbar, {
            yPercent: 0,
            opacity: 1,
            duration: 1.5,
            ease: 'power4.out',
            delay: 0.5
        });
    });

    // Adaptive on scroll
    let lastScroll = 0;
    
    ScrollTrigger.create({
        start: 'top -50',
        onUpdate: (self) => {
            const currentScroll = self.scroll();
            const direction = self.direction;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
                if (direction === 1 && currentScroll > 200) {
                    // Scrolling down
                    gsap.to(navbar, { yPercent: -100, duration: 0.5, ease: 'power3.inOut' });
                } else {
                    // Scrolling up
                    gsap.to(navbar, { yPercent: 0, duration: 0.5, ease: 'power3.out' });
                }
            } else {
                navbar.classList.remove('scrolled');
                gsap.to(navbar, { yPercent: 0, duration: 0.5, ease: 'power3.out' });
            }
            
            lastScroll = currentScroll;
        }
    });
    
    // Magnetic Buttons
    const magneticBtns = document.querySelectorAll('.magnetic-wrap');
    magneticBtns.forEach(btn => {
        const content = btn.querySelector('.magnetic-content');
        if (!content) return;
        
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = (e.clientX - rect.left - rect.width / 2) * 0.4;
            const y = (e.clientY - rect.top - rect.height / 2) * 0.4;
            
            gsap.to(content, {
                x: x,
                y: y,
                duration: 0.6,
                ease: 'power3.out'
            });
        });
        
        btn.addEventListener('mouseleave', () => {
            gsap.to(content, {
                x: 0,
                y: 0,
                duration: 0.8,
                ease: 'elastic.out(1, 0.3)'
            });
        });
    });
};
