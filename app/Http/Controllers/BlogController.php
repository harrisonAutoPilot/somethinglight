<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Support\Search;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $search = Search::term($request);
        $posts = BlogPost::query()
            ->whereNotNull('published_at')
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($query) use ($search) {
                $like = Search::like($search);
                $query->where(fn ($inner) => $inner->where('title', 'like', $like)->orWhere('excerpt', 'like', $like));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();
        $categories = BlogPost::query()->whereNotNull('published_at')->distinct()->orderBy('category')->pluck('category');

        return view('blog.index', compact('posts', 'categories', 'category', 'search'));
    }

    public function suggest(Request $request): JsonResponse
    {
        $search = Search::term($request);
        if ($search === '') {
            return response()->json([]);
        }
        $like = Search::like($search);
        $category = $request->string('category')->toString();

        $posts = BlogPost::query()
            ->whereNotNull('published_at')
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('excerpt', 'like', $like))
            ->latest('published_at')
            ->limit(8)
            ->get()
            ->map(fn (BlogPost $post) => [
                'name' => $post->title,
                'detail' => $post->category,
                'aside' => $post->readingMinutes().' min',
                'url' => route('blog.show', $post),
            ]);

        return response()->json($posts);
    }

    public function show(BlogPost $post): View
    {
        abort_if($post->published_at === null, 404);
        $post->load('author');

        return view('blog.show', compact('post'));
    }
}
