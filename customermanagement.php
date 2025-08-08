<?php
$pageTitle = "Customers Managements";
$pageSecondTitle = "Customers";
$pageSecondSubTitle = "Manage your customers database";
$PageHeaderAddButton = "Customer";
$PageHeaderAddButtonId = "addCustomerBtn";
$PageHeaderShowExport = false;
?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div class="main-content">
    <?php include 'TopBar.php'; ?>
    
    <div class="customer-container">
        <div class="page-header">
            <div>
                <h2 class="page-title"><?= htmlspecialchars($pageSecondTitle) ?></h2>
                <p class="page-subtitle"><?= htmlspecialchars($pageSecondSubTitle) ?></p>
            </div>
            <div class="header-actions">
                <?php if ($PageHeaderShowExport): ?>
                    <button class="btn btn-secondary" id="exportBtn">
                        <i class="fas fa-download"></i> Export
                    </button>
                <?php endif; ?>
                <button class="btn btn-primary" id="<?= htmlspecialchars($PageHeaderAddButtonId) ?>">
                    <i class="fas fa-plus"></i> Add <?= htmlspecialchars($PageHeaderAddButton) ?>
                </button>
            </div>
        </div>
  

  <!-- Search and Filter Section -->
            <div class="search-filter-section">
                <div class="search-row">
                    <div class="form-group">
                        <label class="form-label">Search Customers</label>
                        <div class="search-input">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" id="searchInput" placeholder="Search by name, email, or phone">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sort By</label>
                        <select class="form-control" id="sortFilter">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="name_asc">Name (A-Z)</option>
                            <option value="name_desc">Name (Z-A)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-secondary" id="clearFilters">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </div>
            </div>

            <!-- Customers Table -->
            <div class="table-responsive">
                <table class="customers-table" id="customersTable">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="customersTableBody">
                        <!-- Customers will be loaded via JavaScript -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination" id="pagination">
                <!-- Pagination will be loaded via JavaScript -->
            </div>
        </div>

        <!-- Footer -->
         <?php include "footer.php"; ?>

      
    </div>

    <!-- Add/Edit Customer Modal -->
    <div class="modal" id="customerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add New Customer</h3>
                <button class="close-btn" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="customerForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="customerName" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" id="customerEmail" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="customerPhone">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Registration Date</label>
                            <input type="date" class="form-control" id="customerCreatedAt" disabled>
                        </div>
                    </div>
                    <div class="form-row full">
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <textarea class="form-control textarea" id="customerAddress" placeholder="Enter customer address"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveBtn" form="customerForm">Save Customer</button>
            </div>
        </div>
    </div>

    <script>
        // Customer Management JavaScript
        class CustomerManager {
            constructor() {
                this.customers = [];
                this.filteredCustomers = [];
                this.currentPage = 1;
                this.customersPerPage = 6;
                this.editingCustomer = null;
                
                this.init();
            }

            async init() {
                await this.loadCustomers();
                this.bindEvents();
                this.renderCustomers();
                this.renderPagination();
            }

            async loadCustomers() {
                try {
                    const response = await fetch('customerFunctions.php?action=getAll');
                    const data = await response.json();
                    this.customers = data.customers;
                    this.filteredCustomers = [...this.customers];
                } catch (error) {
                    console.error('Error loading customers:', error);
                    this.showNotification('Failed to load customers', 'error');
                }
            }

            bindEvents() {
                // Search and Filter
                document.getElementById('searchInput')?.addEventListener('input', () => this.filterCustomers());
                document.getElementById('sortFilter')?.addEventListener('change', () => this.filterCustomers());
                document.getElementById('clearFilters')?.addEventListener('click', () => this.clearFilters());

                // Modal Events
                document.getElementById('addCustomerBtn').addEventListener('click', () => this.openModal());
                document.getElementById('closeModal').addEventListener('click', () => this.closeModal());
                document.getElementById('cancelBtn').addEventListener('click', () => this.closeModal());
                document.getElementById('customerForm').addEventListener('submit', (e) => this.saveCustomer(e));

                // Export button
                // document.getElementById('exportBtn').addEventListener('click', () => this.exportCustomers());
            }

            filterCustomers() {
                const searchTerm = document.getElementById('searchInput')?.value.toLowerCase();
                const sortFilter = document.getElementById('sortFilter')?.value;

                this.filteredCustomers = this.customers.filter(customer => {
                    return customer.name.toLowerCase().includes(searchTerm) ||
                           customer.email.toLowerCase().includes(searchTerm) ||
                           (customer.phone && customer.phone.toLowerCase().includes(searchTerm));
                });
                if(sortFilter){

                    // Sorting
                    switch(sortFilter) {
                        case 'newest':
                            this.filteredCustomers.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                            break;
                            case 'oldest':
                                this.filteredCustomers.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
                                break;
                                case 'name_asc':
                                    this.filteredCustomers.sort((a, b) => a.name.localeCompare(b.name));
                                    break;
                                    case 'name_desc':
                                        this.filteredCustomers.sort((a, b) => b.name.localeCompare(a.name));
                                        break;
                                    }
                                }

                this.currentPage = 1;
                this.renderCustomers();
                this.renderPagination();
            }

            clearFilters() {
                document.getElementById('searchInput').value = '';
                document.getElementById('sortFilter').value = 'newest';
                this.filterCustomers();
            }

            renderCustomers() {
                const tbody = document.getElementById('customersTableBody');
                const startIndex = (this.currentPage - 1) * this.customersPerPage;
                const endIndex = startIndex + this.customersPerPage;
                const customersToShow = this.filteredCustomers.slice(startIndex, endIndex);

                if (customersToShow.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="fas fa-user-slash"></i>
                                <h3>No customers found</h3>
                                <p>Try adjusting your search or filter criteria</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = customersToShow.map(customer => `
                    <tr>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">
                                    ${customer.name.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <div class="customer-name">${customer.name}</div>
                                    <div class="customer-email">ID: ${customer.customer_id}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>${customer.email}</div>
                            <div style="color: #6c757d; font-size: 13px; margin-top: 5px;">
                                ${customer.phone || 'No phone'}
                            </div>
                        </td>
                        <td>
                            ${new Date(customer.created_at).toLocaleDateString()}
                        </td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-sm btn-view" onclick="customerManager.viewCustomer(${customer.customer_id})">
                                    <i class="fas fa-eye"></i> View
                                </button>
                               
                                <button class="btn btn-sm btn-delete" onclick="customerManager.deleteCustomer(${customer.customer_id})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            renderPagination() {
                const pagination = document.getElementById('pagination');
                const totalPages = Math.ceil(this.filteredCustomers.length / this.customersPerPage);

                if (totalPages <= 1) {
                    pagination.innerHTML = '';
                    return;
                }

                let paginationHTML = '';

                // Previous button
                if (this.currentPage > 1) {
                    paginationHTML += `<button class="page-btn" onclick="customerManager.goToPage(${this.currentPage - 1})">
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
                                        onclick="customerManager.goToPage(${i})">${i}</button>`;
                    } else if (i === this.currentPage - 2 || i === this.currentPage + 2) {
                        paginationHTML += `<span class="page-btn">...</span>`;
                    }
                }

                // Next button
                if (this.currentPage < totalPages) {
                    paginationHTML += `<button class="page-btn" onclick="customerManager.goToPage(${this.currentPage + 1})">
                        <i class="fas fa-chevron-right"></i>
                    </button>`;
                }

                pagination.innerHTML = paginationHTML;
            }

            goToPage(page) {
                this.currentPage = page;
                this.renderCustomers();
                this.renderPagination();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            openModal(customer = null) {
                this.editingCustomer = customer;
                const modal = document.getElementById('customerModal');
                const modalTitle = document.getElementById('modalTitle');
                const form = document.getElementById('customerForm');

                if (customer) {
                    modalTitle.textContent = 'Edit Customer';
                    this.populateForm(customer);
                } else {
                    modalTitle.textContent = 'Add New Customer';
                    form.reset();
                    document.getElementById('customerCreatedAt').value = '';
                }

                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            closeModal() {
                const modal = document.getElementById('customerModal');
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
                this.editingCustomer = null;
            }

            populateForm(customer) {
                document.getElementById('customerName').value = customer.name;
                document.getElementById('customerEmail').value = customer.email;
                document.getElementById('customerPhone').value = customer.phone || '';
                document.getElementById('customerAddress').value = customer.address || '';
                document.getElementById('customerCreatedAt').value = customer.created_at.split('T')[0];
            }

            async saveCustomer(e) {
                e.preventDefault();
                
                const formData = {
                    name: document.getElementById('customerName').value,
                    email: document.getElementById('customerEmail').value,
                    phone: document.getElementById('customerPhone').value,
                    address: document.getElementById('customerAddress').value
                };

                // Validate email format
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(formData.email)) {
                    this.showNotification('Please enter a valid email address', 'error');
                    return;
                }

                try {
                    let response;
                    if (this.editingCustomer) {
                        // Update existing customer
                        response = await fetch('customerFunctions.php?action=update&id=' + this.editingCustomer.customer_id, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });
                    } else {
                        // Add new customer
                        response = await fetch('customerFunctions.php?action=add', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });
                    }

                    const result = await response.json();
                    if (result.success) {
                        this.showNotification(result.message, 'success');
                        await this.loadCustomers();
                        this.filterCustomers();
                        this.closeModal();
                    } else {
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    console.error('Error saving customer:', error);
                    this.showNotification('Failed to save customer', 'error');
                }
            }

            viewCustomer(id) {
                const customer = this.customers.find(c => c.customer_id == id);
                if (customer) {
                    alert(`Customer Details:
Name: ${customer.name}
Email: ${customer.email}
Phone: ${customer.phone || 'Not provided'}
Address: ${customer.address || 'Not provided'}
Registered: ${new Date(customer.created_at).toLocaleString()}`);
                }
            }

            async editCustomer(id) {
                try {
                    const response = await fetch(`customerFunctions.php?action=getById&id=${id}`);
                    const customer = await response.json();
                    if (customer) {
                        this.openModal(customer);
                    }
                } catch (error) {
                    console.error('Error loading customer:', error);
                    this.showNotification('Failed to load customer', 'error');
                }
            }

            async deleteCustomer(id) {
                if (confirm('Are you sure you want to delete this customer?')) {
                    try {
                        const response = await fetch(`customerFunctions.php?action=delete&id=${id}`);
                        const result = await response.json();
                        if (result.success) {
                            this.showNotification(result.message, 'success');
                            await this.loadCustomers();
                            this.filterCustomers();
                        } else {
                            this.showNotification('Failed to delete customer');

                            // this.showNotification(result.message, 'error');
                        }
                    } catch (error) {
                        console.error('Error deleting customer:', error);
                        this.showNotification('Failed to delete customer', 'error');
                    }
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

            exportCustomers() {
                const csvContent = "data:text/csv;charset=utf-8," 
                    + "ID,Name,Email,Phone,Address,Created At\n"
                    + this.filteredCustomers.map(c => 
                        `${c.customer_id},"${c.name}",${c.email},${c.phone || ''},"${c.address || ''}",${c.created_at}`
                    ).join("\n");
                
                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", "customers.csv");
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                this.showNotification('Customers exported successfully!', 'success');
            }
        }

        // Initialize Customer Manager
        const customerManager = new CustomerManager();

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
        document.getElementById('customerModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                customerManager.closeModal();
            }
        });
    </script>

</div>

<?php include 'footer.php'; ?>