<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Show paginated list of posts (homepage).
     */
    public function index()
    {
        $query = Post::with('category')
            ->select('id', 'title', 'thumbnail', 'category_id', 'created_at')
            ->latest();

        // Handle search
        if (request('search')) {
            $searchTerm = request('search');
            $query->where('title', 'like', "%{$searchTerm}%");
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('home', compact('posts'));
    }

    /**
     * Show single post by id.
     */
    public function show($id)
    {
        $post = Post::with('category')->findOrFail($id);

        // Generate meta description from content
        $metaDescription = \Str::limit(strip_tags($post->content), 160);

        return view('posts.show', compact('post', 'metaDescription'));
    }
}
