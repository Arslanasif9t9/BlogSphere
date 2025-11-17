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
            <a href="dashboard.html" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="posts.html" class="flex items-center space-x-3 p-3 bg-primary rounded-lg text-white">
                <i class="fas fa-newspaper w-5"></i>
                <span>Posts</span>
            </a>
            <a href="categories.html" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-tags w-5"></i>
                <span>Categories</span>
            </a>
            <a href="../index.html" target="_blank" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-external-link-alt w-5"></i>
                <span>View Site</span>
            </a>
            <button id="logoutBtn" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-red-600 rounded-lg transition-colors w-full text-left">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Logout</span>
            </button>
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
                    <div class="flex space-x-4">
                        <div class="relative">
                            <input type="text" 
                                   id="searchPosts" 
                                   placeholder="Search posts..." 
                                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="all">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                        <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="all">All Categories</option>
                            <option value="technology">Technology</option>
                            <option value="lifestyle">Lifestyle</option>
                            <option value="business">Business</option>
                            <option value="food-health">Food & Health</option>
                        </select>
                    </div>
                    <div class="text-sm text-gray-500">
                        <span id="postCount">3</span> posts found
                    </div>
                </div>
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
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select id="postCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="technology">Technology</option>
                                <option value="lifestyle">Lifestyle</option>
                                <option value="business">Business</option>
                                <option value="food-health">Food & Health</option>
                                <option value="travel">Travel</option>
                                <option value="personal-finance">Personal Finance</option>
                                <option value="education">Education</option>
                                <option value="entertainment">Entertainment</option>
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
                    <button type="button" id="saveDraftBtn" onclick="savePost('draft')" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                        Save Draft
                    </button>
                    <button type="button" id="publishBtn" onclick="savePost('published')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors">
                        Publish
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
                    <button id="confirmDelete" class="flex-1 bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition-colors">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Quill Editor
        let quill;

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
        });

        // Sample posts data
        let posts = [
            {
                id: 1,
                title: "The Future of AI in Content Creation",
                category: "technology",
                status: "published",
                date: "2023-06-20",
                content: "<h2>The Future of AI in Content Creation</h2><p>Exploring how artificial intelligence is transforming content creation and what it means for creators and businesses in the digital age.</p>",
                image: ""
            },
            {
                id: 2,
                title: "10 Morning Habits for Productivity",
                category: "lifestyle",
                status: "published",
                date: "2023-06-18",
                content: "<h2>10 Morning Habits for Productivity</h2><p>Discover powerful morning routines that boost productivity and help you start your day right.</p>",
                image: ""
            },
            {
                id: 3,
                title: "Remote Work Revolution Guide",
                category: "business",
                status: "draft",
                date: "2023-06-15",
                content: "<h2>Remote Work Revolution Guide</h2><p>Complete guide to building effective remote teams and creating productive work-from-home environments.</p>",
                image: ""
            }
        ];

        let currentEditingId = null;

        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('mobile-open');
        });

        // Initialize posts table
        function renderPosts() {
            const table = document.getElementById('postsTable');
            const emptyState = document.getElementById('emptyState');
            const postCount = document.getElementById('postCount');
            
            if (posts.length === 0) {
                table.innerHTML = '';
                emptyState.classList.remove('hidden');
                postCount.textContent = '0';
                return;
            }
            
            emptyState.classList.add('hidden');
            postCount.textContent = posts.length.toString();
            
            table.innerHTML = posts.map(post => `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-newspaper text-white"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${post.title}</div>
                                <div class="text-sm text-gray-500 truncate max-w-xs">${post.content.replace(/<[^>]*>/g, '').substring(0, 60)}...</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            ${post.category}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${post.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                            ${post.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${new Date(post.date).toLocaleDateString()}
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

        // Modal functions
        function openCreateModal() {
            currentEditingId = null;
            document.getElementById('modalTitle').textContent = 'Create New Post';
            document.getElementById('postForm').reset();
            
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
            const post = posts.find(p => p.id === id);
            if (post) {
                currentEditingId = id;
                document.getElementById('modalTitle').textContent = 'Edit Post';
                document.getElementById('postTitle').value = post.title;
                document.getElementById('postCategory').value = post.category;
                document.getElementById('postStatus').value = post.status;
                document.getElementById('postImage').value = post.image || '';
                
                // Set Quill content
                quill.root.innerHTML = post.content;
                
                document.getElementById('postModal').classList.remove('hidden');
            }
        }

        function savePost(status) {
            const title = document.getElementById('postTitle').value;
            const category = document.getElementById('postCategory').value;
            const image = document.getElementById('postImage').value;
            
            // Get content from Quill editor
            const content = quill.root.innerHTML;

            if (!title || !content || content === '<p><br></p>') {
                alert('Please fill in all required fields');
                return;
            }

            if (currentEditingId) {
                // Update existing post
                const postIndex = posts.findIndex(p => p.id === currentEditingId);
                if (postIndex !== -1) {
                    posts[postIndex] = {
                        ...posts[postIndex],
                        title,
                        category,
                        status,
                        content,
                        image,
                        date: new Date().toISOString().split('T')[0]
                    };
                }
            } else {
                // Create new post
                const newPost = {
                    id: posts.length > 0 ? Math.max(...posts.map(p => p.id)) + 1 : 1,
                    title,
                    category,
                    status,
                    content,
                    image,
                    date: new Date().toISOString().split('T')[0]
                };
                posts.push(newPost);
            }

            renderPosts();
            closePostModal();
            
            // Show success message
            alert(`Post ${currentEditingId ? 'updated' : 'created'} successfully!`);
        }

        function confirmDelete(id) {
            currentEditingId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function deletePost() {
            if (currentEditingId) {
                posts = posts.filter(p => p.id !== currentEditingId);
                renderPosts();
                document.getElementById('deleteModal').classList.add('hidden');
                currentEditingId = null;
                alert('Post deleted successfully!');
            }
        }

        // Event listeners
        document.getElementById('logoutBtn').addEventListener('click', function() {
            window.location.href = 'login.html';
        });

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

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 768) {
                    document.querySelector('.sidebar').classList.remove('mobile-open');
                }
            });
        });

        // Auto-generate slug from title
        document.getElementById('postTitle').addEventListener('input', function() {
            if (!currentEditingId) {
                const title = this.value;
                // You can add slug generation logic here if needed
            }
        });

        // Initialize
        renderPosts();
    </script>
</body>
</html>