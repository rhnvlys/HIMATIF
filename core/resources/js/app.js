import './bootstrap';
import { initSmoothScroll } from './scroll/lenis';
import { initHeroScene } from './scenes/hero';
import { initNavbarMotion } from './interactions/navbar';
import { initGlobalLoader } from './cinematic/loader';

document.addEventListener('DOMContentLoaded', () => {
    initSmoothScroll();
    initGlobalLoader();
    initNavbarMotion();
    initHeroScene();
});
