import gsap from 'gsap';
import SplitType from 'split-type';

export const initGlobalLoader = () => {
    const loaderText = new SplitType('.loader-text-split', { types: 'chars' });
    
    gsap.set('.loader-text-split .char', { yPercent: 100, opacity: 0 });
    gsap.set('.global-loader', { opacity: 1 });
    
    const tl = gsap.timeline({
        onComplete: () => {
            document.querySelector('.global-loader').style.pointerEvents = 'none';
            window.dispatchEvent(new Event('loader:complete'));
        }
    });

    tl.to('.loader-text-split .char', {
        yPercent: 0,
        opacity: 1,
        duration: 0.8,
        stagger: 0.05,
        ease: 'power4.out',
        delay: 0.2
    })
    .to('.loader-text-split .char', {
        yPercent: -100,
        opacity: 0,
        duration: 0.6,
        stagger: 0.03,
        ease: 'power4.in',
        delay: 0.5
    })
    .to('.loader-mask', {
        height: 0,
        duration: 0.8,
        ease: 'power3.inOut'
    }, "-=0.2")
    .to('.global-loader', {
        opacity: 0,
        duration: 0.5,
        ease: 'power2.inOut'
    }, "-=0.4");
};
