<?php 
$pageTitle ="Product Management" 
?>
        <?php include 'header.php'; ?> 
        <?php include 'sidebar.php'; ?> 
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
                   <?php include 'TopBar.php'; ?> 


            <!-- Product Container -->
            <div class="product-container">
                <!-- Page Header -->
                <div class="page-header">
                    <div>
                        <h2 class="page-title">Products</h2>
                        <p class="page-subtitle">Manage your product inventory</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-secondary" id="exportBtn">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <button class="btn btn-primary" id="addProductBtn">
                            <i class="fas fa-plus"></i> Add Product
                        </button>
                    </div>
                </div>

                <!-- Search and Filter Section -->
                <div class="search-filter-section">
                    <div class="search-row">
                        <div class="form-group">
                            <label class="form-label">Search Products</label>
                            <div class="search-input">
                                <i class="fas fa-search"></i>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by name, SKU, or description">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select class="form-control" id="categoryFilter">
                                <option value="">All Categories</option>
                                <option value="electronics">Electronics</option>
                                <option value="clothing">Clothing</option>
                                <option value="accessories">Accessories</option>
                                <option value="home">Home & Garden</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-secondary" id="clearFilters">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="products-grid" id="productsGrid">
                    <!-- Products will be loaded here -->
                </div>

                <!-- Pagination -->
                <div class="pagination" id="pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                2025 © InfinityWaves. All Rights Reserved
            </div>
        </div>

        <!-- Add/Edit Product Modal -->
        <div class="modal" id="productModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="modalTitle">Add New Product</h3>
                    <button class="close-btn" id="closeModal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="productForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="productName" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">SKU *</label>
                                <input type="text" class="form-control" id="productSKU" required>
                            </div>
                        </div>
                        <div class="form-group">
                                <label class="form-label">Price *</label>
                                <input type="number" class="form-control" id="productPrice" step="0.01" required>
                            </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Stock Quantity *</label>
                                <input type="number" class="form-control" id="productStock" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select class="form-control" id="productStatus">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control textarea" id="productDescription" placeholder="Enter product description"></textarea>
                            </div>
                        </div>
                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label">Product Image</label>
                                <div class="image-upload" id="imageUpload">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload image or drag and drop</p>
                                    <small>PNG, JPG up to 5MB</small>
                                </div>
                                <input type="file" id="productImage" accept="image/*" style="display: none;">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn" form="productForm">Save Product</button>
                </div>
            </div>
        </div>

        <script>
            // Product Management JavaScript
            class ProductManager {
                constructor() {
                    this.products = [
                        {
                            id: 1,
                            name: "Wireless Earbuds Pro",
                            sku: "WEP001",
                            category: "electronics",
                            price: 129.99,
                            stock: 45,
                            status: "active",
                            sales: 234,
                            description: "High-quality wireless earbuds with noise cancellation"
                        },
                        {
                            id: 2,
                            name: "Smart Watch X3",
                            sku: "SWX003",
                            category: "electronics",
                            price: 299.99,
                            stock: 23,
                            status: "active",
                            sales: 189,
                            description: "Advanced smartwatch with fitness tracking"
                        },
                        {
                            id: 3,
                            name: "Bluetooth Speaker",
                            sku: "BTS002",
                            category: "electronics",
                            price: 79.99,
                            stock: 67,
                            status: "active",
                            sales: 156,
                            description: "Portable bluetooth speaker with premium sound"
                        },
                        {
                            id: 4,
                            name: "Phone Case Ultra",
                            sku: "PCU004",
                            category: "accessories",
                            price: 24.99,
                            stock: 120,
                            status: "active",
                            sales: 432,
                            description: "Durable phone case with drop protection"
                        },
                        {
                            id: 5,
                            name: "Wireless Charger",
                            sku: "WCH005",
                            category: "electronics",
                            price: 39.99,
                            stock: 0,
                            status: "inactive",
                            sales: 98,
                            description: "Fast wireless charging pad"
                        },
                    
                        
                    ];
                    this.filteredProducts = [...this.products];
                    this.currentPage = 1;
                    this.productsPerPage = 6;
                    this.editingProduct = null;
                    
                    this.init();
                }

                init() {
                    this.bindEvents();
                    this.renderProducts();
                    this.renderPagination();
                }

                bindEvents() {
                    // Search and Filter
                    document.getElementById('searchInput').addEventListener('input', () => this.filterProducts());
                    document.getElementById('categoryFilter').addEventListener('change', () => this.filterProducts());
                    document.getElementById('statusFilter').addEventListener('change', () => this.filterProducts());
                    document.getElementById('clearFilters').addEventListener('click', () => this.clearFilters());

                    // Modal Events
                    document.getElementById('addProductBtn').addEventListener('click', () => this.openModal());
                    document.getElementById('closeModal').addEventListener('click', () => this.closeModal());
                    document.getElementById('cancelBtn').addEventListener('click', () => this.closeModal());
                    document.getElementById('productForm').addEventListener('submit', (e) => this.saveProduct(e));

                    // Image Upload
                    document.getElementById('imageUpload').addEventListener('click', () => {
                        document.getElementById('productImage').click();
                    });
                    document.getElementById('productImage').addEventListener('change', (e) => this.handleImageUpload(e));
                }

                filterProducts() {
                    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
                    const categoryFilter = document.getElementById('categoryFilter').value;
                    const statusFilter = document.getElementById('statusFilter').value;

                    this.filteredProducts = this.products.filter(product => {
                        const matchesSearch = product.name.toLowerCase().includes(searchTerm) ||
                                            product.sku.toLowerCase().includes(searchTerm) ||
                                            product.description.toLowerCase().includes(searchTerm);
                        const matchesCategory = !categoryFilter || product.category === categoryFilter;
                        const matchesStatus = !statusFilter || product.status === statusFilter;

                        return matchesSearch && matchesCategory && matchesStatus;
                    });

                    this.currentPage = 1;
                    this.renderProducts();
                    this.renderPagination();
                }

                clearFilters() {
                    document.getElementById('searchInput').value = '';
                    document.getElementById('categoryFilter').value = '';
                    document.getElementById('statusFilter').value = '';
                    this.filterProducts();
                }

                renderProducts() {
                    const grid = document.getElementById('productsGrid');
                    const startIndex = (this.currentPage - 1) * this.productsPerPage;
                    const endIndex = startIndex + this.productsPerPage;
                    const productsToShow = this.filteredProducts.slice(startIndex, endIndex);

                    if (productsToShow.length === 0) {
                        grid.innerHTML = `
                            <div class="empty-state" style="grid-column: 1 / -1;">
                                <i class="fas fa-box-open"></i>
                                <h3>No products found</h3>
                                <p>Try adjusting your search or filter criteria</p>
                            </div>
                        `;
                        return;
                    }

                    grid.innerHTML = productsToShow.map(product => `
                        <div class="product-card">
                            <div class="product-image">
                                <i class="fas fa-${this.getProductIcon(product.category)}"></i>
                                <div class="product-status status-${product.status}">
                                    ${product.status.charAt(0).toUpperCase() + product.status.slice(1)}
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name">${product.name}</h3>
                                <p class="product-category">${product.category.charAt(0).toUpperCase() + product.category.slice(1)} • SKU: ${product.sku}</p>
                                <div class="product-price">${product.price.toFixed(2)}</div>
                                <div class="product-stats">
                                    <div class="stat-item">
                                        <div class="stat-value">${product.stock}</div>
                                        <div class="stat-label">Stock</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value">${product.sales}</div>
                                        <div class="stat-label">Sales</div>
                                    </div>
                                </div>
                                <div class="product-actions">
                                    <button class="btn btn-sm btn-view" onclick="productManager.viewProduct(${product.id})">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-sm btn-edit" onclick="productManager.editProduct(${product.id})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-delete" onclick="productManager.deleteProduct(${product.id})">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }

                renderPagination() {
                    const pagination = document.getElementById('pagination');
                    const totalPages = Math.ceil(this.filteredProducts.length / this.productsPerPage);

                    if (totalPages <= 1) {
                        pagination.innerHTML = '';
                        return;
                    }

                    let paginationHTML = '';

                    // Previous button
                    if (this.currentPage > 1) {
                        paginationHTML += `<button class="page-btn" onclick="productManager.goToPage(${this.currentPage - 1})">
                            <i class="fas fa-chevron-left"></i>
                        </button>`;
                    }

                    // Page numbers
                    for (let i = 1; i <= totalPages; i++) {
                        if (i === this.currentPage || 
                            i === 1 || 
                            i === totalPages || 
                            (i >= this.currentPage - 1 && i <= this.currentPage + 1)) {
                            paginationHTML += `<button class="page-btn ${i === this.currentPage ? 'active' : ''}" 
                                            onclick="productManager.goToPage(${i})">${i}</button>`;
                        } else if (i === this.currentPage - 2 || i === this.currentPage + 2) {
                            paginationHTML += `<span class="page-btn">...</span>`;
                        }
                    }

                    // Next button
                    if (this.currentPage < totalPages) {
                        paginationHTML += `<button class="page-btn" onclick="productManager.goToPage(${this.currentPage + 1})">
                            <i class="fas fa-chevron-right"></i>
                        </button>`;
                    }

                    pagination.innerHTML = paginationHTML;
                }

                goToPage(page) {
                    this.currentPage = page;
                    this.renderProducts();
                    this.renderPagination();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }

                getProductIcon(category) {
                    const icons = {
                        electronics: 'laptop',
                        clothing: 'tshirt',
                        accessories: 'gem',
                        home: 'home'
                    };
                    return icons[category] || 'box';
                }

                openModal(product = null) {
                    this.editingProduct = product;
                    const modal = document.getElementById('productModal');
                    const modalTitle = document.getElementById('modalTitle');
                    const form = document.getElementById('productForm');

                    if (product) {
                        modalTitle.textContent = 'Edit Product';
                        this.populateForm(product);
                    } else {
                        modalTitle.textContent = 'Add New Product';
                        form.reset();
                    }

                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }

                closeModal() {
                    const modal = document.getElementById('productModal');
                    modal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                    this.editingProduct = null;
                }

                populateForm(product) {
                    document.getElementById('productName').value = product.name;
                    document.getElementById('productSKU').value = product.sku;
                    document.getElementById('productCategory').value = product.category;
                    document.getElementById('productPrice').value = product.price;
                    document.getElementById('productStock').value = product.stock;
                    document.getElementById('productStatus').value = product.status;
                    document.getElementById('productDescription').value = product.description;
                }

                saveProduct(e) {
                    e.preventDefault();
                    
                    const formData = {
                        name: document.getElementById('productName').value,
                        sku: document.getElementById('productSKU').value,
                        price: parseFloat(document.getElementById('productPrice').value),
                        stock: parseInt(document.getElementById('productStock').value),
                        status: document.getElementById('productStatus').value,
                        description: document.getElementById('productDescription').value
                    };

                    if (this.editingProduct) {
                        // Update existing product
                        const index = this.products.findIndex(p => p.id === this.editingProduct.id);
                        this.products[index] = { ...this.editingProduct, ...formData };
                        this.showNotification('Product updated successfully!', 'success');
                    } else {
                        // Add new product
                        const newProduct = {
                            id: Math.max(...this.products.map(p => p.id)) + 1,
                            sales: 0,
                            ...formData
                        };
                        fetch('saveProduct.php', {
                            method: 'POST',
                            headers: {
                            'Content-Type': 'application/json' 
                            },
                            body: JSON.stringify(formData)
                            }).then(response => response.json())  .then(data => {
                                if (data.success) {
                                    if (this.editingProduct) {
                                        const index = this.products.findIndex(p => p.id === this.editingProduct.id);
                                        this.products[index] = { ...this.editingProduct, ...formData };
                                        this.showNotification('Product updated successfully!', 'success');
                                    } else {
                                        const newProduct = {
                                            id: data.id, // backend can return new id
                                            sales: 0,
                                            ...formData
                                        };
                                    this.products.push(newProduct);
                                    this.showNotification('Product added successfully!', 'success');
                                    }

                        this.filterProducts();
                    this.closeModal();
            } else {
                this.showNotification('Failed to save product: ' + data, 'error');
            }
        })
        .catch(error => {
            console.log(error)
            console.error('Error:', error);
            this.showNotification('An error occurred while saving.', 'error');
        });

                        this.products.push(newProduct);
                        this.showNotification('Product added successfully!', 'success');
                    }

                    this.filterProducts();
                    this.closeModal();
                }

                viewProduct(id) {
                    const product = this.products.find(p => p.id === id);
                    if (product) {
                        alert(`Product Details:
    Name: ${product.name}
    SKU: ${product.sku}
    Category: ${product.category}
    Price: ${product.price.toFixed(2)}
    Stock: ${product.stock}
    Status: ${product.status}
    Sales: ${product.sales}
    Description: ${product.description}`);
                    }
                }

                editProduct(id) {
                    const product = this.products.find(p => p.id === id);
                    if (product) {
                        this.openModal(product);
                    }
                }

                deleteProduct(id) {
                    if (confirm('Are you sure you want to delete this product?')) {
                        this.products = this.products.filter(p => p.id !== id);
                        this.filterProducts();
                        this.showNotification('Product deleted successfully!', 'success');
                    }
                }

                handleImageUpload(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const uploadArea = document.getElementById('imageUpload');
                        uploadArea.innerHTML = `
                            <i class="fas fa-check-circle" style="color: #28a745;"></i>
                            <p style="color: #28a745;">Image uploaded: ${file.name}</p>
                            <small>Click to change image</small>
                        `;
                    }
                }

                showNotification(message, type) {
                    // Create notification element
                    const notification = document.createElement('div');
                    notification.style.cssText = `
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        padding: 15px 25px;
                        background: ${type === 'success' ? '#28a745' : '#dc3545'};
                        color: white;
                        border-radius: 10px;
                        z-index: 3000;
                        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                        animation: slideIn 0.3s ease;
                    `;
                    notification.innerHTML = `
                        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                        ${message}
                    `;

                    document.body.appendChild(notification);

                    // Remove after 3 seconds
                    setTimeout(() => {
                        notification.style.animation = 'slideOut 0.3s ease';
                        setTimeout(() => {
                            document.body.removeChild(notification);
                        }, 300);
                    }, 3000);
                }

                exportProducts() {
                    const csvContent = "data:text/csv;charset=utf-8," 
                        + "ID,Name,SKU,Category,Price,Stock,Status,Sales,Description\n"
                        + this.filteredProducts.map(p => 
                            `${p.id},"${p.name}",${p.sku},${p.category},${p.price},${p.stock},${p.status},${p.sales},"${p.description}"`
                        ).join("\n");
                    
                    const encodedUri = encodeURI(csvContent);
                    const link = document.createElement("a");
                    link.setAttribute("href", encodedUri);
                    link.setAttribute("download", "products.csv");
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    this.showNotification('Products exported successfully!', 'success');
                }
            }

            // Initialize Product Manager
            const productManager = new ProductManager();

            // Export button event
            document.getElementById('exportBtn').addEventListener('click', () => {
                productManager.exportProducts();
            });

            // Add CSS animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideOut {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);

            // Mobile menu toggle
            function toggleMobileMenu() {
                const sidebar = document.querySelector('.sidebar');
                sidebar.classList.toggle('active');
            }

            // Add mobile menu button if screen is small
            if (window.innerWidth <= 768) {
                const header = document.querySelector('.header');
                const menuButton = document.createElement('button');
                menuButton.innerHTML = '<i class="fas fa-bars"></i>';
                menuButton.style.cssText = `
                    background: none;
                    border: none;
                    font-size: 20px;
                    color: #2c3e50;
                    cursor: pointer;
                    margin-right: 15px;
                `;
                menuButton.onclick = toggleMobileMenu;
                header.insertBefore(menuButton, header.firstChild);
            }

            // Close modal when clicking outside
            document.getElementById('productModal').addEventListener('click', (e) => {
                if (e.target === e.currentTarget) {
                    productManager.closeModal();
                }
            });
        </script>
    </body>
    </html>