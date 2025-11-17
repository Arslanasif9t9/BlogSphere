@extends('layouts.app')

@section('title', 'BlogSphere | Your Gateway to Knowledge and Inspiration')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary to-secondary text-white py-16 md:py-24">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6">Discover, Learn, and Grow</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">Your ultimate destination for insightful articles, tips, and guides that inspire and inform.</p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('posts.index') }}" class="bg-accent text-dark font-bold px-6 py-3 rounded-lg hover:bg-yellow-500 transition-colors">Explore Articles</a>
                    <a href="#" class="bg-white text-primary font-bold px-6 py-3 rounded-lg hover:bg-gray-100 transition-colors">Join Our Community</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts Section -->
    <section class="py-12 md:py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Featured Articles</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Handpicked selection of our most popular and insightful articles</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredPosts as $post)
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500 relative">
                        @if($post->featured_image)
                        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        @endif
                        <span class="absolute top-4 left-4 bg-accent text-dark font-bold px-3 py-1 rounded-full text-sm">Featured</span>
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
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-primary font-medium hover:text-secondary transition-colors">Read More</a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            
            <div class="text-center mt-10">
                <a href="{{ route('posts.index') }}" class="inline-block bg-primary text-white font-bold px-6 py-3 rounded-lg hover:bg-secondary transition-colors">View All Articles</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Explore Categories</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Find content that matches your interests</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="bg-light rounded-xl p-6 text-center hover:shadow-lg transition-shadow group">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-secondary transition-colors" style="background-color: {{ $category->color }}">
                        <i class="fas fa-tag text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2 group-hover:text-primary transition-colors">{{ $category->name }}</h3>
                    <p class="text-gray-600 text-sm">{{ $category->posts_count }} Articles</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Recent Articles Section -->
    <section class="py-12 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-2">Latest Articles</h2>
                    <p class="text-lg text-gray-600">Fresh content published regularly</p>
                </div>
                <a href="{{ route('posts.index') }}" class="hidden md:inline-block text-primary font-bold hover:text-secondary transition-colors">View All <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($recentPosts as $post)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500">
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
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 100) }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-300 rounded-full mr-2"></div>
                                <span class="text-sm font-medium">{{ $post->author->display_name ?? 'Admin' }}</span>
                            </div>
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-primary font-medium hover:text-secondary transition-colors">Read More</a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            
            <div class="text-center mt-10 md:hidden">
                <a href="{{ route('posts.index') }}" class="inline-block bg-primary text-white font-bold px-6 py-3 rounded-lg hover:bg-secondary transition-colors">View All Articles</a>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Stay Updated</h2>
                <p class="text-xl mb-8 opacity-90">Subscribe to our newsletter and never miss a new article or update.</p>
                
                <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                    <input type="email" placeholder="Your email address" class="flex-grow px-4 py-3 rounded-lg text-dark focus:outline-none focus:ring-2 focus:ring-accent">
                    <button type="submit" class="bg-accent text-dark font-bold px-6 py-3 rounded-lg hover:bg-yellow-500 transition-colors whitespace-nowrap">Subscribe Now</button>
                </form>
                
                <p class="text-sm mt-4 opacity-80">We respect your privacy. Unsubscribe at any time.</p>
            </div>
        </div>
    </section>
@endsection