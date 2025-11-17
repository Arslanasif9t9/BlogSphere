@extends('layouts.app')

@section('title', 'Blog Articles | Latest Posts & Insights - BlogSphere')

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
                            <span class="text-primary font-medium">Blog Articles</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6">Blog Articles</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">Discover our latest insights, guides, and stories across various topics</p>
                
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <form action="{{ route('posts.index') }}" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Search articles..." 
                               value="{{ request('search') }}"
                               class="w-full px-6 py-4 rounded-lg text-dark focus:outline-none focus:ring-2 focus:ring-accent">
                        <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-accent text-dark p-2 rounded-lg hover:bg-yellow-500 transition-colors">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Categories -->
                    <div class="bg-light rounded-xl p-6 mb-8">
                        <h3 class="text-xl font-bold mb-4 text-dark">Categories</h3>
                        <ul class="space-y-3">
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route('categories.show', $category->slug) }}" class="flex justify-between items-center text-gray-600 hover:text-primary transition-colors">
                                    <span>{{ $category->name }}</span>
                                    <span class="bg-primary text-white text-xs px-2 py-1 rounded-full">{{ $category->posts_count }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Popular Posts -->
                    <div class="bg-light rounded-xl p-6 mb-8">
                        <h3 class="text-xl font-bold mb-4 text-dark">Popular Posts</h3>
                        <div class="space-y-4">
                            @foreach($popularPosts as $post)
                            <div class="flex items-start space-x-3">
                                <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex-shrink-0 overflow-hidden">
                                    @if($post->featured_image)
                                    <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-medium text-sm hover:text-primary transition-colors">
                                        <a href="{{ route('posts.show', $post->slug) }}">{{ Str::limit($post->title, 50) }}</a>
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">{{ $post->created_at->format('M j, Y') }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="bg-gradient-to-br from-primary to-secondary text-white rounded-xl p-6">
                        <h3 class="text-xl font-bold mb-3">Newsletter</h3>
                        <p class="text-sm opacity-90 mb-4">Get the latest articles delivered to your inbox</p>
                        <form class="space-y-3">
                            <input type="email" placeholder="Your email" 
                                   class="w-full px-3 py-2 rounded text-dark text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                            <button type="submit" class="w-full bg-accent text-dark font-medium py-2 rounded hover:bg-yellow-500 transition-colors text-sm">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Articles Grid -->
                <div class="lg:col-span-3">
                    <!-- Filter Bar -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 space-y-4 md:space-y-0">
                        <div>
                            <h2 class="text-2xl font-bold text-dark">Latest Articles</h2>
                            <p class="text-gray-600">Showing {{ $posts->firstItem() }} - {{ $posts->lastItem() }} of {{ $posts->total() }} articles</p>
                        </div>
                        <div class="flex space-x-4">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                                <option>Sort by: Newest</option>
                                <option>Sort by: Popular</option>
                                <option>Sort by: Trending</option>
                            </select>
                            <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                                <button class="px-3 py-2 bg-white border-r border-gray-300 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="px-3 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Articles Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($posts as $post)
                        <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow" itemscope itemtype="https://schema.org/BlogPosting">
                            <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500 relative">
                                @if($post->featured_image)
                                <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                @endif
                                @if($post->categories->first())
                                <span class="absolute top-4 left-4 bg-accent text-dark font-bold px-3 py-1 rounded-full text-xs uppercase">
                                    {{ $post->categories->first()->name }}
                                </span>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex items-center text-gray-500 text-sm mb-3">
                                    <time datetime="{{ $post->created_at->format('Y-m-d') }}" itemprop="datePublished">
                                        {{ $post->created_at->format('M j, Y') }}
                                    </time>
                                    <span class="mx-2">•</span>
                                    <span itemprop="timeRequired">{{ $post->reading_time }} min read</span>
                                </div>
                                <h3 class="text-xl font-bold mb-3 hover:text-primary transition-colors" itemprop="headline">
                                    <a href="{{ route('posts.show', $post->slug) }}" itemprop="url">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-600 mb-4" itemprop="description">{{ Str::limit($post->excerpt, 120) }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                        <div class="w-8 h-8 bg-gray-300 rounded-full mr-2"></div>
                                        <span class="text-sm font-medium" itemprop="name">{{ $post->author->display_name ?? 'Admin' }}</span>
                                    </div>
                                    <a href="{{ route('posts.show', $post->slug) }}" class="text-primary font-medium hover:text-secondary transition-colors text-sm">Read More</a>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center items-center space-x-2 mt-12">
                        {{ $posts->links('vendor.pagination.tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Never Miss an Article</h2>
                <p class="text-xl mb-8 opacity-90">Subscribe to our newsletter and get the latest posts delivered to your inbox</p>
                
                <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                    <input type="email" placeholder="Your email address" 
                           class="flex-grow px-4 py-3 rounded-lg text-dark focus:outline-none focus:ring-2 focus:ring-accent">
                    <button type="submit" class="bg-accent text-dark font-bold px-6 py-3 rounded-lg hover:bg-yellow-500 transition-colors whitespace-nowrap">
                        Subscribe Now
                    </button>
                </form>
                
                <p class="text-sm mt-4 opacity-80">No spam ever. Unsubscribe at any time.</p>
            </div>
        </div>
    </section>
@endsection