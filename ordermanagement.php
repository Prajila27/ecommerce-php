
<?php 
$pageTitle = "Order Management";
require_once "getTotalOrderCount.php";
require_once 'order_functions.php';
try {
    $totalOrders = getTotalOrderCount();
    $deliveredOrders = getDeliveredOrders();
    $allOrders = getAllOrders();
} catch (Exception $e) {
    $totalOrders = 0;
    $errorMessage = "Could not load order count";
}
?>
<style>
      .product-container {
                padding: 30px;
                flex: 1;
            }
      .page-header {
                display: flex;
                justify-content: between;
                align-items: center;
                margin-bottom: 30px;
                gap: 20px;
            }
         .page-title {
                font-size: 32px;
                font-weight: 700;
                color: #2c3e50;
                margin-bottom: 8px;
            }

            .page-subtitle {
                color: #6c757d;
                font-size: 16px;
            }
               .btn {
                padding: 12px 24px;
                border: none;
                border-radius: 10px;
                cursor: pointer;
                font-weight: 600;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 8px;
                transition: all 0.3s ease;
                text-decoration: none;
            }

            .btn-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            }
</style>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?> 
<div class="main-content">
<?php include 'TopBar.php'; ?> 

    <div class="product-container">
        <div class="page-header">
            <div>
            <h2 class="page-title">Orders</h2>
            <p class="page-subtitle">Manage your Orders</p>

        </div>
        </div>
    <div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Order</h3>
            <p><?php echo number_format($totalOrders); ?></p>
        </div>
        <div class="stat-card">
            <h3>Delivered</h3>
            <p><?php echo number_format(count($deliveredOrders)); ?></p>
        </div>
    </div>

    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Grand Total</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
       <?php if (is_array($allOrders) && isset($allOrders['error'])): ?>
    <tr><td colspan="5">Error loading orders: <?php echo htmlspecialchars($allOrders['error']); ?></td></tr>
<?php elseif (is_array($allOrders) && !empty($allOrders)): ?>
    <?php foreach ($allOrders as $order): ?>
        <tr>
           <td>
                <div class="product-info">
                    <div class="product-img">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="product-name">Order #<?php echo htmlspecialchars($order['order_id']); ?></div>
                </div>
            </td>
            <td><?php echo htmlspecialchars($order['name'] ?? 'Unknown'); ?></td>
            <td class="sales-count"><?php echo htmlspecialchars($order['status']); ?></td>
            <td class="revenue">$<?php echo number_format($order['grand_total'], 2); ?></td>
            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($order['order_date']))); ?></td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="5">No orders found.</td></tr>
<?php endif; ?>

        </tbody>
    </table>
</div>



</div>

