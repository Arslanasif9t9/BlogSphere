<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // Get stats from database
        $totalPosts = \App\Models\Post::where('status', 'published')->count();
        $totalUsers = \App\Models\User::where('status', 'active')->count();
        $totalCategories = \App\Models\Category::where('is_active', true)->count();

        // Team members data
        $teamMembers = [
            [
                'name' => 'Sarah Johnson',
                'position' => 'Founder & Editor-in-Chief',
                'bio' => 'With over 10 years of experience in digital publishing, Sarah leads our editorial vision and content strategy.',
                'social' => ['twitter', 'linkedin', 'email'],
                'color' => 'blue'
            ],
            [
                'name' => 'Michael Chen',
                'position' => 'Content Director',
                'bio' => 'Michael oversees our team of writers and ensures every article meets our high standards for quality and accuracy.',
                'social' => ['twitter', 'linkedin', 'email'],
                'color' => 'green'
            ],
            [
                'name' => 'Emily Rodriguez',
                'position' => 'SEO & Growth Manager',
                'bio' => 'Emily specializes in search engine optimization and digital marketing strategies to grow our audience reach.',
                'social' => ['twitter', 'linkedin', 'email'],
                'color' => 'purple'
            ]
        ];

        // Core values
        $coreValues = [
            [
                'title' => 'Quality Content',
                'description' => 'We prioritize well-researched, accurate, and valuable content that serves our readers\' needs.',
                'icon' => 'star',
                'color' => 'primary'
            ],
            [
                'title' => 'Community First',
                'description' => 'Our readers and writers are at the heart of everything we do. We build together.',
                'icon' => 'users',
                'color' => 'green'
            ],
            [
                'title' => 'Innovation',
                'description' => 'We continuously evolve our platform and content strategies to stay ahead of trends.',
                'icon' => 'lightbulb',
                'color' => 'purple'
            ],
            [
                'title' => 'Trust & Transparency',
                'description' => 'We maintain the highest standards of integrity in our content and business practices.',
                'icon' => 'shield-alt',
                'color' => 'accent'
            ]
        ];

        // FAQ data
        $faqs = [
            [
                'question' => 'How often do you publish new content?',
                'answer' => 'We publish new articles daily across various categories. Our editorial calendar ensures a consistent flow of fresh, relevant content for our readers.'
            ],
            [
                'question' => 'Can I contribute to BlogSphere?',
                'answer' => 'Yes! We welcome contributions from qualified writers. Please visit our "Write for Us" page to learn about our submission guidelines and process.'
            ],
            [
                'question' => 'How do you ensure content quality?',
                'answer' => 'All content goes through a rigorous editorial process including fact-checking, proofreading, and SEO optimization before publication.'
            ],
            [
                'question' => 'Is BlogSphere free to read?',
                'answer' => 'Yes, all our content is completely free to access. We\'re supported through advertising and affiliate partnerships that don\'t compromise our editorial integrity.'
            ]
        ];

        return view('about', compact(
            'totalPosts',
            'totalUsers',
            'totalCategories',
            'teamMembers',
            'coreValues',
            'faqs'
        ));
    }
}