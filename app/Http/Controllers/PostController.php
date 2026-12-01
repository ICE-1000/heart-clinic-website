<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function show(string $slug)
    {
        $post = Post::published()->with(['author', 'categories'])->where('slug', $slug)->firstOrFail();
        $post->increment('views');
        $more = Post::published()->whereKeyNot($post->id)->latest('published_at')->take(3)->get();

        return view('posts.show', compact('post', 'more'));
    }
}
