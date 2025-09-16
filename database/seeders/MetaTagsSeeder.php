<?php

namespace Database\Seeders;

use App\Models\HeadTag;
use App\Models\LandingPageSetting;
use Illuminate\Database\Seeder;

class MetaTagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HeadTag::updateOrCreate(
            ['id' => 1],
            ['content' => implode("\n", $this->getTags())]
        );
    }

    private function getTags(): array
    {
        $ogUrl = url('/');
        $ogImage = url('/images/icons/icon-512x512.png');

        $twitterTitle = url('/images/icons/icon-512x512.png');

        return [
            '<meta name="theme-color" content="#4f46e5" media="(prefers-color-scheme: light)">',
            '<meta name="theme-color" content="#1E1E1E" media="(prefers-color-scheme: dark)">',
            '<meta name="description" content="SafePocket is a secure and easy-to-use digital wallet">',
            '<!-- SEO Meta Tags -->',
            '<meta name="robots" content="noindex, nofollow">',
            '<meta name="author" content="SafePocket">',
            '<meta name="keywords" content="digital wallet, secure wallet, cryptocurrency, finance, mobile wallet">',
            '<meta property="og:title" content="SafePocket">',
            '<meta property="og:url" content="'.$ogUrl.'">',
            '<meta property="og:image" content="'.$ogImage.'">',
            '<meta property="og:description" content="SafePocket is a secure and easy-to-use digital wallet">',
            '<meta property="og:type" content="website">',
            '<meta name="twitter:card" content="summary_large_image">',
            '<meta name="twitter:description" content="SafePocket is a secure and easy-to-use digital wallet">',
            '<meta name="twitter:title" content="SafePocket">',
            '<meta name="twitter:image" content="'.$twitterTitle.'">',
            '<!-- PWA -->',
            '<link rel="manifest" href="/manifest.json">',
            '<link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">',
            '<link rel="icon" type="image/png" href="/images/icons/icon-192x192.png" />',
            '<meta name="apple-mobile-web-app-capable" content="yes">',
            '<meta name="apple-mobile-web-app-status-bar-style" content="default">',
            '<meta name="apple-mobile-web-app-title" content="SafePocket">',
            '<!-- Favicon -->',
            '<link rel="icon" href="/images/icons/icon-192x192.png">',
            '<!-- Fonts -->',
            '<link rel="preconnect" href="https://fonts.bunny.net">',
            '<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />',
            '<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">',
            '<!-- Others -->',
            '<meta name="theme-color" content="#4263EB">',
            '<meta name="mobile-web-app-capable" content="yes">',
            '<meta name="apple-mobile-web-app-capable" content="yes">',
            '<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">',
            '<meta name="apple-mobile-web-app-title" content="SafePocket">',
        ];
    }
}
