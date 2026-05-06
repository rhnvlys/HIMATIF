@extends('public.layouts.app')

@section('title', 'Kontak - HIMATIF UNPER')

@section('content')
<div class="pt-32 pb-24 min-h-screen relative">
    <!-- Grid Overlay -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-3xl mb-16 page-header">
            <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6">Hubungi <span class="text-emerald-500">Kami</span></h1>
            <p class="text-lg text-gray-400">Punya pertanyaan atau ingin berkolaborasi? Jangan ragu untuk mengirim pesan kepada kami.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Form -->
            <div class="glassmorphism p-8 rounded-3xl border border-white/10 form-block">
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                        <input type="text" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500 transition-colors" placeholder="Masukkan nama Anda">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                        <input type="email" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500 transition-colors" placeholder="nama@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Pesan</label>
                        <textarea rows="5" class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500 transition-colors" placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    <button type="button" class="w-full py-4 bg-emerald-500 hover:bg-emerald-400 text-black font-bold rounded-xl transition-colors tracking-wide">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Info -->
            <div class="space-y-8 info-block">
                <div class="glassmorphism p-8 rounded-3xl border border-white/10">
                    <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center text-2xl mb-6">📍</div>
                    <h3 class="text-xl font-bold text-white mb-2">Lokasi</h3>
                    <p class="text-gray-400">Universitas Perjuangan Tasikmalaya<br>Jl. Peta No.177, Kahuripan, Kec. Tawang<br>Kab. Tasikmalaya, Jawa Barat 46115</p>
                </div>
                
                <div class="glassmorphism p-8 rounded-3xl border border-white/10">
                    <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center text-2xl mb-6">✉️</div>
                    <h3 class="text-xl font-bold text-white mb-2">Email</h3>
                    <p class="text-gray-400">info@himatif-unper.org<br>partnership@himatif-unper.org</p>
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
        
        gsap.from('.form-block', {
            x: -50, opacity: 0, duration: 1, delay: 0.3, ease: 'power3.out'
        });

        gsap.from('.info-block > div', {
            x: 50, opacity: 0, duration: 1, stagger: 0.2, delay: 0.5, ease: 'power3.out'
        });
    });
</script>
@endpush
