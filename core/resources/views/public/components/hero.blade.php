<section class="relative min-h-[110vh] flex flex-col justify-center overflow-hidden w-full" id="hero-section">
    <!-- Abstract Ambient Background -->
    <div class="absolute inset-0 z-0">
        <div class="ambient-orb orb-primary w-[600px] h-[600px] top-[-10%] left-[-10%]"></div>
        <div class="ambient-orb orb-secondary w-[800px] h-[800px] bottom-[-20%] right-[-10%] opacity-30"></div>
    </div>

    <!-- Container -->
    <div class="container mx-auto px-6 lg:px-12 relative z-foreground w-full pt-32">
        <div class="flex flex-col items-start w-full">
            
            <div class="magnetic-btn mb-12">
                <div class="magnetic-content px-4 py-1.5 rounded-full border border-white/10 glass-panel overflow-hidden hero-badge">
                    <span class="text-micro text-gray-300">EST. 2026 // UNIV. PERJUANGAN TASIKMALAYA</span>
                </div>
            </div>

            <h1 class="text-massive font-heading uppercase text-white mb-8 w-full max-w-full">
                <div class="overflow-hidden"><div class="hero-title-line origin-left">Himpunan</div></div>
                <div class="overflow-hidden flex gap-4 items-center">
                    <div class="hero-title-line origin-left text-gray-500 italic font-light tracking-tight">Mahasiswa</div>
                </div>
                <div class="overflow-hidden"><div class="hero-title-line origin-left text-emerald-500">Informatika<span class="text-white">.</span></div></div>
            </h1>

            <div class="flex flex-col md:flex-row justify-between w-full mt-12 md:mt-24 items-start md:items-end gap-12">
                <p class="text-editorial text-gray-400 max-w-xl hero-desc">
                    Wadah aspirasi dan inovasi. Menciptakan generasi teknologi yang unggul, adaptif, dan berintegritas untuk masa depan digital Indonesia.
                </p>

                <div class="flex gap-6 hero-actions">
                    <a href="{{ route('about') }}" class="magnetic-btn group">
                        <div class="magnetic-content w-32 h-32 rounded-full bg-emerald-500 flex items-center justify-center text-black font-bold text-sm tracking-widest uppercase hover:bg-emerald-400 transition-colors">
                            Discover
                        </div>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</section>

@push('scripts')
<script>
    window.addEventListener('motion:ready', () => {
        // Split text for hero description
        const descText = new SplitType('.hero-desc', { types: 'lines, words' });
        
        const tl = gsap.timeline({
            delay: 1.5 // Wait for global loader
        });

        // Intro Animation Sequence
        tl.fromTo('.hero-badge', 
            { y: 50, opacity: 0, filter: 'blur(10px)' },
            { y: 0, opacity: 1, filter: 'blur(0px)', duration: 1.2, ease: 'power4.out' }
        )
        .fromTo('.hero-title-line',
            { y: '100%', rotateZ: 5, opacity: 0 },
            { y: '0%', rotateZ: 0, opacity: 1, duration: 1.5, stagger: 0.15, ease: 'power4.out' },
            "-=0.8"
        )
        .fromTo(descText.words,
            { y: 20, opacity: 0 },
            { y: 0, opacity: 1, duration: 1, stagger: 0.02, ease: 'power3.out' },
            "-=1"
        )
        .fromTo('.hero-actions',
            { scale: 0.8, opacity: 0 },
            { scale: 1, opacity: 1, duration: 1.5, ease: 'elastic.out(1, 0.5)' },
            "-=0.8"
        );

        // Scroll Parallax for Hero
        gsap.to('.hero-title-line', {
            scrollTrigger: {
                trigger: '#hero-section',
                start: 'top top',
                end: 'bottom top',
                scrub: 1
            },
            yPercent: 50,
            opacity: 0,
            stagger: 0.1
        });
        
        gsap.to('.ambient-orb', {
            scrollTrigger: {
                trigger: '#hero-section',
                start: 'top top',
                end: 'bottom top',
                scrub: 2
            },
            yPercent: 30,
            scale: 1.2
        });
    });
</script>
@endpush
