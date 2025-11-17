@extends('layouts.app')

@section('title', 'Blog Categories | Explore Topics & Interests - BlogSphere')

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
                            <span class="text-primary font-medium">Categories</span>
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
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6">Explore Categories</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">Browse our content by topics and find exactly what you're looking for</p>
                
                <!-- Quick Stats -->
                <div class="flex flex-wrap justify-center gap-6 mt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $totalCategories }}</div>
                        <div class="text-sm opacity-80">Categories</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $totalPosts }}</div>
                        <div class="text-sm opacity-80">Articles</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ $totalAuthors }}</div>
                        <div class="text-sm opacity-80">Writers</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <!-- Search and Filter -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 space-y-4 md:space-y-0">
                <div>
                    <h2 class="text-3xl font-serif font-bold text-dark mb-2">All Categories</h2>
                    <p class="text-gray-600">Browse through our comprehensive content categories</p>
                </div>
                <div class="flex space-x-4">
                    <div class="relative">
                        <input type="text" placeholder="Search categories..." 
                               class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors w-64">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        <option>Sort by: Popular</option>
                        <option>Sort by: Newest</option>
                        <option>Sort by: Alphabetical</option>
                    </select>
                </div>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($categories as $category)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group" itemscope itemtype="https://schema.org/ArticleCategory">
                    <div class="h-40 bg-gradient-to-r from-blue-500 to-purple-600 relative overflow-hidden" style="background: linear-gradient(to right, {{ $category->color }}99, {{ $category->color }});">
                        <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-opacity"></div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-tag text-white text-3xl mb-2"></i>
                            <h3 class="text-xl font-bold text-white" itemprop="name">{{ $category->name }}</h3>
                        </div>
                        <div class="absolute top-4 right-4 bg-white bg-opacity-20 rounded-full px-3 py-1">
                            <span class="text-white font-bold text-sm" itemprop="numberOfItems">{{ $category->posts_count }} Articles</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4" itemprop="description">
                            {{ $category->description ?? 'Explore articles in this category' }}
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-1">
                                @foreach($category->posts->take(3)->pluck('title') as $postTitle)
                                    @php
                                        $words = explode(' ', $postTitle);
                                        $tag = implode(' ', array_slice($words, 0, 2));
                                    @endphp
                                    <span class="bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded">{{ Str::limit($tag, 10) }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('categories.show', $category->slug) }}" class="text-primary font-medium hover:text-secondary transition-colors text-sm">
                                Explore <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Popular Articles Section -->
    <section class="py-12 md:py-16 bg-light">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Popular Across Categories</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Discover our most-read articles from different topics</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($popularPosts as $post)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">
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
                        <h3 class="text-lg font-bold mb-3 hover:text-primary transition-colors">
                            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($post->excerpt, 100) }}</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">{{ $post->created_at->format('M j, Y') }}</span>
                            <span class="text-primary font-medium">{{ $post->views_count }} reads</span>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Can't Find What You're Looking For?</h2>
                <p class="text-xl mb-8 opacity-90">Suggest new categories or topics you'd like us to cover</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('contact') }}" class="bg-accent text-dark font-bold px-6 py-3 rounded-lg hover:bg-yellow-500 transition-colors">Suggest a Topic</a>
                    <a href="{{ route('posts.index') }}" class="bg-white text-primary font-bold px-6 py-3 rounded-lg hover:bg-gray-100 transition-colors">Browse All Articles</a>
                </div>
            </div>
        </div>
    </section>
@endsection