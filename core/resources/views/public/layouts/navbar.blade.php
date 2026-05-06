<nav class="cinematic-navbar fixed w-full z-[100] top-0 transition-colors duration-500 py-6">
    <!-- Blur Glass Layer injected via CSS when scrolled -->
    <div class="nav-bg absolute inset-0 bg-[#030303]/40 backdrop-blur-2xl border-b border-white/5 opacity-0 transition-opacity duration-500"></div>

    <div class="container mx-auto px-6 lg:px-12 flex items-center justify-between relative z-10">
        
        <!-- Logo -->
        <a href="{{ route('home') }}" class="magnetic-wrap group inline-block">
            <div class="magnetic-content text-xl font-bold tracking-tighter text-white flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                HIMATIF
            </div>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center gap-12">
            @php
                $links = [
                    ['route' => 'home', 'label' => 'Index'],
                    ['route' => 'about', 'label' => 'Studio'],
                    ['route' => 'department', 'label' => 'Works'],
                    ['route' => 'news', 'label' => 'Journal'],
                ];
            @endphp
            
            <div class="flex items-center gap-8 bg-white/5 px-6 py-2 rounded-full border border-white/10 backdrop-blur-md">
                @foreach($links as $link)
                    <a href="{{ route($link['route']) }}" class="relative group">
                        <span class="text-[10px] uppercase tracking-[0.2em] font-medium 
                            {{ request()->routeIs($link['route']) ? 'text-white' : 'text-gray-400 group-hover:text-white' }} transition-colors duration-300">
                            {{ $link['label'] }}
                        </span>
                        @if(request()->routeIs($link['route']))
                            <span class="absolute -bottom-1 left-1/2 w-1 h-1 bg-emerald-500 rounded-full -translate-x-1/2"></span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="hidden lg:block">
            <a href="{{ route('contact') }}" class="magnetic-wrap group inline-block">
                <div class="magnetic-content px-6 py-3 rounded-full border border-white/20 bg-white/5 hover:bg-white hover:text-black transition-all duration-500 flex items-center gap-3">
                    <span class="text-[10px] uppercase tracking-[0.2em] font-bold inherit-text">Initiate</span>
                    <svg class="w-3 h-3 inherit-text" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </div>
            </a>
        </div>

        <!-- Mobile Menu Trigger -->
        <button class="lg:hidden text-white focus:outline-none relative z-50 p-2 group">
            <div class="w-8 h-3 relative flex flex-col justify-between items-end">
                <span class="w-full h-[1px] bg-white transition-all duration-300"></span>
                <span class="w-2/3 h-[1px] bg-white transition-all duration-300 group-hover:w-full"></span>
            </div>
        </button>
    </div>
</nav>
