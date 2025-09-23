<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route as RouteFacade;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = url('/');

        $urls = [];

        foreach (RouteFacade::getRoutes() as $route) {
            $methods = $route->methods();
            $uri = '/' . ltrim($route->uri(), '/');

            if (!in_array('GET', $methods, true) && !in_array('HEAD', $methods, true)) {
                continue;
            }

            $middleware = $route->gatherMiddleware();
            $middleware = is_array($middleware) ? $middleware : [];

            // Exclude protected or non-public routes
            if (in_array('auth', $middleware, true) || in_array('admin', $middleware, true)) {
                continue;
            }

            // Skip admin routes
            if (str_starts_with(trim($uri, '/'), 'admin')) {
                continue;
            }

            // Skip API and parameterized routes
            if (str_starts_with(trim($uri, '/'), 'api')) {
                continue;
            }
            if (str_contains($uri, '{')) {
                continue;
            }

            // Avoid duplicate or utility endpoints
            if ($uri === '/csrf-token') {
                continue;
            }

            $urls[$uri] = [
                'loc' => rtrim($baseUrl, '/') . $uri,
                'lastmod' => null,
            ];
        }

        // Add dynamic pages from Page model
        Page::query()
            ->select(['slug', 'updated_at'])
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->get()
            ->each(function (Page $page) use (&$urls, $baseUrl) {
                $path = '/page/' . ltrim($page->slug, '/');
                $urls[$path] = [
                    'loc' => rtrim($baseUrl, '/') . $path,
                    'lastmod' => optional($page->updated_at)->toAtomString(),
                ];
            });

        ksort($urls);

        $xml = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</loc>';
            if (!empty($item['lastmod'])) {
                $xml[] = '    <lastmod>' . $item['lastmod'] . '</lastmod>';
            }
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml), 200, ['Content-Type' => 'application/xml']);
    }
}


