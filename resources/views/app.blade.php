<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ config('app.name', 'SafePocket') }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Preconnect to external domains for faster loading -->
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="dns-prefetch" href="https://fonts.bunny.net">

        {!! \App\Models\HeadTag::first('content')['content'] !!}

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead

        <style>
            #splash-screen-container {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 999999;
                background-color: #D0FFF3;
                display: none;
                align-items: center;
                justify-content: center;
                transition: opacity 0.4s ease, visibility 0.4s ease;
            }
            #lottie-splash {
                width: 350px;
                height: 350px;
            }
            .splash-screen-hidden {
                opacity: 0 !important;
                visibility: hidden !important;
            }
        </style>

        <script>
            // Initialize dark mode from localStorage before Vue loads
            if (localStorage.getItem('theme') === 'dark' ||
                (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.style.colorScheme = 'dark';
                // Update theme-color meta tag
                document.querySelector('meta[name="theme-color"]').setAttribute('content', '#1E1E1E');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.style.colorScheme = 'light';
                // Update theme-color meta tag
                document.querySelector('meta[name="theme-color"]').setAttribute('content', '#4f46e5');
            }
        </script>

    </head>
    <body class="font-sans antialiased dark:bg-dark-ex-gray0">

    {{-- load place for splash screen before app mounted --}}
    <div id="splash-screen-container">
        <div id="lottie-splash"></div>
    </div>

        @inertia

    </body>
</html>
