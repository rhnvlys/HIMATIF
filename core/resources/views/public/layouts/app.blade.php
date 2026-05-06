<!DOCTYPE html>
<html lang="id" class="antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HIMATIF - Digital Excellence')</title>
    
    <!-- Google Fonts for Editorial Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#030303] text-white overflow-x-hidden selection:bg-emerald-500 selection:text-white font-sans">

    <!-- Global Cinematic Loader -->
    <div class="global-loader fixed inset-0 bg-[#030303] z-[99999] flex justify-center items-center">
        <div class="loader-mask overflow-hidden flex flex-col items-center">
            <div class="loader-text-split text-2xl md:text-4xl font-bold tracking-[0.2em] uppercase font-mono text-white flex">
                HIMATIF
            </div>
            <div class="mt-4 w-48 h-[1px] bg-white/10 relative overflow-hidden">
                <div class="absolute top-0 left-0 h-full bg-emerald-500 w-full origin-left animate-progress"></div>
            </div>
        </div>
    </div>

    @include('public.layouts.navbar')

    <main class="relative z-10 w-full">
        @yield('content')
    </main>

    @include('public.layouts.footer')

    @stack('scripts')
</body>
</html>
