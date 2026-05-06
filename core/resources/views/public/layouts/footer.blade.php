<footer class="relative pt-20 pb-10 border-t border-white/10 bg-dark overflow-hidden">
    <!-- Abstract Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-32 bg-emerald-500/10 blur-[100px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}" class="text-3xl font-bold tracking-tighter text-white mb-6 inline-block">
                    HIMATIF<span class="text-emerald-500">.</span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Himpunan Mahasiswa Teknik Informatika Universitas Perjuangan Tasikmalaya. Bersinergi membangun teknologi masa depan.
                </p>
                <!-- Social -->
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full glassmorphism flex items-center justify-center hover:bg-emerald-500/20 hover:text-emerald-400 transition-all">
                        Ig
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full glassmorphism flex items-center justify-center hover:bg-emerald-500/20 hover:text-emerald-400 transition-all">
                        Yt
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full glassmorphism flex items-center justify-center hover:bg-emerald-500/20 hover:text-emerald-400 transition-all">
                        In
                    </a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h4 class="text-white font-semibold mb-6 uppercase tracking-wider text-sm">Navigasi</h4>
                <ul class="flex flex-col gap-3 text-sm text-gray-400">
                    <li><a href="{{ route('about') }}" class="hover:text-emerald-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('department') }}" class="hover:text-emerald-400 transition-colors">Department</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-emerald-400 transition-colors">Galeri</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-emerald-400 transition-colors">Berita</a></li>
                </ul>
            </div>

            <!-- Legal -->
            <div>
                <h4 class="text-white font-semibold mb-6 uppercase tracking-wider text-sm">Legal</h4>
                <ul class="flex flex-col gap-3 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-emerald-400 transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-emerald-400 transition-colors">Terms of Service</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white font-semibold mb-6 uppercase tracking-wider text-sm">Kontak</h4>
                <ul class="flex flex-col gap-3 text-sm text-gray-400">
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-400 mt-1">📍</span>
                        <span>Universitas Perjuangan Tasikmalaya<br>Jl. Peta No.177, Kahuripan</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-emerald-400">✉️</span>
                        <span>info@himatif.org</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} HIMATIF UNPER. All rights reserved.</p>
            <p>Designed with <span class="text-emerald-500">♥</span> for the Future.</p>
        </div>
    </div>
</footer>
