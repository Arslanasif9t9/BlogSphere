<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured posts (you can customize this logic)
        $featuredPosts = Post::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Get recent posts
        $recentPosts = Post::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Get categories with post count
        $categories = Category::withCount('posts')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('home', [
            'featuredPosts' => $featuredPosts,
            'recentPosts' => $recentPosts,
            'categories' => $categories
        ]);
    }
}