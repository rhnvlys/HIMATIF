@extends('public.layouts.app')

@section('title', 'Department - HIMATIF UNPER')

@section('content')
<div class="pt-32 pb-24 min-h-screen">
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-3xl mb-16 page-header">
            <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6">Departemen</h1>
            <p class="text-lg text-gray-400">Kenali divisi-divisi penggerak organisasi yang berkolaborasi untuk mewujudkan visi HIMATIF UNPER.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @include('public.components.department-card', ['name' => 'Badan Pengurus Harian', 'desc' => 'Pusat kendali dan administrasi organisasi.', 'icon' => '👑'])
            @include('public.components.department-card', ['name' => 'Pendidikan', 'desc' => 'Fokus pada akademik & penalaran.', 'icon' => '💡'])
            @include('public.components.department-card', ['name' => 'Kaderisasi', 'desc' => 'Pengembangan SDM & mental.', 'icon' => '🌱'])
            @include('public.components.department-card', ['name' => 'Kominfo', 'desc' => 'Media, informasi & teknologi.', 'icon' => '📡'])
            @include('public.components.department-card', ['name' => 'Kewirausahaan', 'desc' => 'Kemandirian finansial organisasi.', 'icon' => '💼'])
            @include('public.components.department-card', ['name' => 'Minat & Bakat', 'desc' => 'Penyaluran potensi non-akademik.', 'icon' => '🎨'])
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
