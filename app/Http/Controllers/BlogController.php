<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()
            ->latest('published_at')
            ->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(BlogPost $post)
    {
        abort_if(!$post->is_published, 404);

        $recent = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $prev = BlogPost::published()
            ->where('id', '<', $post->id)
            ->orderBy('id', 'desc')
            ->first();

        $next = BlogPost::published()
            ->where('id', '>', $post->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('blog.show', compact('post', 'recent', 'prev', 'next'));
    }
}
