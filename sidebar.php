<!-- sidebar.php -->
<?php
// Get the current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- <link rel="stylesheet" href="global.css"> -->

<div class="sidebar">
    <div class="logo">InfinityWaves</div>
    <div class="nav-menu">
        <div class="nav-item <?php echo ($current_page == 'admindashboard.php') ? 'active' : ''; ?>">
            <a href="admindashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </div>
        <div class="nav-item <?php echo ($current_page == 'productManagementV2.php') ? 'active' : ''; ?>">
            <a href="productManagementV2.php">
                <i class="fas fa-box"></i> Product Management
            </a>
        </div>
        <div class="nav-item <?php echo ($current_page == 'ordermanagement.php') ? 'active' : ''; ?>">
            <a href="ordermanagement.php">
                <i class="fas fa-shopping-cart"></i> Order Management
            </a>
        </div>
        <div class="nav-item <?php echo ($current_page == 'customermanagement.php') ? 'active' : ''; ?>">
            <a href="customermanagement.php">
                <i class="fas fa-user-friends"></i> Customer Management
            </a>
        </div>
        <div class="nav-item <?php echo ($current_page == 'usermanagement.php') ? 'active' : ''; ?>">
            <a href="usermanagement.php">
                <i class="fas fa-chart-bar"></i> User Management
            </a>
        </div>
        <hr class="nav-divider">
        <div class="bottom-nav">
            <div class="nav-item <?php echo ($current_page == 'support.php') ? 'active' : ''; ?>">
                <a href="support.php">
                    <i class="fas fa-question-circle"></i> Support
                </a>
            </div>
            <div class="nav-item <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
                <a href="settings.php">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </div>
            <div class="nav-item">
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>