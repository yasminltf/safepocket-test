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
        @vite(['resources/js/landing.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead

    </head>
    <body class="font-sans antialiased">

        @inertia

    </body>
</html>

