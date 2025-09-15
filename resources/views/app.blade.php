<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#4f46e5" media="(prefers-color-scheme: light)">
        <meta name="theme-color" content="#1E1E1E" media="(prefers-color-scheme: dark)">
        <meta name="description" content="SafePocket is a secure and easy-to-use digital wallet">

        <!-- SEO Meta Tags -->
        <meta name="robots" content="noindex, nofollow">
        <meta name="author" content="{{ config('app.name', 'SafePocket') }}">
        <meta name="keywords" content="digital wallet, secure wallet, cryptocurrency, finance, mobile wallet">
        <meta property="og:title" content="{{ config('app.name', 'SafePocket') }}">
        <meta property="og:description" content="SafePocket is a secure and easy-to-use digital wallet">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:image" content="{{ url('/images/icons/icon-512x512.png') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ config('app.name', 'SafePocket') }}">
        <meta name="twitter:description" content="SafePocket is a secure and easy-to-use digital wallet">
        <meta name="twitter:image" content="{{ url('/images/icons/icon-512x512.png') }}">
        {!! \App\Models\HeadTag::first('content')['content'] !!}

        <title inertia>{{ config('app.name', 'SafePocket') }}</title>

        <!-- PWA -->
        <link rel="manifest" href="/manifest.json">
        <link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">
        <link rel="icon" type="image/png" href="/images/icons/icon-192x192.png" />
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="{{ config('app.name', 'SafePocket') }}">

        {{-- Favicon --}}
        <link rel="icon" href="/images/icons/icon-192x192.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead

        <meta name="theme-color" content="#4263EB">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="SafePocket">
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

        @if($page['component'] === 'Landing2')

            <script>
                (function(d,t) {
                    var BASE_URL="https://chat.safepocket.eu";
                    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
                    g.src=BASE_URL+"/packs/js/sdk.js";
                    g.async = true;
                    s.parentNode.insertBefore(g,s);
                    g.onload=function(){
                        window.chatwootSDK.run({
                            websiteToken: 'kKe3yREiXDrxRFpbdZYnJueS',
                            baseUrl: BASE_URL
                        })
                    }
                })(document,"script");
            </script>

        @endif
    </head>
    <body class="font-sans antialiased dark:bg-dark-ex-gray0">
        @inertia
    </body>
</html>
