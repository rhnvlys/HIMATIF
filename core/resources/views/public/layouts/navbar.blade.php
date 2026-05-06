<nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 50)"
     class="fixed w-full z-[100] top-0 transition-all duration-700 ease-[cubic-bezier(0.19,1,0.22,1)]"
     :class="{ 'py-4': !scrolled, 'py-2': scrolled }">
    
    <div class="absolute inset-0 transition-all duration-700"
         :class="{ 'bg-[#050505]/60 backdrop-blur-xl border-b border-white/5': scrolled, 'bg-transparent': !scrolled }"></div>

    <div class="container mx-auto px-6 lg:px-12 flex items-center justify-between relative z-10">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="magnetic-btn group">
            <div class="magnetic-content text-xl font-bold tracking-tighter text-white">
                HIMATIF<span class="text-emerald-500">.</span>
            </div>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center gap-10">
            @php
                $links = [
                    ['route' => 'home', 'label' => 'Home'],
                    ['route' => 'about', 'label' => 'Profile'],
                    ['route' => 'department', 'label' => 'Department'],
                    ['route' => 'news', 'label' => 'Editorial'],
                    ['route' => 'gallery', 'label' => 'Gallery'],
                ];
            @endphp
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}" class="magnetic-btn group">
                    <span class="magnetic-content text-xs uppercase tracking-[0.15em] font-semibold hover-reveal 
                        {{ request()->routeIs($link['route']) ? 'text-white' : 'text-gray-500 hover:text-white' }} transition-colors duration-500">
                        {{ $link['label'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Contact CTA -->
        <div class="hidden lg:block">
            <a href="{{ route('contact') }}" class="magnetic-btn group">
                <div class="magnetic-content px-5 py-2 rounded-full border border-white/20 hover:border-emerald-500 hover:bg-emerald-500/10 transition-all duration-500">
                    <span class="text-xs uppercase tracking-[0.15em] font-semibold text-white">Contact</span>
                </div>
            </a>
        </div>

        <!-- Mobile Menu Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-white focus:outline-none relative z-50 p-2">
            <div class="w-6 h-4 relative flex flex-col justify-between">
                <span class="w-full h-[1px] bg-white transition-all duration-300 origin-left" :class="{'rotate-45': mobileMenuOpen}"></span>
                <span class="w-full h-[1px] bg-white transition-all duration-300" :class="{'opacity-0': mobileMenuOpen}"></span>
                <span class="w-full h-[1px] bg-white transition-all duration-300 origin-left" :class="{'-rotate-45': mobileMenuOpen}"></span>
            </div>
        </button>
    </div>

    <!-- Mobile Menu Overlay -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition-all ease-[cubic-bezier(0.19,1,0.22,1)] duration-700"
         x-transition:enter-start="opacity-0 clip-path-top"
         x-transition:enter-end="opacity-100 clip-path-full"
         x-transition:leave="transition-all ease-[cubic-bezier(0.19,1,0.22,1)] duration-500"
         x-transition:leave-start="opacity-100 clip-path-full"
         x-transition:leave-end="opacity-0 clip-path-top"
         class="fixed inset-0 bg-[#050505] z-40 lg:hidden flex flex-col justify-center items-center" 
         style="display: none;">
        
        <!-- Abstract Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-emerald-500/10 blur-[100px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col gap-8 text-center relative z-10 w-full px-6">
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}" class="text-4xl font-heading font-medium tracking-tighter text-gray-500 hover:text-white transition-colors">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="text-4xl font-heading font-medium tracking-tighter text-emerald-500 mt-4">
                Contact
            </a>
        </div>
    </div>
</nav>

<style>
    .clip-path-top { clip-path: polygon(0 0, 100% 0, 100% 0, 0 0); }
    .clip-path-full { clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%); }
</style>
