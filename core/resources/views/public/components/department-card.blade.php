<div class="group relative p-8 rounded-2xl glassmorphism border border-white/5 hover:border-emerald-500/50 hover:bg-emerald-500/5 transition-all duration-500 overflow-hidden dept-card-item">
    <!-- Hover Glow -->
    <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-500/20 blur-[60px] rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>

    <div class="relative z-10">
        <div class="w-14 h-14 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-emerald-500/20 transition-all duration-300">
            {{ $icon ?? '📁' }}
        </div>
        <h4 class="text-xl font-bold text-white mb-2">{{ $name ?? 'Department' }}</h4>
        <p class="text-sm text-gray-400 leading-relaxed">{{ $desc ?? 'Deskripsi singkat tentang department ini.' }}</p>
    </div>
</div>

@push('scripts')
@once
<script>
    window.addEventListener('app:loaded', () => {
        gsap.from('.dept-card-item', {
            scrollTrigger: {
                trigger: '.dept-card-item',
                start: 'top 85%',
            },
            scale: 0.9,
            opacity: 0,
            duration: 0.8,
            stagger: 0.15,
            ease: 'back.out(1.2)'
        });
    });
</script>
@endonce
@endpush
