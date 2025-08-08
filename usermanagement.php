<?php
$pageTitle = "Admin Managements";
$pageSecondTitle = "Admins";
$pageSecondSubTitle = "Manage your admin database";
$PageHeaderAddButton = "Admin";
$PageHeaderAddButtonId="addAdminBtn"
?>

<?php include 'header.php'; ?>

<?php include 'sidebar.php'; ?> 
<div class="main-content">
<?php include 'TopBar.php'; ?>
<?php include 'pageheader.php'; ?> 
           
    <div class="search-filter-section">
                <div class="search-row">
                    <div class="form-group">
                        <label class="form-label">Search Users</label>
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

    <div class="table-responsive">
        <table class="customers-table" id="customersTable">
            <thead>
                <tr>
                    <th>Admin ID</th>
                    <th>UserName</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Actions</th>

                </tr>
            </thead>
                <tbody id="customersTableBody">
                </tbody>
                </table>
    </div>
       <div class="pagination" id="pagination">
                <!-- Pagination will be loaded via JavaScript -->
            </div>
</div>
   <!-- Add/Edit Admin Modal -->
  <!-- Add/Edit Admin Modal -->
<div class="modal" id="adminModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Add New Admin</h3>
            <button class="close-btn" id="closeModal">&times;</button>
        </div>
        <div class="modal-body">
            <form id="adminForm">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Username *</label>
                        <input type="text" class="form-control" id="adminUsername" name="username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" id="adminEmail" name="email" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="adminFullName" name="full_name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select class="form-control" id="adminRole" name="role" required>
                            <option value="staff">Staff</option>
                            <option value="manager">Manager</option>
                            <option value="superadmin">Super Admin</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="password" class="form-control" id="adminPassword" name="password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" class="form-control" id="adminConfirmPassword" required>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
            <button type="submit" class="btn btn-primary" id="saveBtn" form="adminForm">Save Admin</button>
        </div>
    </div>
