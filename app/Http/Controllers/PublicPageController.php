<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;

class PublicPageController extends Controller
{
    public function section(string $section): View
    {
        $page = Config::get('public-pages.pages.' . $section);

        abort_unless(is_array($page), 404);

        return view('public.page', [
            'section' => $section,
            'page' => $page,
        ]);
    }

    public function detail(string $section, string $slug): View
    {
        $item = Config::get('public-pages.details.' . $section . '.' . $slug);

        abort_unless(is_array($item), 404);

        $related = collect(Config::get('public-pages.details.' . $section, []))
            ->except($slug)
            ->take(3)
            ->map(fn (array $value, string $key): array => [
                'title' => $value['title'],
                'text' => $value['lead'],
                'icon' => $value['icon'] ?? 'i-arrow-right',
                'href' => '/' . $section . '/' . $key,
            ])
            ->all();

        return view('public.detail', [
            'section' => $section,
            'sectionLabel' => Config::get('public-pages.menus.' . $section . '.label', $section),
            'slug' => $slug,
            'item' => $item,
            'related' => $related,
        ]);
    }
}
