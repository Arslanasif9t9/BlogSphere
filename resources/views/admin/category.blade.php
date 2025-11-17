<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories Management - BlogSphere Admin</title>
    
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
        .color-preview {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: 2px solid #e5e7eb;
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
            <a href="posts.html" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-newspaper w-5"></i>
                <span>Posts</span>
            </a>
            <a href="categories.html" class="flex items-center space-x-3 p-3 bg-primary rounded-lg text-white">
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
                        <h1 class="text-2xl font-bold text-dark">Categories Management</h1>
                        <p class="text-gray-600">Organize your content with categories</p>
                    </div>
                    <button onclick="openCreateModal()" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>New Category</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">
            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="categoriesGrid">
                <!-- Categories will be populated here -->
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden text-center py-12">
                <i class="fas fa-tags text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No categories found</h3>
                <p class="text-gray-500 mb-4">Get started by creating your first category.</p>
                <button onclick="openCreateModal()" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors">
                    Create New Category
                </button>
            </div>

            <!-- Category Usage Stats -->
            <div class="mt-8 bg-white rounded-xl shadow-sm p-6 border">
                <h3 class="text-lg font-semibold text-dark mb-4">Category Usage</h3>
                <div class="space-y-3" id="usageStats">
                    <!-- Usage stats will be populated here -->
                </div>
            </div>
        </main>
    </div>

    <!-- Create/Edit Category Modal -->
    <div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-xl max-w-md w-full">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-dark" id="modalTitle">Create New Category</h3>
                    <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <form id="categoryForm" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                        <input type="text" 
                               id="categoryName"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., Technology, Lifestyle">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slug (URL)</label>
                        <input type="text" 
                               id="categorySlug"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., technology, lifestyle">
                        <p class="text-sm text-gray-500 mt-1">Used in URLs. Use lowercase letters and hyphens.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea 
                            id="categoryDescription"
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Brief description of this category"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                        <div class="flex items-center space-x-4">
                            <div class="flex space-x-2">
                                <button type="button" onclick="setCategoryColor('#3B82F6')" class="w-8 h-8 bg-blue-500 rounded-lg border-2 border-gray-300 hover:scale-110 transition-transform"></button>
                                <button type="button" onclick="setCategoryColor('#10B981')" class="w-8 h-8 bg-green-500 rounded-lg border-2 border-gray-300 hover:scale-110 transition-transform"></button>
                                <button type="button" onclick="setCategoryColor('#8B5CF6')" class="w-8 h-8 bg-purple-500 rounded-lg border-2 border-gray-300 hover:scale-110 transition-transform"></button>
                                <button type="button" onclick="setCategoryColor('#EF4444')" class="w-8 h-8 bg-red-500 rounded-lg border-2 border-gray-300 hover:scale-110 transition-transform"></button>
                                <button type="button" onclick="setCategoryColor('#F59E0B')" class="w-8 h-8 bg-yellow-500 rounded-lg border-2 border-gray-300 hover:scale-110 transition-transform"></button>
                                <button type="button" onclick="setCategoryColor('#06B6D4')" class="w-8 h-8 bg-cyan-500 rounded-lg border-2 border-gray-300 hover:scale-110 transition-transform"></button>
                            </div>
                            <div class="color-preview" id="colorPreview" style="background-color: #3B82F6;"></div>
                            <input type="hidden" id="categoryColor" value="#3B82F6">
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="p-6 border-t bg-gray-50">
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors">
                        Cancel
                    </button>
                    <button type="button" onclick="saveCategory()" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors">
                        Save Category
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
                <h3 class="text-lg font-bold text-dark mb-2">Delete Category</h3>
                <p class="text-gray-600 mb-4" id="deleteMessage">Are you sure you want to delete this category?</p>
                <p class="text-sm text-red-600 mb-6 hidden" id="deleteWarning">This category has posts assigned to it. Deleting it will remove those assignments.</p>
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
        // Sample categories data
        let categories = [
            {
                id: 1,
                name: "Technology",
                slug: "technology",
                description: "Latest tech trends, gadget reviews, and digital innovation",
                color: "#3B82F6",
                postCount: 8
            },
            {
                id: 2,
                name: "Lifestyle",
                slug: "lifestyle",
                description: "Personal development, daily habits, and quality of life",
                color: "#10B981",
                postCount: 6
            },
            {
                id: 3,
                name: "Business",
                slug: "business",
                description: "Entrepreneurship, marketing, and career growth",
                color: "#8B5CF6",
                postCount: 5
            },
            {
                id: 4,
                name: "Food & Health",
                slug: "food-health",
                description: "Healthy recipes, nutrition tips, and wellness",
                color: "#EF4444",
                postCount: 3
            },
            {
                id: 5,
                name: "Travel",
                slug: "travel",
                description: "Destination guides and travel experiences",
                color: "#F59E0B",
                postCount: 2
            }
        ];

        let currentEditingId = null;

        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('mobile-open');
        });

        // Initialize categories grid
        function renderCategories() {
            const grid = document.getElementById('categoriesGrid');
            const emptyState = document.getElementById('emptyState');
            const usageStats = document.getElementById('usageStats');
            
            if (categories.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                usageStats.innerHTML = '';
                return;
            }
            
            emptyState.classList.add('hidden');
            
            // Render categories grid
            grid.innerHTML = categories.map(category => `
                <div class="bg-white rounded-xl shadow-sm border p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white" style="background-color: ${category.color}">
                                <i class="fas fa-tag text-lg"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-dark">${category.name}</h3>
                                <p class="text-sm text-gray-500">${category.slug}</p>
                            </div>
                        </div>
                        <div class="flex space-x-1">
                            <button onclick="editCategory(${category.id})" class="text-blue-600 hover:text-blue-900 p-1">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="confirmDelete(${category.id})" class="text-red-600 hover:text-red-900 p-1">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">${category.description}</p>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">${category.postCount} posts</span>
                        <span class="text-gray-400">ID: ${category.id}</span>
                    </div>
                </div>
            `).join('');
            
            // Render usage stats
            usageStats.innerHTML = categories.map(category => `
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 rounded-full" style="background-color: ${category.color}"></div>
                        <span class="text-sm font-medium text-gray-700">${category.name}</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-500">${category.postCount} posts</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full" style="background-color: ${category.color}; width: ${(category.postCount / Math.max(...categories.map(c => c.postCount))) * 100}%"></div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Modal functions
        function openCreateModal() {
            currentEditingId = null;
            document.getElementById('modalTitle').textContent = 'Create New Category';
            document.getElementById('categoryForm').reset();
            setCategoryColor('#3B82F6');
            document.getElementById('categoryModal').classList.remove('hidden');
        }

        function closeCategoryModal() {
            document.getElementById('categoryModal').classList.add('hidden');
            currentEditingId = null;
        }

        function setCategoryColor(color) {
            document.getElementById('colorPreview').style.backgroundColor = color;
            document.getElementById('categoryColor').value = color;
            
            // Update button borders to show selected state
            document.querySelectorAll('[onclick^="setCategoryColor"]').forEach(btn => {
                btn.style.borderColor = btn.style.backgroundColor === color ? '#3B82F6' : '#e5e7eb';
            });
        }

        function editCategory(id) {
            const category = categories.find(c => c.id === id);
            if (category) {
                currentEditingId = id;
                document.getElementById('modalTitle').textContent = 'Edit Category';
                document.getElementById('categoryName').value = category.name;
                document.getElementById('categorySlug').value = category.slug;
                document.getElementById('categoryDescription').value = category.description;
                setCategoryColor(category.color);
                document.getElementById('categoryModal').classList.remove('hidden');
            }
        }

        function saveCategory() {
            const name = document.getElementById('categoryName').value.trim();
            const slug = document.getElementById('categorySlug').value.trim();
            const description = document.getElementById('categoryDescription').value.trim();
            const color = document.getElementById('categoryColor').value;

            if (!name || !slug) {
                alert('Please fill in all required fields');
                return;
            }

            // Validate slug format
            if (!/^[a-z0-9-]+$/.test(slug)) {
                alert('Slug can only contain lowercase letters, numbers, and hyphens');
                return;
            }

            // Check for duplicate slug
            const duplicateSlug = categories.find(c => c.slug === slug && c.id !== currentEditingId);
            if (duplicateSlug) {
                alert('This slug is already in use. Please choose a different one.');
                return;
            }

            if (currentEditingId) {
                // Update existing category
                const categoryIndex = categories.findIndex(c => c.id === currentEditingId);
                if (categoryIndex !== -1) {
                    categories[categoryIndex] = {
                        ...categories[categoryIndex],
                        name,
                        slug,
                        description,
                        color
                    };
                }
            } else {
                // Create new category
                const newCategory = {
                    id: categories.length > 0 ? Math.max(...categories.map(c => c.id)) + 1 : 1,
                    name,
                    slug,
                    description,
                    color,
                    postCount: 0
                };
                categories.push(newCategory);
            }

            renderCategories();
            closeCategoryModal();
            
            // Show success message
            alert(`Category ${currentEditingId ? 'updated' : 'created'} successfully!`);
        }

        function confirmDelete(id) {
            const category = categories.find(c => c.id === id);
            if (category) {
                currentEditingId = id;
                document.getElementById('deleteMessage').textContent = `Are you sure you want to delete "${category.name}"?`;
                
                // Show warning if category has posts
                const warningElement = document.getElementById('deleteWarning');
                if (category.postCount > 0) {
                    warningElement.classList.remove('hidden');
                    warningElement.textContent = `This category has ${category.postCount} posts assigned to it. Deleting it will remove those assignments.`;
                } else {
                    warningElement.classList.add('hidden');
                }
                
                document.getElementById('deleteModal').classList.remove('hidden');
            }
        }

        function deleteCategory() {
            if (currentEditingId) {
                categories = categories.filter(c => c.id !== currentEditingId);
                renderCategories();
                document.getElementById('deleteModal').classList.add('hidden');
                currentEditingId = null;
                alert('Category deleted successfully!');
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

        document.getElementById('confirmDelete').addEventListener('click', deleteCategory);

        // Close modal when clicking outside
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCategoryModal();
            }
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                currentEditingId = null;
            }
        });

        // Auto-generate slug from name
        document.getElementById('categoryName').addEventListener('input', function() {
            if (!currentEditingId) { // Only auto-generate for new categories
                const name = this.value.trim();
                const slug = name.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                document.getElementById('categorySlug').value = slug;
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

        // Initialize
        renderCategories();
    </script>
</body>
</html>