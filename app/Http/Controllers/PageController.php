<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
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

    public function getStaticPages(Request $request)
    {
        if ($request->has('show'))
        {
            $pageShowCondition = explode('-', $request->query('show'));

            $pages = Page::query()
                ->when(
                    in_array('app', $pageShowCondition) || in_array('footer', $pageShowCondition),
                    function ($query) use ($pageShowCondition) {
                        $query->where(function ($subQuery) use ($pageShowCondition) {
                            if (in_array('app', $pageShowCondition)) {
                                $subQuery->orWhere('show_in_app', true);
                            }
                            if (in_array('footer', $pageShowCondition)) {
                                $subQuery->orWhere('show_in_footer', true);
                            }
                        });
                    }
                )
                ->orderBy('position')
                ->get();
        }

        else
        {
            $pages = Page::all()->sortBy('position');
        }

        $response = [];

        if ($pages)
        {
            foreach ($pages as $page)
            {
                $response[] = [
                    'slug' => $page->slug,
                    'label' => $page->label
                ];
            }
        }

        return response()->json($response);
    }
}
