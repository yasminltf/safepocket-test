<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Inertia\Inertia;

class PageController extends Controller
{
    public function handle(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        return Inertia::render('StaticPages',
            [
                'title' => $page->title,
                'subtitle' => $page->subtitle,
                'content' => $page->content,
            ]
        );
    }

    public function getStaticPages()
    {
        $pages = Page::all()->sortBy('position');
        $response = [];

        if ($pages)
        {
            foreach ($pages as $page)
            {
                $response[] = [
                    'slug' => $page->slug,
                ];
            }
        }

        return response()->json($response);
    }
}
