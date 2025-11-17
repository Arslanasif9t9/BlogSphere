<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BlogSphere Admin</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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
                        'sans': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Mobile Menu Button -->
    <button id="mobileMenuButton" class="md:hidden fixed top-4 left-4 z-50 bg-primary text-white p-2 rounded-lg">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-dark text-white">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-700">
            <div class="flex items-center space-x-2">
                <i class="fas fa-pen-nib text-2xl text-primary"></i>
                <span class="text-xl font-bold">BlogSphere</span>
            </div>
            <p class="text-gray-400 text-sm mt-1">Admin Panel</p>
        </div>

        <!-- Navigation -->
        <nav class="p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 bg-primary rounded-lg text-white">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('posts.index') }}" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-newspaper w-5"></i>
                <span>Posts</span>
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-tags w-5"></i>
                <span>Categories</span>
            </a>
            <a href="{{ url('/') }}" target="_blank" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-external-link-alt w-5"></i>
                <span>View Site</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-red-600 rounded-lg transition-colors w-full text-left">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>

        <!-- Quick Stats in Sidebar -->
        <div class="p-4 border-t border-gray-700">
            <div class="text-sm text-gray-400 mb-2">Quick Stats</div>
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Total Posts:</span>
                    <span class="font-bold text-primary">{{ $stats['total_posts'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Categories:</span>
                    <span class="font-bold text-green-400">{{ $stats['total_categories'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Last Post:</span>
                    <span class="text-xs text-gray-400">{{ $stats['last_post'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="md:ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-dark">Dashboard</h1>
                        <p class="text-gray-600">Welcome back, {{ Auth::user()->display_name }}!</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i>
                            <span id="currentDate"></span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">
            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Create New Post</h3>
                            <p class="text-gray-600 text-sm mt-1">Write a new blog article</p>
                        </div>
                        <div class="w-12 h-12 bg-primary bg-opacity-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-plus text-primary text-xl"></i>
                        </div>
                    </div>
                    <a href="{{ route('posts.create') }}" class="block w-full mt-4 bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition-colors text-center">
                        Create Post
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Manage Categories</h3>
                            <p class="text-gray-600 text-sm mt-1">Organize your content</p>
                        </div>
                        <div class="w-12 h-12 bg-green-500 bg-opacity-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-tags text-green-500 text-xl"></i>
                        </div>
                    </div>
                    <a href="{{ route('categories.index') }}" class="block w-full mt-4 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-center">
                        Manage Categories
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">View Website</h3>
                            <p class="text-gray-600 text-sm mt-1">See how it looks to visitors</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-500 bg-opacity-10 rounded-full flex items-center justify-center">
                            <i class="fas fa-external-link-alt text-purple-500 text-xl"></i>
                        </div>
                    </div>
                    <a href="{{ url('/') }}" target="_blank" class="block w-full mt-4 bg-purple-500 text-white py-2 px-4 rounded-lg hover:bg-purple-600 transition-colors text-center">
                        Visit Site
                    </a>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500 bg-opacity-10 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-newspaper text-blue-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Total Posts</p>
                            <p class="text-2xl font-bold text-dark">{{ $stats['total_posts'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-500 bg-opacity-10 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-tags text-green-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Categories</p>
                            <p class="text-2xl font-bold text-dark">{{ $stats['total_categories'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-500 bg-opacity-10 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-eye text-yellow-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Published</p>
                            <p class="text-2xl font-bold text-dark">{{ $stats['published_posts'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gray-500 bg-opacity-10 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-edit text-gray-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Drafts</p>
                            <p class="text-2xl font-bold text-dark">{{ $stats['draft_posts'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity & Quick Posts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Posts -->
                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-dark">Recent Posts</h2>
                        <a href="{{ route('posts.index') }}" class="text-primary hover:text-secondary text-sm font-medium">View All</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recent_posts as $post)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <h4 class="font-medium text-dark">{{ $post->title }}</h4>
                                <p class="text-gray-500 text-sm">
                                    {{ $post->category_name }} • {{ $post->created_at->format('F j, Y') }}
                                </p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('posts.edit', $post->id) }}" class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4 text-gray-500">
                            <i class="fas fa-newspaper text-3xl mb-2"></i>
                            <p>No posts yet</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Draft -->
                <div class="bg-white rounded-xl shadow-sm p-6 border">
                    <h2 class="text-xl font-bold text-dark mb-6">Quick Draft</h2>
                    <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" 
                                   name="title"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Enter post title"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                            <textarea 
                                name="content"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                rows="4"
                                placeholder="Start writing your post..."
                                required></textarea>
                        </div>
                        <div class="flex space-x-3">
                            <button type="submit" name="status" value="draft" class="flex-1 bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition-colors">
                                Save Draft
                            </button>
                            <button type="submit" name="status" value="published" class="flex-1 bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition-colors">
                                Publish
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 max-w-sm mx-4">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sign-out-alt text-red-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-dark mb-2">Logout Confirmation</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to logout?</p>
                <div class="flex space-x-3">
                    <button id="cancelLogout" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('mobile-open');
        });

        // Set current date
        const currentDate = new Date().toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        document.getElementById('currentDate').textContent = currentDate;

        // Logout functionality
        document.getElementById('logoutBtn')?.addEventListener('click', function() {
            document.getElementById('logoutModal').classList.remove('hidden');
        });

        document.getElementById('cancelLogout')?.addEventListener('click', function() {
            document.getElementById('logoutModal').classList.add('hidden');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 768) {
                    document.querySelector('.sidebar').classList.remove('mobile-open');
                }
            });
        });

        // Close modal when clicking outside
        document.getElementById('logoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });
    </script>
</body>
</html>