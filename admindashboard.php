<?php
$pageTitle = "Welcome to Admin Dashboard";
require 'getTotalProducts.php';

$totalProducts = getTotalProducts();
?>



<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?> 
<div class="main-content">
<?php include 'TopBar.php'; ?> 

        
     

        <!-- Stats Cards -->
        <div class="stats-container">
     <div class="stat-card">
        <h3>Total Product</h3>
        <p><?php echo $totalProducts; ?></p>
      </div>

            <div class="stat-card">
                <h3>New Customer</h3>
                <p>56</p>
            </div>
            <div class="stat-card">
                <h3>Total Orders</h3>
                <p>324</p>
            </div>
            <div class="stat-card">
                <h3>Product Sales</h3>
                <p>$12,845</p>
            </div>
        </div>

        <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Sales</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="product-info">
                            <div class="product-img">
                                <i class="fas fa-headphones"></i>
                            </div>
                            <div>
                                <div class="product-name">Wireless Earbuds Pro</div>
                                <div class="product-id">ID: 101</div>
                            </div>
                        </div>
                    </td>
                    <td class="sales-count">245</td>
                    <td class="revenue">$12,250</td>
                </tr>
                <tr>
                    <td>
                        <div class="product-info">
                            <div class="product-img">
                                <i class="fas fa-smartwatch"></i>
                            </div>
                            <div>
                                <div class="product-name">Smart Watch X3</div>
                                <div class="product-id">ID: 102</div>
                            </div>
                        </div>
                    </td>
                    <td class="sales-count">189</td>
                    <td class="revenue">$9,450</td>
                </tr>
                <tr>
                    <td>
                        <div class="product-info">
                            <div class="product-img">
                                <i class="fas fa-speaker"></i>
                            </div>
                            <div>
                                <div class="product-name">Bluetooth Speaker</div>
                                <div class="product-id">ID: 103</div>
                            </div>
                        </div>
                    </td>
                    <td class="sales-count">156</td>
                    <td class="revenue">$7,800</td>
                </tr>
                <tr>
                    <td>
                        <div class="product-info">
                            <div class="product-img">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div>
                                <div class="product-name">Phone Case Ultra</div>
                                <div class="product-id">ID: 104</div>
                            </div>
                        </div>
                    </td>
                    <td class="sales-count">132</td>
                    <td class="revenue">$2,640</td>
                </tr>
                <tr>
                    <td>
                        <div class="product-info">
                            <div class="product-img">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div>
                                <div class="product-name">Wireless Charger</div>
                                <div class="product-id">ID: 105</div>
                            </div>
                        </div>
                    </td>
                    <td class="sales-count">98</td>
                    <td class="revenue">$2,940</td>
                </tr>
            </tbody>
        </table>
    </div>

        <!-- Footer -->
        <div class="footer">
            2025 © InfinityWaves. All Rights Reserved
        </div>
    </div>

    <!-- User Dropdown Menu (hidden by default) -->
    <div class="dropdown-menu" style="display: none;">
        <div class="dropdown-item"><i class="fas fa-user"></i> Profile</div>
        <div class="dropdown-item"><i class="fas fa-cog"></i> Settings</div>
        <div class="dropdown-item"><i class="fas fa-question-circle"></i> Support</div>
        <div class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</div>
    </div>
    
</body>
</html>