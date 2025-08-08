<?php
require 'connection.php';

/**
 * Get undelivered orders (pending + processing + shipped)
 * @return array List of undelivered orders
 */
function getUndeliveredOrders() {
    global $conn;
    
    $orders = [];
    try {
        $query = "
            SELECT o.*, c.customer_name 
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            WHERE o.status IN ('pending', 'processing', 'shipped')
            ORDER BY o.order_date DESC
        ";
        
        $stmt = $conn->prepare($query);
        
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        $stmt->close();
    } catch (Exception $e) {
        error_log("Error fetching undelivered orders: " . $e->getMessage());
        // You might want to return the error message for debugging
        return ['error' => $e->getMessage()];
    }
    
    return $orders;
}

/**
 * Get delivered orders
 * @return array List of delivered orders
 */
function getDeliveredOrders() {
    global $conn;
    
    $orders = [];
    try {
        $query = "
            SELECT o.*, c.customer_name 
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            WHERE o.status = 'delivered'
            ORDER BY o.order_date DESC
        ";
        
        $stmt = $conn->prepare($query);
        
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        $stmt->close();
    } catch (Exception $e) {
        error_log("Error fetching delivered orders: " . $e->getMessage());
        return ['error' => $e->getMessage()];
    }
    
    return $orders;
}

function getAllOrders() {
    global $conn;
    
    $orders = [];
    try {
        $query = "
            SELECT o.*, c.name 
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            ORDER BY o.order_date DESC
        ";
        
        $stmt = $conn->prepare($query);
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        $stmt->close();
    } catch (Exception $e) {
        error_log("Error fetching all orders: " . $e->getMessage());
        return ['error' => $e->getMessage()];
    }
    
    return $orders;
}
?>