</div>
 <script>
        // Admin Management JavaScript
        class AdminManager {
            constructor() {
                this.admins = [];
                this.filteredAdmins = [];
                this.currentPage = 1;
                this.adminsPerPage = 6;
                this.editingAdmin = null;
                
                this.init();
            }

            async init() {
                await this.loadAdmins();
                this.bindEvents();
                this.renderAdmins();
                this.renderPagination();
            }

            async loadAdmins() {
                try {
                    const response = await fetch('adminAPI.php?action=getAll');
                    const data = await response.json();
                    this.admins = data;
                    this.filteredAdmins = [...this.admins];
                } catch (error) {
                    console.error('Error loading admins:', error);
                    this.showNotification('Failed to load admins', 'error');
                }
            }

            bindEvents() {
                // Search and Filter
                document.getElementById('searchInput')?.addEventListener('input', () => this.filterAdmins());
                document.getElementById('sortFilter')?.addEventListener('change', () => this.filterAdmins());
                document.getElementById('clearFilters')?.addEventListener('click', () => this.clearFilters());

                document.getElementById('addAdminBtn').addEventListener('click', () => this.openModal());
                document.getElementById('closeModal').addEventListener('click', () => this.closeModal());
                document.getElementById('cancelBtn').addEventListener('click', () => this.closeModal());
                document.getElementById('adminForm').addEventListener('submit', (e) => this.saveAdmin(e));
            }

          
    // Update filterAdmins to include all fields in search
    filterAdmins() {
        const searchTerm = document.getElementById('searchInput')?.value.toLowerCase();
        const sortFilter = document.getElementById('sortFilter')?.value;

        this.filteredAdmins = this.admins.filter(admin => {
            return admin.username.toLowerCase().includes(searchTerm) ||
                   admin.email.toLowerCase().includes(searchTerm) ||
                   (admin.full_name && admin.full_name.toLowerCase().includes(searchTerm)) ||
                   admin.role.toLowerCase().includes(searchTerm);
        });

        // Enhanced sorting
        switch(sortFilter) {
            case 'newest':
                this.filteredAdmins.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                break;
            case 'oldest':
                this.filteredAdmins.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
                break;
            case 'name_asc':
                this.filteredAdmins.sort((a, b) => (a.full_name || a.username).localeCompare(b.full_name || b.username));
                break;
            case 'name_desc':
                this.filteredAdmins.sort((a, b) => (b.full_name || b.username).localeCompare(a.full_name || a.username));
                break;
            case 'email_asc':
                this.filteredAdmins.sort((a, b) => a.email.localeCompare(b.email));
                break;
            case 'email_desc':
                this.filteredAdmins.sort((a, b) => b.email.localeCompare(a.email));
                break;
            case 'role_asc':
                this.filteredAdmins.sort((a, b) => a.role.localeCompare(b.role));
                break;
            case 'role_desc':
                this.filteredAdmins.sort((a, b) => b.role.localeCompare(a.role));
                break;
        }

        this.currentPage = 1;
        this.renderAdmins();
        this.renderPagination();
    }

            clearFilters() {
                document.getElementById('searchInput').value = '';
                document.getElementById('sortFilter').value = 'newest';
                this.filterAdmins();
            }

            renderAdmins() {
                const tbody = document.getElementById('customersTableBody');
                const startIndex = (this.currentPage - 1) * this.adminsPerPage;
                const endIndex = startIndex + this.adminsPerPage;
                const adminsToShow = this.filteredAdmins.slice(startIndex, endIndex);

                if (adminsToShow.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-user-shield"></i>
                                <h3>No administrators found</h3>
                                <p>Try adjusting your search or filter criteria</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = adminsToShow.map(admin => `
                    <tr>
                        <td>
                           
                                    <div class="admin-name">Admin #${admin.admin_id}</div>
                        </td>
                        <td>
                            <div>${admin.username}</div>
                        </td>
                        <td>
                            <div>${admin.full_name}</div>
                        </td>
                        <td>
                            <div>${admin.email}</div>
                        </td>
                          <td>
                            <div>${admin.role}</div>
                        </td>
                        <td>
                            <div class="table-actions">
                               
                                <button class="btn btn-sm btn-delete" onclick="adminManager.deleteAdmin(${admin.admin_id})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            renderPagination() {
                const pagination = document.getElementById('pagination');
                const totalPages = Math.ceil(this.filteredAdmins.length / this.adminsPerPage);

                if (totalPages <= 1) {
                    pagination.innerHTML = '';
                    return;
                }

                let paginationHTML = '';

                // Previous button
                if (this.currentPage > 1) {
                    paginationHTML += `<button class="page-btn" onclick="adminManager.goToPage(${this.currentPage - 1})">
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
                                        onclick="adminManager.goToPage(${i})">${i}</button>`;
                    } else if (i === this.currentPage - 2 || i === this.currentPage + 2) {
                        paginationHTML += `<span class="page-btn">...</span>`;
                    }
                }

                // Next button
                if (this.currentPage < totalPages) {
                    paginationHTML += `<button class="page-btn" onclick="adminManager.goToPage(${this.currentPage + 1})">
                        <i class="fas fa-chevron-right"></i>
                    </button>`;
                }

                pagination.innerHTML = paginationHTML;
            }

            goToPage(page) {
                this.currentPage = page;
                this.renderAdmins();
                this.renderPagination();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            openModal(admin = null) {
                this.editingAdmin = admin;
                const modal = document.getElementById('adminModal');
                const modalTitle = document.getElementById('modalTitle');
                const form = document.getElementById('adminForm');

                if (admin) {
                    modalTitle.textContent = 'Edit Admin';
                    this.populateForm(admin);
                } else {
                    modalTitle.textContent = 'Add New Admin';
                    form.reset();
                    // document.getElementById('adminCreatedAt').value = '';
                }

                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            closeModal() {
                const modal = document.getElementById('adminModal');
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
                this.editingAdmin = null;
            }

             populateForm(admin) {
        document.getElementById('adminUsername').value = admin.username;
        document.getElementById('adminEmail').value = admin.email;
        document.getElementById('adminFullName').value = admin.full_name || '';
        document.getElementById('adminRole').value = admin.role;
        
        // Don't populate password fields for security
        document.getElementById('adminPassword').required = false;
        document.getElementById('adminConfirmPassword').required = false;
    }

    async saveAdmin(e) {
        e.preventDefault();
        
        const formData = {
            username: document.getElementById('adminUsername').value,
            email: document.getElementById('adminEmail').value,
            full_name: document.getElementById('adminFullName').value,
            role: document.getElementById('adminRole').value,
            password: document.getElementById('adminPassword').value,
            confirmPassword: document.getElementById('adminConfirmPassword').value
        };

        // Validate password match
        if (formData.password !== formData.confirmPassword) {
            this.showNotification('Passwords do not match', 'error');
            return;
        }

        // Validate password strength
        if (formData.password.length < 8 && !this.editingAdmin) {
            this.showNotification('Password must be at least 8 characters', 'error');
            return;
        }

        // Validate email format
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
            this.showNotification('Please enter a valid email address', 'error');
            return;
        }

        try {
            let response;
            const payload = {
                username: formData.username,
                email: formData.email,
                full_name: formData.full_name,
                role: formData.role
            };

            if (this.editingAdmin) {
                // Update existing admin
                if (formData.password) {
                    payload.password = formData.password;
                }
                console.log(response)
                response = await fetch('adminAPI.php?action=update&id=' + this.editingAdmin.admin_id, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
            } else {
                // Add new admin
                payload.password = formData.password;
                response = await fetch('adminAPI.php?action=add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
            }

            const result = await response.json();
            if (result.success) {
                this.showNotification(result.message || 'Admin saved successfully', 'success');
                await this.loadAdmins();
                this.filterAdmins();
                this.closeModal();
            } else {
                this.showNotification(result.error || 'Failed to save admin', 'error');
            }
        } catch (error) {
            console.error('Error saving admin:', error);
            this.showNotification('Failed to save admin', 'error');
        }
    }

            async saveAdmin(e) {
                e.preventDefault();
                
                const username = document.getElementById('adminUsername').value;
                const password = document.getElementById('adminPassword').value;
                const confirmPassword = document.getElementById('adminConfirmPassword').value;

                // Validate password match
                if (password !== confirmPassword) {
                    this.showNotification('Passwords do not match', 'error');
                    return;
                }

                // Validate password strength (optional)
                if (password.length < 8 && !this.editingAdmin) {
                    this.showNotification('Password must be at least 8 characters', 'error');
                    return;
                }

                try {
                    let response;
                    if (this.editingAdmin) {
                        // Update existing admin
                        const formData = { username };
                        if (password) {
                            formData.password = password;
                        }
                        
                        response = await fetch('adminAPI.php?action=update&id=' + this.editingAdmin.admin_id, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(formData)
                        });
                    } else {
                        // Add new admin
                        response = await fetch('adminAPI.php?action=A', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ username, password })
                        });
                    }

                    const result = await response.json();
                    if (result.success) {
                        this.showNotification(result.message || 'Admin saved successfully', 'success');
                        await this.loadAdmins();
                        this.filterAdmins();
                        this.closeModal();
                    } else {
                        this.showNotification(result.error || 'Failed to save admin', 'error');
                    }
                } catch (error) {
                    console.error('Error saving admin:', error);
                    this.showNotification('Failed to save admin', 'error');
                }
            }

            async editAdmin(id) {
                try {
                    const response = await fetch(`adminAPI.php?action=getById&id=${id}`);
                    const admin = await response.json();
                    if (admin) {
                        this.openModal(admin);
                    }
                } catch (error) {
                    console.error('Error loading admin:', error);
                    this.showNotification('Failed to load admin', 'error');
                }
            }

            async deleteAdmin(id) {
                if (confirm('Are you sure you want to delete this admin? This action cannot be undone.')) {
                    try {
                        const response = await fetch(`adminAPI.php?action=delete&id=${id}`);
                        const result = await response.json();
                        if (result.success) {
                            this.showNotification('Admin deleted successfully', 'success');
                            await this.loadAdmins();
                            this.filterAdmins();
                        } else {
                            this.showNotification(result.error || 'Failed to delete admin', 'error');
                        }
                    } catch (error) {
                        console.error('Error deleting admin:', error);
                        this.showNotification('Failed to delete admin', 'error');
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
        }

        // Initialize Admin Manager
        const adminManager = new AdminManager();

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

        // Close modal when clicking outside
        document.getElementById('adminModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                adminManager.closeModal();
            }
        });
    </script>

<?php include 'footer.php'; ?>