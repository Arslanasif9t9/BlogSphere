<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;

class AdminPostController extends Controller
{
    //
    // In PostController
    public function getPostsData(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $perPage = 10; // Posts per page
            
            $posts = DB::table('posts')
                ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
                ->select(
                    'posts.*',
                    'categories.name as category_name',
                    'categories.color as category_color'
                )
                ->orderBy('posts.updated_at', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'posts' => $posts->items(),
                'pagination' => [
                    'current_page' => $posts->currentPage(),
                    'last_page' => $posts->lastPage(),
                    'per_page' => $posts->perPage(),
                    'total' => $posts->total(),
                    'from' => $posts->firstItem(),
                    'to' => $posts->lastItem()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading posts: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:posts,slug',
                'excerpt' => 'nullable|string',
                'content' => 'required|string',
                'featured_image' => 'nullable|url',
                'status' => 'required|in:draft,published',
                'category_id' => 'required|exists:categories,id',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                // 'reading_time' => 'nullable|integer'
            ]);

            // Generate slug if not provided
            $slug = $validated['slug'] ?: Str::slug($validated['title']);
            
            // Calculate reading time if not provided
            // $readingTime = $validated['reading_time'] ?: $this->calculateReadingTime($validated['content']);

            $postId = DB::table('posts')->insertGetId([
                'title' => $validated['title'],
                'slug' => $slug,
                'excerpt' => $validated['excerpt'] ?? null,
                'content' => $validated['content'],
                'featured_image' => $validated['featured_image'] ?? null,
                'status' => $validated['status'],
                'category_id' => $validated['category_id'],
                'meta_title' => $validated['meta_title'] ?? $validated['title'],
                'meta_description' => $validated['meta_description'] ?? null,
                // 'reading_time' => $readingTime,
                'author_id' => Session::get('user_id'),
                'published_at' => $validated['status'] === 'published' ? now() : null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Post created successfully',
                'post' => DB::table('posts')
                    ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
                    ->select('posts.*', 'categories.name as category_name', 'categories.color as category_color')
                    ->where('posts.id', $postId)
                    ->first()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating post: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:posts,slug,' . $id,
                'excerpt' => 'nullable|string',
                'content' => 'required|string',
                'featured_image' => 'nullable|url',
                'status' => 'required|in:draft,published',
                'category_id' => 'required|exists:categories,id',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                // 'reading_time' => 'nullable|integer'
            ]);

            // Calculate reading time if not provided
            // $readingTime = $validated['reading_time'] ?: $this->calculateReadingTime($validated['content']);

            DB::table('posts')->where('id', $id)->update([
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'excerpt' => $validated['excerpt'] ?? null,
                'content' => $validated['content'],
                'featured_image' => $validated['featured_image'] ?? null,
                'status' => $validated['status'],
                'category_id' => $validated['category_id'],
                'meta_title' => $validated['meta_title'] ?? $validated['title'],
                'meta_description' => $validated['meta_description'] ?? null,
                // 'reading_time' => $readingTime,
                'published_at' => $validated['status'] === 'published' ? now() : DB::raw('published_at'),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Post updated successfully',
                'post' => DB::table('posts')
                    ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
                    ->select('posts.*', 'categories.name as category_name', 'categories.color as category_color')
                    ->where('posts.id', $id)
                    ->first()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating post: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('posts')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Post deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting post: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateReadingTime($content)
    {
        // Remove HTML tags and count words
        $text = strip_tags($content);
        $wordCount = str_word_count($text);
        
        // Average reading speed (words per minute)
        $wordsPerMinute = 200;
        
        // Calculate reading time
        $readingTime = ceil($wordCount / $wordsPerMinute);
        
        return max(1, $readingTime); // Minimum 1 minute
    }
}
