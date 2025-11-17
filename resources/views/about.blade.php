@extends('layouts.app')

@section('title', 'About BlogSphere - Our Story, Mission & Team | Your Trusted Blogging Platform')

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
                            <span class="text-primary font-medium">About Us</span>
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
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6">Our Story</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">Building a community of passionate readers and writers since 2020</p>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-6">Our Mission & Vision</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        At BlogSphere, we believe in the power of words to educate, inspire, and connect people across the globe. Our mission is to create a platform where quality content thrives and diverse voices are heard.
                    </p>
                    <p class="text-lg text-gray-600 mb-6">
                        Founded in 2020, we've grown from a small team of passionate writers to a community of hundreds of contributors and thousands of daily readers. Our vision is to become the most trusted source of insightful content across multiple categories.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="bg-light rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-primary mb-2">{{ $totalPosts }}+</div>
                            <div class="text-gray-600">Published Articles</div>
                        </div>
                        <div class="bg-light rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-primary mb-2">{{ $totalUsers }}+</div>
                            <div class="text-gray-600">Team Members</div>
                        </div>
                        <div class="bg-light rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-primary mb-2">{{ $totalCategories }}+</div>
                            <div class="text-gray-600">Categories</div>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8">
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-primary rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-bullseye text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Our Mission</h3>
                                <p class="text-gray-600">To deliver high-quality, valuable content that educates, entertains, and empowers our readers while providing a platform for diverse voices.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-accent rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-eye text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Our Vision</h3>
                                <p class="text-gray-600">To become the world's most trusted and comprehensive source of blog content across all major categories and interests.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-green-500 rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-heart text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Our Values</h3>
                                <p class="text-gray-600">Quality, authenticity, diversity, and continuous improvement guide everything we do at BlogSphere.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-12 md:py-16 bg-light">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Meet Our Team</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">The passionate individuals behind BlogSphere's success</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($teamMembers as $member)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-64 bg-gradient-to-r from-{{ $member['color'] }}-400 to-{{ $member['color'] }}-500 relative flex items-center justify-center">
                        <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-4xl text-{{ $member['color'] }}-500"></i>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold mb-1">{{ $member['name'] }}</h3>
                        <p class="text-primary font-medium mb-4">{{ $member['position'] }}</p>
                        <p class="text-gray-600 mb-4">{{ $member['bio'] }}</p>
                        <div class="flex justify-center space-x-3">
                            @if(in_array('twitter', $member['social']))
                            <a href="#" class="text-gray-400 hover:text-primary transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            @endif
                            @if(in_array('linkedin', $member['social']))
                            <a href="#" class="text-gray-400 hover:text-primary transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            @endif
                            @if(in_array('email', $member['social']))
                            <a href="#" class="text-gray-400 hover:text-primary transition-colors">
                                <i class="fas fa-envelope"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Our Core Values</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">The principles that guide everything we do at BlogSphere</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($coreValues as $value)
                <div class="text-center p-6 rounded-xl bg-light hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-{{ $value['color'] }} rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-{{ $value['icon'] }} text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">{{ $value['title'] }}</h3>
                    <p class="text-gray-600">{{ $value['description'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Join Our Community</h2>
                <p class="text-xl mb-8 opacity-90">Become part of our growing family of readers and contributors</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('posts.index') }}" class="bg-accent text-dark font-bold px-6 py-3 rounded-lg hover:bg-yellow-500 transition-colors">Start Reading</a>
                    <a href="{{ route('contact') }}" class="bg-white text-primary font-bold px-6 py-3 rounded-lg hover:bg-gray-100 transition-colors">Become a Writer</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-12 md:py-16 bg-light">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Frequently Asked Questions</h2>
                    <p class="text-lg text-gray-600">Get answers to common questions about BlogSphere</p>
                </div>
                
                <div class="space-y-6">
                    @foreach($faqs as $faq)
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-bold mb-3 flex items-center">
                            <i class="fas fa-question-circle text-primary mr-3"></i>
                            {{ $faq['question'] }}
                        </h3>
                        <p class="text-gray-600">{{ $faq['answer'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection