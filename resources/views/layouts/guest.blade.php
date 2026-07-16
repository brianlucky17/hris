<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') — {{ config('app.name', 'HRIS Enterprise') }}</title>
    <meta name="description" content="Employee Self-Service Portal Login">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-100 selection:bg-indigo-500/30 selection:text-indigo-200">

    <div class="min-h-full flex items-center justify-center px-4 py-12 relative overflow-hidden">
        {{-- Decorative gradient orbs --}}
        <div class="absolute w-[500px] h-[500px] gradient-orb-indigo rounded-full blur-3xl -top-20 -left-20 pointer-events-none"></div>
        <div class="absolute w-[400px] h-[400px] gradient-orb-violet rounded-full blur-3xl -bottom-20 -right-20 pointer-events-none"></div>
        <div class="absolute w-[300px] h-[300px] gradient-orb-emerald rounded-full blur-3xl top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none opacity-30"></div>

        <div class="relative z-10 w-full max-w-md animate-fade-in-up">
            @yield('content')
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
    </script>
</body>
</html>
