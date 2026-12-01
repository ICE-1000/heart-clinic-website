<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function home()
    {
        $page = Page::published()->where('is_home', true)->first() ?? abort(404);

        return view('pages.show', compact('page'));
    }

    public function show(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        if ($page->is_home) {
            return redirect('/', 301);
        }
        if ($page->template === 'events') {
            return redirect()->route('events.index');
        }

        return view('pages.show', compact('page'));
    }
}
