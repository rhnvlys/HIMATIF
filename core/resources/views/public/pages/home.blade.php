@extends('public.layouts.app')

@section('content')
    <!-- Cinematic Hero -->
    @include('public.components.hero')

    <!-- Editorial Intro / Mission -->
    <section class="spacing-massive relative z-10" id="intro-section">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="broken-grid">
                <div class="col-span-12 md:col-span-4 flex items-start">
                    <span class="text-micro text-emerald-500 mt-2 intro-label opacity-0">( VISI & MISI )</span>
                </div>
                <div class="col-span-12 md:col-span-8">
                    <h2 class="text-cinematic-title font-heading mb-8 intro-text opacity-0">
                        Membangun ekosistem teknologi yang inklusif, mendorong batas inovasi, dan menginspirasi generasi digital masa depan.
                    </h2>
                    <p class="text-editorial text-gray-500 max-w-2xl intro-desc opacity-0">
                        Kami tidak sekadar berorganisasi. Kami merancang, membangun, dan menyelesaikan masalah nyata melalui pendekatan teknologi informasi yang berkelanjutan. HIMATIF adalah ruang di mana ide liar menjadi realitas digital.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Asymmetrical Stats -->
    <section class="py-32 relative z-10 border-y border-white/5 bg-white/[0.01]" id="stats-section">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-0">
                <div class="flex flex-col md:border-r border-white/5 pr-12 stat-block opacity-0">
                    <span class="text-massive text-emerald-400 stat-number" data-val="450">0</span>
                    <span class="text-micro text-gray-500 mt-4">Mahasiswa Aktif</span>
                </div>
                <div class="flex flex-col md:border-r border-white/5 md:px-12 pt-12 md:pt-24 stat-block opacity-0">
                    <span class="text-massive text-white stat-number" data-val="24">0</span>
                    <span class="text-micro text-gray-500 mt-4">Program Tahunan</span>
                </div>
                <div class="flex flex-col md:pl-12 pt-24 md:pt-48 stat-block opacity-0">
                    <span class="text-massive text-gray-400 stat-number" data-val="4">0</span>
                    <span class="text-micro text-gray-500 mt-4">Divisi Utama</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Cinematic News / Editorial View -->
    <section class="spacing-massive relative z-10" id="editorial-section">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24 editorial-header opacity-0">
                <h2 class="text-cinematic-title font-heading uppercase leading-none">The<br><span class="text-gray-600 italic">Chronicles</span></h2>
                <a href="{{ route('news') }}" class="magnetic-btn mt-8 md:mt-0">
                    <span class="magnetic-content text-micro border-b border-emerald-500 pb-1 hover:text-emerald-400 transition-colors">Lihat Semua Jurnal</span>
                </a>
            </div>

            <!-- Broken Grid News -->
            <div class="broken-grid">
                <!-- Large Featured -->
                <div class="col-span-12 md:col-span-7 editorial-card opacity-0">
                    <a href="#" class="block group">
                        <div class="overflow-hidden bg-white/5 aspect-[4/3] mb-6 relative">
                            <div class="absolute inset-0 bg-emerald-900/20 mix-blend-overlay group-hover:bg-transparent transition-colors duration-700 z-10"></div>
                            <!-- placeholder img -->
                        </div>
                        <div class="flex gap-4 items-center mb-4">
                            <span class="text-micro text-emerald-500">Exhibition</span>
                            <span class="text-micro text-gray-600">12 May 2026</span>
                        </div>
                        <h3 class="text-3xl font-heading font-medium group-hover:text-emerald-400 transition-colors">Mahakarya Teknologi: Pameran Inovasi IT Terbesar se-Priangan Timur</h3>
                    </a>
                </div>

                <!-- Spacer for offset -->
                <div class="col-span-12 md:col-span-1 hidden md:block"></div>

                <!-- Smaller Stacked -->
                <div class="col-span-12 md:col-span-4 flex flex-col gap-16 mt-12 md:mt-32">
                    <div class="editorial-card opacity-0">
                        <a href="#" class="block group">
                            <div class="overflow-hidden bg-white/5 aspect-square mb-6"></div>
                            <h3 class="text-xl font-heading group-hover:text-emerald-400 transition-colors mb-2">Simposium Kecerdasan Buatan & Etika Digital</h3>
                            <span class="text-micro text-gray-600">08 May 2026</span>
                        </a>
                    </div>
                    <div class="editorial-card opacity-0">
                        <a href="#" class="block group">
                            <div class="overflow-hidden bg-white/5 aspect-square mb-6"></div>
                            <h3 class="text-xl font-heading group-hover:text-emerald-400 transition-colors mb-2">Workshop: Membangun Arsitektur Web Skala Enterprise</h3>
                            <span class="text-micro text-gray-600">02 May 2026</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Full Width Marquee / CTA -->
    <section class="py-32 overflow-hidden bg-emerald-500 text-black relative z-foreground" id="marquee-section">
        <div class="flex whitespace-nowrap marquee-track">
            <h2 class="text-massive font-heading uppercase italic pr-12">Mari Berkolaborasi — Inovasi Tanpa Batas — </h2>
            <h2 class="text-massive font-heading uppercase italic pr-12">Mari Berkolaborasi — Inovasi Tanpa Batas — </h2>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    window.addEventListener('motion:ready', () => {
        // Intro Text Reveal
        const introTitle = new SplitType('.intro-text', { types: 'words, chars' });
        gsap.set('.intro-label, .intro-desc', { opacity: 0, y: 20 });
        gsap.set(introTitle.chars, { opacity: 0, y: 50, rotateX: -90 });

        ScrollTrigger.create({
            trigger: '#intro-section',
            start: 'top 70%',
            onEnter: () => {
                const tl = gsap.timeline();
                tl.to('.intro-label', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' })
                  .to(introTitle.chars, { opacity: 1, y: 0, rotateX: 0, duration: 1, stagger: 0.02, ease: 'power4.out' }, "-=0.6")
                  .to('.intro-desc', { opacity: 1, y: 0, duration: 1, ease: 'power3.out' }, "-=0.8");
            },
            once: true
        });

        // Stats Counter Parallax
        const statBlocks = document.querySelectorAll('.stat-block');
        statBlocks.forEach((block, i) => {
            gsap.to(block, {
                scrollTrigger: {
                    trigger: '#stats-section',
                    start: 'top 80%',
                    once: true,
                    onEnter: () => {
                        gsap.to(block, { opacity: 1, y: 0, duration: 1.5, delay: i * 0.2, ease: 'power4.out', startAt: { y: 100 } });
                        const num = block.querySelector('.stat-number');
                        const val = parseInt(num.getAttribute('data-val'));
                        anime({
                            targets: num,
                            innerHTML: [0, val],
                            round: 1,
                            easing: 'easeOutExpo',
                            duration: 2500,
                            delay: i * 200
                        });
                    }
                }
            });
        });

        // Editorial Section
        gsap.to('.editorial-header', {
            scrollTrigger: { trigger: '#editorial-section', start: 'top 75%' },
            opacity: 1, y: 0, duration: 1, ease: 'power3.out', startAt: { y: 50 }
        });

        const editorialCards = document.querySelectorAll('.editorial-card');
        editorialCards.forEach((card, i) => {
            gsap.to(card, {
                scrollTrigger: { trigger: card, start: 'top 85%' },
                opacity: 1, y: 0, duration: 1.2, ease: 'power3.out', startAt: { y: 100 }
            });
        });

        // Marquee
        gsap.to('.marquee-track', {
            xPercent: -50,
            ease: "none",
            scrollTrigger: {
                trigger: '#marquee-section',
                start: "top bottom",
                end: "bottom top",
                scrub: true
            }
        });
    });
</script>
@endpush
