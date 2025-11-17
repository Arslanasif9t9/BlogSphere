@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title . ' | BlogSphere')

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
                            <a href="{{ route('posts.index') }}" class="text-gray-500 hover:text-primary transition-colors">Blog</a>
                        </div>
                    </li>
                    @if($post->categories->first())
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                            <a href="{{ route('categories.show', $post->categories->first()->slug) }}" class="text-gray-500 hover:text-primary transition-colors">
                                {{ $post->categories->first()->name }}
                            </a>
                        </div>
                    </li>
                    @endif
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                            <span class="text-primary font-medium">Current Article</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Article Content -->
    <article class="py-8 md:py-12 bg-white" itemscope itemtype="https://schema.org/BlogPosting">
        <div class="container mx-auto px-4 max-w-4xl">
            <!-- Article Header -->
            <header class="mb-8 text-center">
                @if($post->categories->first())
                <div class="mb-4">
                    <a href="{{ route('categories.show', $post->categories->first()->slug) }}" class="inline-block bg-primary text-white px-4 py-1 rounded-full text-sm font-medium hover:bg-secondary transition-colors">
                        {{ strtoupper($post->categories->first()->name) }}
                    </a>
                </div>
                @endif
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-dark mb-6 leading-tight" itemprop="headline">
                    {{ $post->title }}
                </h1>
                
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-8 text-gray-600 mb-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-300 rounded-full mr-3"></div>
                        <div>
                            <p class="font-medium text-dark" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                <span itemprop="name">{{ $post->author->display_name ?? 'Admin' }}</span>
                            </p>
                            <p class="text-sm">{{ $post->author->bio ?? 'Writer' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6 text-sm">
                        <time datetime="{{ date('Y-m-d', strtotime($post->published_at)) }}" itemprop="datePublished">
                            <i class="far fa-calendar mr-1"></i> {{ date('F j, Y', strtotime($post->published_at)) }}
                        </time>
                        <span itemprop="timeRequired">
                            <i class="far fa-clock mr-1"></i> {{ $post->reading_time }} min read
                        </span>
                        <span>
                            <i class="far fa-eye mr-1"></i> {{ $post->views_count }} views
                        </span>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            @if($post->featured_image)
            <div class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                <img src="{{ $post->featured_image }}" 
                     alt="{{ $post->title }}"
                     class="w-full h-64 md:h-96 object-cover"
                     itemprop="image">
            </div>
            @endif

            <!-- Article Content -->
            <div class="prose prose-lg max-w-none" itemprop="articleBody">
                <!-- Excerpt/Introduction -->
                @if($post->excerpt)
                <div class="bg-blue-50 border-l-4 border-primary p-6 rounded-r-lg mb-8">
                    <p class="text-lg text-gray-700 italic m-0">
                        {{ $post->excerpt }}
                    </p>
                </div>
                @endif

                <!-- Main Content -->
                {!! $post->content !!}

                <!-- Call to Action -->
                <div class="bg-gradient-to-r from-primary to-secondary text-white p-6 rounded-2xl mt-12">
                    <h3 class="text-xl font-bold mb-3">Enjoyed This Article?</h3>
                    <p class="mb-4 opacity-90">Subscribe to our newsletter for more insights and updates.</p>
                    <button class="bg-accent text-dark font-bold px-6 py-2 rounded-lg hover:bg-yellow-500 transition-colors">
                        Subscribe Now
                    </button>
                </div>
            </div>

            <!-- Article Footer -->
            <footer class="mt-12 pt-8 border-t border-gray-200">
                <!-- Tags -->
                @if($post->tags->count() > 0)
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach($post->tags as $tag)
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">{{ $tag->name }}</span>
                    @endforeach
                </div>
                @endif

                <!-- Share Buttons -->
                <div class="flex items-center justify-between py-6 border-t border-b border-gray-200">
                    <span class="text-gray-700 font-medium">Share this article:</span>
                    <div class="flex space-x-4">
                        <button class="text-blue-600 hover:text-blue-800 transition-colors share-button" data-platform="twitter">
                            <i class="fab fa-twitter text-xl"></i>
                        </button>
                        <button class="text-blue-800 hover:text-blue-900 transition-colors share-button" data-platform="facebook">
                            <i class="fab fa-facebook text-xl"></i>
                        </button>
                        <button class="text-blue-700 hover:text-blue-900 transition-colors share-button" data-platform="linkedin">
                            <i class="fab fa-linkedin text-xl"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800 transition-colors share-button" data-platform="pinterest">
                            <i class="fab fa-pinterest text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Author Bio -->
                <div class="mt-8 p-6 bg-gray-50 rounded-2xl">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gray-300 rounded-full flex-shrink-0"></div>
                        <div>
                            <h4 class="text-lg font-bold text-dark mb-2">About {{ $post->author->display_name ?? 'Admin' }}</h4>
                            <p class="text-gray-600 mb-3">
                                {{ $post->author->bio ?? 'Experienced writer and content creator.' }}
                            </p>
                            <div class="flex space-x-4">
                                <a href="#" class="text-primary hover:text-secondary transition-colors text-sm font-medium">
                                    <i class="fab fa-twitter mr-1"></i> Follow
                                </a>
                                <a href="#" class="text-primary hover:text-secondary transition-colors text-sm font-medium">
                                    <i class="fas fa-envelope mr-1"></i> Contact
                                </a>
                                <a href="{{ route('posts.index') }}" class="text-primary hover:text-secondary transition-colors text-sm font-medium">
                                    More Articles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </article>

    <!-- Related Articles -->
    <section class="py-12 bg-light">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-serif font-bold text-dark text-center mb-12">You Might Also Like</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500">
                        @if($relatedPost->featured_image)
                        <img src="{{ $relatedPost->featured_image }}" alt="{{ $relatedPost->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-gray-500 text-sm mb-3">
                            <span>{{ date('M j, Y', strtotime($relatedPost->published_at)) }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $relatedPost->reading_time }} min read</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3 hover:text-primary transition-colors">
                            <a href="{{ route('posts.show', $relatedPost->slug) }}">{{ $relatedPost->title }}</a>
                        </h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($relatedPost->excerpt, 100) }}</p>
                        <a href="{{ route('posts.show', $relatedPost->slug) }}" class="text-primary font-medium hover:text-secondary transition-colors text-sm">Read More</a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-12 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Enjoyed This Article?</h2>
                <p class="text-xl mb-8 opacity-90">Subscribe to our newsletter and never miss our latest insights and updates.</p>
                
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

@push('scripts')
<script>
    // Mobile Menu Toggle
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });

    // Share functionality
    document.querySelectorAll('.share-button').forEach(button => {
        button.addEventListener('click', function() {
            const platform = this.dataset.platform;
            let shareUrl = '';
            const currentUrl = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);

            switch(platform) {
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=${title}`;
                    break;
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
                    break;
                case 'linkedin':
                    shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${currentUrl}`;
                    break;
                case 'pinterest':
                    shareUrl = `https://pinterest.com/pin/create/button/?url=${currentUrl}&description=${title}`;
                    break;
            }

            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        });
    });
</script>
@endpush