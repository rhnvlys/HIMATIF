<article class="group relative overflow-hidden rounded-2xl bg-white/[0.02] border border-white/5 hover:border-emerald-500/30 transition-colors duration-500 glassmorphism news-card-item" data-delay="{{ $delay ?? 0 }}">
    <!-- Image Wrapper -->
    <div class="relative h-48 overflow-hidden">
        <div class="absolute inset-0 bg-gray-800 animate-pulse"></div> <!-- Placeholder -->
        <!-- Add real image here: <img src="..." class="object-cover w-full h-full transform group-hover:scale-110 transition-transform duration-700"> -->
        
        <!-- Category Badge -->
        <div class="absolute top-4 left-4 z-10">
            <span class="px-3 py-1 text-xs font-medium text-white bg-black/50 backdrop-blur-md rounded-full border border-white/10">
                {{ $category ?? 'Berita' }}
            </span>
        </div>
    </div>

    <!-- Content -->
    <div class="p-6 relative z-10">
        <time class="text-xs font-medium tracking-wider text-emerald-500 uppercase mb-3 block">
            {{ $date ?? '12 May 2026' }}
        </time>
        <h4 class="text-xl font-bold text-white mb-3 group-hover:text-emerald-400 transition-colors line-clamp-2">
            <a href="#" class="after:absolute after:inset-0">
                {{ $title ?? 'Judul Berita Default' }}
            </a>
        </h4>
        <div class="flex items-center gap-2 text-sm text-gray-500 mt-4 group-hover:text-white transition-colors duration-300">
            <span>Baca selengkapnya</span>
            <span class="transform group-hover:translate-x-2 transition-transform duration-300">→</span>
        </div>
    </div>
</article>

@push('scripts')
@once
<script>
    window.addEventListener('app:loaded', () => {
        const cards = document.querySelectorAll('.news-card-item');
        cards.forEach(card => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%',
                },
                y: 50,
                opacity: 0,
                duration: 0.8,
                delay: parseInt(card.getAttribute('data-delay')) / 1000,
                ease: 'power3.out'
            });
        });
    });
</script>
@endonce
@endpush
