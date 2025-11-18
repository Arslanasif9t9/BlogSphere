<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts Management - BlogSphere Admin</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    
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
        .post-status-published {
            background-color: #10B981;
            color: white;
        }
        .post-status-draft {
            background-color: #6B7280;
            color: white;
        }
        .ql-editor {
            min-height: 400px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
        }
        .ql-editor h1, .ql-editor h2, .ql-editor h3 {
            margin-top: 1em;
            margin-bottom: 0.5em;
        }
        .ql-editor p {
            margin-bottom: 1em;
        }
        .ql-toolbar.ql-snow {
            border-top: 1px solid #d1d5db;
            border-left: 1px solid #d1d5db;
            border-right: 1px solid #d1d5db;
            border-bottom: none;
            border-radius: 8px 8px 0 0;
        }
        .ql-container.ql-snow {
            border: 1px solid #d1d5db;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- CSRF Token for AJAX requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('posts.index') }}" class="flex items-center space-x-3 p-3 bg-primary rounded-lg text-white">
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
    </div>

    <!-- Main Content -->
    <div class="md:ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-dark">Posts Management</h1>
                        <p class="text-gray-600">Create and manage your blog posts with rich text editor</p>
                    </div>
                    <button onclick="openCreateModal()" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>New Post</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">
            <!-- Filters and Search -->
            <div class="bg-white rounded-xl shadow-sm p-6 border mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                    <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
                        <div class="relative">
                            <input type="text" 
                                   id="searchPosts" 
                                   placeholder="Search posts..." 
                                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent w-64"
                                   oninput="filterPosts()">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" onchange="filterPosts()">
                            <option value="all">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                        <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" onchange="filterPosts()">
                            <option value="all">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="text-sm text-gray-500">
                        <span id="postCount">0</span> posts found
                    </div>
                </div>
            </div>

            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="flex justify-center items-center py-8 hidden">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
            </div>

            <!-- Posts Table -->
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="postsTable">
                            <!-- Posts will be populated here -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="bg-white px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Showing <span id="paginationFrom">0</span> to <span id="paginationTo">0</span> of <span id="paginationTotal">0</span> results
                        </div>
                        <div class="flex space-x-2" id="pagination">
                            <!-- Pagination buttons will be populated here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden text-center py-12">
                <i class="fas fa-newspaper text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No posts found</h3>
                <p class="text-gray-500 mb-4">Get started by creating your first blog post.</p>
                <button onclick="openCreateModal()" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors">
                    Create New Post
                </button>
            </div>
        </main>
    </div>

    <!-- Create/Edit Post Modal -->
    <div id="postModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-xl max-w-6xl w-full max-h-[95vh] overflow-hidden">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-dark" id="modalTitle">Create New Post</h3>
                    <button onclick="closePostModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6 overflow-y-auto max-h-[calc(95vh-200px)]">
                <form id="postForm" class="space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Post Title *</label>
                            <input type="text" 
                                   id="postTitle"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Enter post title">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Slug *</label>
                            <input type="text" 
                                   id="postSlug"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="post-url-slug">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select id="postCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="postStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Excerpt</label>
                            <textarea 
                                id="postExcerpt"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                placeholder="Brief description of your post"></textarea>
                        </div>
                        
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image URL</label>
                            <input type="url" 
                                   id="postImage"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="https://example.com/image.jpg">
                        </div>
                        
                        <!-- Rich Text Editor -->
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Post Content *</label>
                            <div id="editor-container">
                                <!-- Quill editor will be initialized here -->
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <p class="text-sm text-gray-500">Use the toolbar above to format your content</p>
                                <p class="text-sm text-gray-500"><span id="wordCount">0</span> words</p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="p-6 border-t bg-gray-50">
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closePostModal()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors">
                        Cancel
                    </button>
                    <button type="button" id="saveDraftBtn" onclick="savePost('draft')" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors flex items-center space-x-2">
                        <i class="fas fa-save"></i>
                        <span>Save Draft</span>
                    </button>
                    <button type="button" id="publishBtn" onclick="savePost('published')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors flex items-center space-x-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>Publish</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 max-w-sm mx-4">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trash text-red-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-dark mb-2">Delete Post</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this post? This action cannot be undone.</p>
                <div class="flex space-x-3">
                    <button id="cancelDelete" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <button id="confirmDelete" class="flex-1 bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition-colors flex items-center justify-center space-x-2">
                        <i class="fas fa-trash"></i>
                        <span>Delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Quill Editor
        let quill;
        let allPosts = [];
        let filteredPosts = [];
        let currentEditingId = null;
        let currentPage = 1;

        // CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // API endpoints
        const API_BASE = '/admin/posts';
        const API_ROUTES = {
            data: `${API_BASE}/data`,
            store: API_BASE,
            update: (id) => `${API_BASE}/${id}`,
            destroy: (id) => `${API_BASE}/${id}`
        };

        function initializeQuill() {
            quill = new Quill('#editor-container', {
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'indent': '-1'}, { 'indent': '+1' }],
                        ['blockquote', 'code-block'],
                        ['link', 'image'],
                        ['clean']
                    ]
                },
                placeholder: 'Start writing your amazing blog post...',
                theme: 'snow'
            });

            // Word count functionality
            quill.on('text-change', function() {
                const text = quill.getText().trim();
                const wordCount = text ? text.split(/\s+/).length : 0;
                document.getElementById('wordCount').textContent = wordCount;
            });
        }

        // Initialize Quill when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeQuill();
            loadPosts();
        });

        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('mobile-open');
        });

        // Load posts from server
        async function loadPosts(page = 1) {
            const loadingSpinner = document.getElementById('loadingSpinner');
            loadingSpinner.classList.remove('hidden');

            try {
                const response = await fetch(`${API_ROUTES.data}?page=${page}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const result = await response.json();
                    allPosts = result.posts;
                    filteredPosts = [...allPosts];
                    renderPosts();
                    renderPagination(result.pagination);
                } else {
                    throw new Error('Failed to load posts');
                }
            } catch (error) {
                console.error('Error loading posts:', error);
                showNotification('Error loading posts', 'error');
            } finally {
                loadingSpinner.classList.add('hidden');
            }
        }

        // Render posts table
        function renderPosts() {
            const table = document.getElementById('postsTable');
            const emptyState = document.getElementById('emptyState');
            const postCount = document.getElementById('postCount');
            
            if (filteredPosts.length === 0) {
                table.innerHTML = '';
                emptyState.classList.remove('hidden');
                postCount.textContent = '0';
                return;
            }
            
            emptyState.classList.add('hidden');
            postCount.textContent = filteredPosts.length.toString();
            
            table.innerHTML = filteredPosts.map(post => `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            ${post.featured_image ? `
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-lg object-cover" src="${post.featured_image}" alt="${post.title}">
                                </div>
                            ` : `
                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-newspaper text-white"></i>
                                </div>
                            `}
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${post.title}</div>
                                <div class="text-sm text-gray-500 truncate max-w-xs">${post.excerpt || post.content.replace(/<[^>]*>/g, '').substring(0, 60)}...</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color: ${post.category_color || '#3B82F6'}20; color: ${post.category_color || '#3B82F6'}">
                            ${post.category_name}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${post.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                            ${post.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${new Date(post.updated_at).toLocaleDateString()}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="editPost(${post.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="confirmDelete(${post.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Render pagination
        function renderPagination(pagination) {
            const paginationContainer = document.getElementById('pagination');
            const fromElement = document.getElementById('paginationFrom');
            const toElement = document.getElementById('paginationTo');
            const totalElement = document.getElementById('paginationTotal');

            fromElement.textContent = pagination.from || 0;
            toElement.textContent = pagination.to || 0;
            totalElement.textContent = pagination.total || 0;

            let paginationHTML = '';

            // Previous button
            if (pagination.current_page > 1) {
                paginationHTML += `
                    <button onclick="changePage(${pagination.current_page - 1})" class="px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">
                        Previous
                    </button>
                `;
            }

            // Page numbers
            for (let i = 1; i <= pagination.last_page; i++) {
                if (i === pagination.current_page) {
                    paginationHTML += `
                        <button class="px-3 py-2 text-sm border border-primary bg-primary text-white rounded-lg">
                            ${i}
                        </button>
                    `;
                } else {
                    paginationHTML += `
                        <button onclick="changePage(${i})" class="px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">
                            ${i}
                        </button>
                    `;
                }
            }

            // Next button
            if (pagination.current_page < pagination.last_page) {
                paginationHTML += `
                    <button onclick="changePage(${pagination.current_page + 1})" class="px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">
                        Next
                    </button>
                `;
            }

            paginationContainer.innerHTML = paginationHTML;
        }

        // Change page
        function changePage(page) {
            currentPage = page;
            loadPosts(page);
        }

        // Frontend filtering
        function filterPosts() {
            const searchTerm = document.getElementById('searchPosts').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const categoryFilter = document.getElementById('categoryFilter').value;

            filteredPosts = allPosts.filter(post => {
                const matchesSearch = post.title.toLowerCase().includes(searchTerm) ||
                                    (post.excerpt && post.excerpt.toLowerCase().includes(searchTerm)) ||
                                    post.content.toLowerCase().includes(searchTerm);
                
                const matchesStatus = statusFilter === 'all' || post.status === statusFilter;
                const matchesCategory = categoryFilter === 'all' || post.category_id.toString() === categoryFilter;

                return matchesSearch && matchesStatus && matchesCategory;
            });

            renderPosts();
        }

        // Modal functions
        function openCreateModal() {
            currentEditingId = null;
            document.getElementById('modalTitle').textContent = 'Create New Post';
            document.getElementById('postForm').reset();
            document.getElementById('postSlug').value = '';
            
            // Clear Quill editor
            quill.setContents([]);
            document.getElementById('wordCount').textContent = '0';
            
            document.getElementById('postModal').classList.remove('hidden');
        }

        function closePostModal() {
            document.getElementById('postModal').classList.add('hidden');
            currentEditingId = null;
        }

        function editPost(id) {
            const post = allPosts.find(p => p.id === id);
            if (post) {
                currentEditingId = id;
                document.getElementById('modalTitle').textContent = 'Edit Post';
                document.getElementById('postTitle').value = post.title;
                document.getElementById('postSlug').value = post.slug;
                document.getElementById('postCategory').value = post.category_id;
                document.getElementById('postStatus').value = post.status;
                document.getElementById('postExcerpt').value = post.excerpt || '';
                document.getElementById('postImage').value = post.featured_image || '';
                
                // Set Quill content
                quill.root.innerHTML = post.content;
                
                document.getElementById('postModal').classList.remove('hidden');
            }
        }

        async function savePost(status) {
            const title = document.getElementById('postTitle').value.trim();
            const slug = document.getElementById('postSlug').value.trim();
            const category = document.getElementById('postCategory').value;
            const excerpt = document.getElementById('postExcerpt').value.trim();
            const image = document.getElementById('postImage').value.trim();
            
            // Get content from Quill editor
            const content = quill.root.innerHTML;

            if (!title || !slug || !content || content === '<p><br></p>') {
                alert('Please fill in all required fields');
                return;
            }

            // Validate slug format
            if (!/^[a-z0-9-]+$/.test(slug)) {
                alert('Slug can only contain lowercase letters, numbers, and hyphens');
                return;
            }

            const saveButton = status === 'published' ? document.getElementById('publishBtn') : document.getElementById('saveDraftBtn');
            const originalText = saveButton.innerHTML;
            saveButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving...</span>';
            saveButton.disabled = true;

            try {
                const postData = {
                    title,
                    slug,
                    excerpt,
                    content,
                    featured_image: image,
                    status,
                    category_id: category
                };

                let response;
                if (currentEditingId) {
                    // Update existing post
                    response = await fetch(API_ROUTES.update(currentEditingId), {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(postData)
                    });
                } else {
                    // Create new post
                    response = await fetch(API_ROUTES.store, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(postData)
                    });
                }

                const result = await response.json();

                if (response.ok) {
                    // Reload posts
                    await loadPosts(currentPage);
                    closePostModal();
                    showNotification(`Post ${currentEditingId ? 'updated' : 'created'} successfully!`, 'success');
                } else {
                    throw new Error(result.message || 'Failed to save post');
                }
            } catch (error) {
                console.error('Error saving post:', error);
                showNotification(error.message || 'Error saving post', 'error');
            } finally {
                saveButton.innerHTML = originalText;
                saveButton.disabled = false;
            }
        }

        function confirmDelete(id) {
            currentEditingId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        async function deletePost() {
            if (!currentEditingId) return;

            const deleteButton = document.getElementById('confirmDelete');
            const originalText = deleteButton.innerHTML;
            deleteButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Deleting...</span>';
            deleteButton.disabled = true;

            try {
                const response = await fetch(API_ROUTES.destroy(currentEditingId), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    // Reload posts
                    await loadPosts(currentPage);
                    document.getElementById('deleteModal').classList.add('hidden');
                    showNotification('Post deleted successfully!', 'success');
                } else {
                    throw new Error(result.message || 'Failed to delete post');
                }
            } catch (error) {
                console.error('Error deleting post:', error);
                showNotification(error.message || 'Error deleting post', 'error');
            } finally {
                deleteButton.innerHTML = originalText;
                deleteButton.disabled = false;
                currentEditingId = null;
            }
        }

        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg text-white z-50 transform transition-transform duration-300 ${
                type === 'success' ? 'bg-green-500' :
                type === 'error' ? 'bg-red-500' :
                'bg-blue-500'
            }`;
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation-triangle' : 'info'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Remove notification after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Event listeners
        document.getElementById('cancelDelete').addEventListener('click', function() {
            document.getElementById('deleteModal').classList.add('hidden');
            currentEditingId = null;
        });

        document.getElementById('confirmDelete').addEventListener('click', deletePost);

        // Close modal when clicking outside
        document.getElementById('postModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePostModal();
            }
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                currentEditingId = null;
            }
        });

        // Auto-generate slug from title
        document.getElementById('postTitle').addEventListener('input', function() {
            if (!currentEditingId) {
                const title = this.value.trim();
                const slug = title.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                document.getElementById('postSlug').value = slug;
            }
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 768) {
                    document.querySelector('.sidebar').classList.remove('mobile-open');
                }
            });
        });
    </script>
</body>
</html>