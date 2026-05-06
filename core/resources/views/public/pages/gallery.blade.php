@extends('public.layouts.app')

@section('title', 'Galeri - HIMATIF UNPER')

@section('content')
<div class="pt-32 pb-24 min-h-screen">
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-3xl mb-16 page-header">
            <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6">Galeri <span class="text-emerald-500">Kegiatan</span></h1>
            <p class="text-lg text-gray-400">Dokumentasi momen berharga dan perjalanan HIMATIF UNPER.</p>
        </div>

        <!-- Masonry Grid Placeholder -->
        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            @php
                $heights = ['h-64', 'h-96', 'h-80', 'h-72', 'h-96', 'h-64'];
            @endphp
            @foreach($heights as $height)
            <div class="relative overflow-hidden rounded-2xl group gallery-item {{ $height }} bg-white/5 border border-white/10 break-inside-avoid">
                <div class="absolute inset-0 bg-gray-800 animate-pulse"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10"></div>
                <div class="absolute bottom-0 left-0 p-6 z-20 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                    <span class="text-emerald-400 text-xs font-bold uppercase tracking-wider mb-2 block">Event</span>
                    <h3 class="text-white text-lg font-bold">Dokumentasi Kegiatan</h3>
                </div>
            </div>
            @endforeach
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
        
        gsap.from('.gallery-item', {
            scrollTrigger: { trigger: '.columns-1', start: 'top 85%' },
            y: 50, opacity: 0, duration: 0.8, stagger: 0.1, ease: 'power3.out'
        });
    });
</script>
@endpush
