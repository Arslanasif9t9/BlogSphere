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
            <a href="/admin/posts" class="flex items-center space-x-3 p-3 text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                <i class="fas fa-newspaper w-5"></i>
                <span>Posts</span>
            </a>
            <a href="/admin/categories" class="flex items-center space-x-3 p-3 bg-primary rounded-lg text-white">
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
            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="flex justify-center items-center py-8 hidden">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
            </div>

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
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category Name *</label>
                        <input type="text" 
                               id="categoryName"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., Technology, Lifestyle">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slug (URL) *</label>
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
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color *</label>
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
                            <input type="hidden" id="categoryColor" value="#3B82F6" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                        <input type="number" 
                               id="sortOrder"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="0"
                               value="0">
                    </div>
                </form>
            </div>
            
            <div class="p-6 border-t bg-gray-50">
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors">
                        Cancel
                    </button>
                    <button type="button" onclick="saveCategory()" id="saveButton" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition-colors flex items-center space-x-2">
                        <i class="fas fa-save"></i>
                        <span>Save Category</span>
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
                    <button id="confirmDelete" class="flex-1 bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition-colors flex items-center justify-center space-x-2">
                        <i class="fas fa-trash"></i>
                        <span>Delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let categories = @json($categories ?? []);
        let currentEditingId = null;

        // CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // API endpoints
        const API_BASE = '/admin/categories';
        const API_ROUTES = {
            index: API_BASE,
            store: API_BASE,
            update: (id) => `${API_BASE}/${id}`,
            destroy: (id) => `${API_BASE}/${id}`
        };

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
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white" style="background-color: ${category.color || '#3B82F6'}">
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
                    <p class="text-gray-600 text-sm mb-4">${category.description || 'No description'}</p>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">${category.post_count || 0} posts</span>
                        <span class="text-gray-400">ID: ${category.id}</span>
                    </div>
                </div>
            `).join('');
            
            // Render usage stats
            const maxPosts = Math.max(...categories.map(c => c.post_count || 0));
            usageStats.innerHTML = categories.map(category => `
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 rounded-full" style="background-color: ${category.color || '#3B82F6'}"></div>
                        <span class="text-sm font-medium text-gray-700">${category.name}</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-500">${category.post_count || 0} posts</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full" style="background-color: ${category.color || '#3B82F6'}; width: ${maxPosts > 0 ? ((category.post_count || 0) / maxPosts) * 100 : 0}%"></div>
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
            document.getElementById('sortOrder').value = '0';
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
                document.getElementById('categoryDescription').value = category.description || '';
                document.getElementById('sortOrder').value = category.sort_order || 0;
                setCategoryColor(category.color || '#3B82F6');
                document.getElementById('categoryModal').classList.remove('hidden');
            }
        }

        async function saveCategory() {
            const name = document.getElementById('categoryName').value.trim();
            const slug = document.getElementById('categorySlug').value.trim();
            const description = document.getElementById('categoryDescription').value.trim();
            const color = document.getElementById('categoryColor').value;
            const sortOrder = parseInt(document.getElementById('sortOrder').value) || 0;

            if (!name || !slug || !color) {
                alert('Please fill in all required fields');
                return;
            }

            // Validate slug format
            if (!/^[a-z0-9-]+$/.test(slug)) {
                alert('Slug can only contain lowercase letters, numbers, and hyphens');
                return;
            }

            const saveButton = document.getElementById('saveButton');
            const originalText = saveButton.innerHTML;
            saveButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving...</span>';
            saveButton.disabled = true;

            try {
                const categoryData = {
                    name,
                    slug,
                    description,
                    color,
                    sort_order: sortOrder,
                    is_active: 1
                };

                let response;
                if (currentEditingId) {
                    // Update existing category
                    response = await fetch(API_ROUTES.update(currentEditingId), {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(categoryData)
                    });
                } else {
                    // Create new category
                    response = await fetch(API_ROUTES.store, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(categoryData)
                    });
                }

                const result = await response.json();

                if (response.ok) {
                    // Reload categories
                    await loadCategories();
                    closeCategoryModal();
                    showNotification(`Category ${currentEditingId ? 'updated' : 'created'} successfully!`, 'success');
                } else {
                    throw new Error(result.message || 'Failed to save category');
                }
            } catch (error) {
                console.error('Error saving category:', error);
                showNotification(error.message || 'Error saving category', 'error');
            } finally {
                saveButton.innerHTML = originalText;
                saveButton.disabled = false;
            }
        }

        async function loadCategories() {
            const loadingSpinner = document.getElementById('loadingSpinner');
            loadingSpinner.classList.remove('hidden');

            try {
                const response = await fetch(API_ROUTES.index, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const result = await response.json();
                    categories = result.categories || result.data || [];
                    renderCategories();
                } else {
                    throw new Error('Failed to load categories');
                }
            } catch (error) {
                console.error('Error loading categories:', error);
                showNotification('Error loading categories', 'error');
            } finally {
                loadingSpinner.classList.add('hidden');
            }
        }

        function confirmDelete(id) {
            const category = categories.find(c => c.id === id);
            if (category) {
                currentEditingId = id;
                document.getElementById('deleteMessage').textContent = `Are you sure you want to delete "${category.name}"?`;
                
                // Show warning if category has posts
                const warningElement = document.getElementById('deleteWarning');
                if (category.post_count > 0) {
                    warningElement.classList.remove('hidden');
                    warningElement.textContent = `This category has ${category.post_count} posts assigned to it. Deleting it will remove those assignments.`;
                } else {
                    warningElement.classList.add('hidden');
                }
                
                document.getElementById('deleteModal').classList.remove('hidden');
            }
        }

        async function deleteCategory() {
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
                    // Remove from local array
                    categories = categories.filter(c => c.id !== currentEditingId);
                    renderCategories();
                    document.getElementById('deleteModal').classList.add('hidden');
                    showNotification('Category deleted successfully!', 'success');
                } else {
                    throw new Error(result.message || 'Failed to delete category');
                }
            } catch (error) {
                console.error('Error deleting category:', error);
                showNotification(error.message || 'Error deleting category', 'error');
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