<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Your ultimate destination for insightful articles, tips, and guides">
    <meta name="keywords" content="blog, articles, writing, tips, guides">
    <meta name="author" content="BlogSphere">
    <title>@yield('title', 'BlogSphere | Your Gateway to Knowledge and Inspiration')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#1E40AF',
                        accent: '#F59E0B',
                        dark: '#1F2937',
                        light: '#F9FAFB'
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-light font-sans text-dark">
    <!-- Header Section -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <i class="fas fa-pen-nib text-2xl text-primary"></i>
                        <span class="text-xl font-bold text-dark">BlogSphere</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-dark hover:text-primary font-medium transition-colors">Home</a>
                    <a href="{{ route('blog') }}" class="text-dark hover:text-primary font-medium transition-colors">Blog</a>
                    <a href="{{ route('categories.index') }}" class="text-dark hover:text-primary font-medium transition-colors">Categories</a>
                    <a href="{{ route('about') }}" class="text-dark hover:text-primary font-medium transition-colors">About</a>
                    <a href="{{ route('contact') }}" class="text-dark hover:text-primary font-medium transition-colors">Contact</a>
                </nav>
                
                <!-- Search and Auth -->
                <div class="flex items-center space-x-4">
                    <button class="text-dark hover:text-primary transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="#" class="hidden md:inline-block bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors">Subscribe</a>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden text-dark">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-gray-200">
                <div class="flex flex-col space-y-3 mt-4">
                    <a href="{{ route('home') }}" class="text-dark hover:text-primary font-medium transition-colors">Home</a>
                    <a href="{{ route('categories.index') }}" class="text-dark hover:text-primary font-medium transition-colors">Categories</a>
                    <a href="{{ route('about') }}" class="text-dark hover:text-primary font-medium transition-colors">About</a>
                    <a href="{{ route('contact') }}" class="text-dark hover:text-primary font-medium transition-colors">Contact</a>
                    <a href="#" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors text-center">Subscribe</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand Column -->
                <div class="md:col-span-1">
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-pen-nib text-2xl text-primary"></i>
                        <span class="text-xl font-bold">BlogSphere</span>
                    </div>
                    <p class="text-gray-400 mb-6">Your gateway to knowledge, inspiration, and community through quality content.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('categories.index') }}" class="text-gray-400 hover:text-white transition-colors">Categories</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Categories</h3>
                    <ul class="space-y-2">
                        @foreach($categories ?? [] as $category)
                        <li>
                            <a href="{{ route('categories.show', $category->slug) }}" class="text-gray-400 hover:text-white transition-colors">
                                {{ $category->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Legal -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Legal</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Cookie Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Disclaimer</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2023 BlogSphere. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>