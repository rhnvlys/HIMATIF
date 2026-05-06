@extends('public.layouts.app')

@section('title', 'Tentang Kami - HIMATIF UNPER')

@section('content')
<div class="pt-32 pb-24 relative overflow-hidden min-h-screen">
    <!-- Ambient -->
    <div class="absolute top-0 right-0 w-1/2 h-full bg-emerald-900/10 blur-[150px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-3xl mb-16 page-header">
            <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6">Tentang <span class="text-emerald-500">Kami</span></h1>
            <p class="text-lg text-gray-400">Menyatukan potensi, mengukir prestasi, dan berinovasi untuk masa depan teknologi Indonesia.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="glassmorphism rounded-3xl p-8 border border-white/10 content-block">
                <h3 class="text-2xl font-bold mb-4">Visi</h3>
                <p class="text-gray-400 leading-relaxed mb-8">Menjadi himpunan mahasiswa yang unggul, inovatif, dan berintegritas tinggi dalam bidang teknologi informasi serta mampu memberikan kontribusi nyata bagi masyarakat.</p>
                
                <h3 class="text-2xl font-bold mb-4">Misi</h3>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex items-start gap-3"><span class="text-emerald-500">✓</span> Menyelenggarakan kegiatan akademik yang berkualitas.</li>
                    <li class="flex items-start gap-3"><span class="text-emerald-500">✓</span> Membangun relasi dan kolaborasi dengan berbagai pihak.</li>
                    <li class="flex items-start gap-3"><span class="text-emerald-500">✓</span> Mengembangkan karakter mahasiswa yang adaptif terhadap perkembangan teknologi.</li>
                </ul>
            </div>

            <div class="relative content-block">
                <!-- Placeholder Image -->
                <div class="aspect-square rounded-3xl overflow-hidden glassmorphism flex items-center justify-center relative group">
                    <div class="absolute inset-0 bg-emerald-500/10 group-hover:bg-emerald-500/20 transition-colors duration-500"></div>
                    <div class="text-center">
                        <span class="text-6xl mb-4 block">🏢</span>
                        <span class="text-sm font-medium text-emerald-400 tracking-widest uppercase">Sekretariat HIMATIF</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.addEventListener('app:loaded', () => {
        gsap.from('.page-header > *', {
            y: 30, opacity: 0, duration: 1, stagger: 0.2, ease: 'power3.out'
        });
        gsap.from('.content-block', {
            scrollTrigger: { trigger: '.content-block', start: 'top 85%' },
            y: 50, opacity: 0, duration: 1, stagger: 0.3, ease: 'power3.out'
        });
    });
</script>
@endpush
