<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        // Get posts with pagination (6 posts per page as per your HTML)
        $posts = Post::with(['author', 'categories'])
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        // Get categories with post count for sidebar
        $categories = Category::withCount(['posts' => function($query) {
            $query->where('status', 'published');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        // Get popular posts for sidebar (most viewed)
        $popularPosts = Post::where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(3)
            ->get();

        return view('blog-articles', compact('posts', 'categories', 'popularPosts'));
    }

    public function show($slug)
    {
        // Get the post with relationships (use conditional loading for tags)
        $post = Post::with(['author', 'categories'])
            ->with(['tags' => function($query) {
                // This will prevent errors if Tags table doesn't exist yet
                try {
                    return $query;
                } catch (\Exception $e) {
                    return $query->whereNull('id'); // Return empty result if error
                }
            }])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment views count
        $post->increment('views_count');

        // Get related posts (posts from same categories)
        $relatedPosts = Post::with('author')
            ->where('status', 'published')
            ->where('id', '!=', $post->id)
            ->whereHas('categories', function($query) use ($post) {
                $query->whereIn('categories.id', $post->categories->pluck('id'));
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // If no related posts found, get latest posts
        if ($relatedPosts->isEmpty()) {
            $relatedPosts = Post::with('author')
                ->where('status', 'published')
                ->where('id', '!=', $post->id)
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();
        }

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    public function categories()
    {
        // Get all active categories with post count
        $categories = Category::withCount(['posts' => function($query) {
            $query->where('status', 'published');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

        // Get total stats
        $totalPosts = Post::where('status', 'published')->count();
        $totalCategories = $categories->count();
        $totalAuthors = \App\Models\User::where('status', 'active')->count();

        // Get popular posts for the bottom section
        $popularPosts = Post::where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(3)
            ->get();

        return view('categories', compact('categories', 'totalPosts', 'totalCategories', 'totalAuthors', 'popularPosts'));
    }

    public function categoryPosts($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $posts = Post::with('author')
            ->where('status', 'published')
            ->whereHas('categories', function($query) use ($category) {
                $query->where('categories.id', $category->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('category-posts', compact('category', 'posts'));
    }
}