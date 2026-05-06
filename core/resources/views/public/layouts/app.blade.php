<!DOCTYPE html>
<html lang="id" class="antialiased bg-[#050505]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HIMATIF - Shaping the Future')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Global Loader Overlay */
        #global-loader {
            position: fixed;
            inset: 0;
            background: #050505;
            z-index: 99999;
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none;
        }
        .loader-mask {
            overflow: hidden;
            height: max-content;
        }
    </style>
</head>
<body class="text-[#e5e5e5] overflow-x-hidden selection:bg-white selection:text-black">

    <!-- Ambient Background Noise -->
    <div class="noise-overlay"></div>

    <!-- Global Loader -->
    <div id="global-loader">
        <div class="loader-mask">
            <div id="loader-text" class="text-cinematic-title font-bold tracking-tighter opacity-0">HIMATIF<span class="text-emerald-500">.</span></div>
        </div>
    </div>

    @include('public.layouts.navbar')

    <!-- Smooth Scroll Wrapper -->
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main class="relative z-10">
                @yield('content')
            </main>
            @include('public.layouts.footer')
        </div>
    </div>

    @stack('scripts')
    
    <!-- Cinematic Loader Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.addEventListener('motion:ready', () => {
                const tl = gsap.timeline({
                    onComplete: () => {
                        document.getElementById('global-loader').style.pointerEvents = 'none';
                        window.dispatchEvent(new Event('loader:complete'));
                    }
                });

                tl.to('#loader-text', {
                    y: 0,
                    opacity: 1,
                    duration: 1,
                    ease: 'power4.out',
                    startAt: { y: 100 }
                })
                .to('#loader-text', {
                    y: -100,
                    opacity: 0,
                    duration: 0.8,
                    delay: 0.5,
                    ease: 'power4.in'
                })
                .to('#global-loader', {
                    yPercent: -100,
                    duration: 1.2,
                    ease: 'power4.inOut'
                }, "-=0.3");
            });
        });
    </script>
</body>
</html>
