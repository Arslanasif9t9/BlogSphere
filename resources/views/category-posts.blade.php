@extends('layouts.app')

@section('title', $category->name . ' | BlogSphere')

@section('content')
    <!-- Breadcrumb -->
    <section class="bg-white py-4 border-b">
        <div class="container mx-auto px-4">
            <nav class="flex text-sm" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                            <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-primary transition-colors">Categories</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                            <span class="text-primary font-medium">{{ $category->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Category Header -->
    <section class="py-12 md:py-16 text-white" style="background: linear-gradient(to right, {{ $category->color }}99, {{ $category->color }});">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6">{{ $category->name }}</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">{{ $category->description }}</p>
                <div class="bg-white bg-opacity-20 rounded-full px-6 py-2 inline-block">
                    <span class="font-bold text-lg">{{ $posts->total() }} Articles</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Posts Grid -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500 relative">
                        @if($post->featured_image)
                        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-gray-500 text-sm mb-3">
                            <span>{{ $post->created_at->format('M j, Y') }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $post->reading_time }} min read</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3 hover:text-primary transition-colors">
                            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 120) }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-300 rounded-full mr-2"></div>
                                <span class="text-sm font-medium">{{ $post->author->display_name ?? 'Admin' }}</span>
                            </div>
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-primary font-medium hover:text-secondary transition-colors text-sm">Read More</a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
            <div class="flex justify-center items-center space-x-2 mt-12">
                {{ $posts->links('vendor.pagination.tailwind') }}
            </div>
            @endif
        </div>
    </section>
@endsection