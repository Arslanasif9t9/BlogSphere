<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    //
    public function isLoggedIn() {
        return Session::has('user_id') && Session::has('username');
    }


    public function showLoginForm () {
        return view('admin/login');
    }

    public function login(Request $request) {
        $user = User::where('username', $request->username)->first();

        if ($user) {
            if (Hash::check($request->password, $user->password)) {

                // Store user data in session
                Session::put('user_id', $user->id);
                Session::put('username', $user->username);

                return response()->json([
                    'success' => true,
                    'message' => 'Login Successful',
                    'redirect' => '/admin/dashboard'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Password',
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'User Not Found',
            ]);
        }

    }

    public function dashboard() {
        if (!$this->isLoggedIn()) {
            return redirect('/admin/login')->with('error', 'Please log in first.');
        }

        try {
            $userId = Session::get('user_id');
            
            // Get user data
            $user = DB::table('users')->where('id', $userId)->first();
            
            if (!$user) {
                Session::flush();
                return redirect('/admin/login')->with('error', 'User not found.');
            }

            // Get statistics
            $stats = [
                'total_posts' => DB::table('posts')->count(),
                'total_categories' => DB::table('categories')->count(),
                'published_posts' => DB::table('posts')->where('status', 'published')->count(),
                'draft_posts' => DB::table('posts')->where('status', 'draft')->count(),
                'last_post' => DB::table('posts')
                    ->orderBy('created_at', 'desc')
                    ->value('created_at') ? 
                    \Carbon\Carbon::parse(DB::table('posts')->orderBy('created_at', 'desc')->value('created_at'))->format('M j, Y') : 
                    'No posts yet'
            ];
            // dd($stats);

            // Get recent posts with category information
            $recent_posts = DB::table('posts')
                ->leftJoin('post_categories', 'posts.id', '=', 'post_categories.post_id')
                ->leftJoin('categories', 'post_categories.category_id', '=', 'categories.id')
                ->select('posts.*', 'categories.name as category_name')
                ->orderBy('posts.created_at', 'desc')
                ->limit(5)
                ->get();


            return view('admin/dashboard', [
                'user' => $user,
                'stats' => $stats,
                'recent_posts' => $recent_posts
            ]);

        } catch (\Exception $e) {
            // return redirect('/admin/login')->with('error', 'Error loading dashboard: ' . $e->getMessage());
        }
    }

    public function categories() {
        if (!$this->isLoggedIn()) {
            return redirect('/admin/login')->with('error', 'Please log in first.');
        }

        try {
            // Get categories from database
            $categories = DB::table('categories')
                ->where('is_active', 1)
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get();

            return view('admin/category', ['categories' => $categories]);
        } catch (\Exception $e) {
        }
    }

    public function posts() {
        if (!$this->isLoggedIn()) {
            return redirect('/admin/login')->with('error', 'Please log in first.');
        }

        try {
            // Get categories for the dropdown
            $categories = DB::table('categories')
                ->where('is_active', 1)
                ->orderBy('name', 'asc')
                ->get();

            return view('admin/post', ['categories' => $categories]);
        } catch (\Exception $e) {
            return redirect('/admin/dashboard')->with('error', 'Error loading posts: ' . $e->getMessage());
        }
    }
}
