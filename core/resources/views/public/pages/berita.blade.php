@extends('public.layouts.app')

@section('title', 'Berita - HIMATIF UNPER')

@section('content')
<div class="pt-32 pb-24 min-h-screen">
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-3xl mb-16 page-header">
            <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6">Pusat <span class="text-emerald-500">Informasi</span></h1>
            <p class="text-lg text-gray-400">Ikuti perkembangan terbaru, acara, dan pengumuman dari HIMATIF UNPER.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @for ($i = 0; $i < 6; $i++)
                @include('public.components.news-card', [
                    'title' => 'Judul Berita Menarik Seputar IT ' . ($i + 1), 
                    'date' => (10+$i) . ' Mei 2026', 
                    'category' => ['Berita', 'Event', 'Akademik'][array_rand(['Berita', 'Event', 'Akademik'])],
                    'delay' => $i * 100
                ])
            @endfor
        </div>
        
        <div class="mt-16 text-center">
            <button class="px-8 py-3 rounded-full border border-white/20 text-white font-medium hover:bg-white/5 transition-colors glassmorphism">Muat Lebih Banyak</button>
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
    });
</script>
@endpush
