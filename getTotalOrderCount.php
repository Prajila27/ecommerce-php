<?php
// getTotalOrderCount.php
function getTotalOrderCount() {
    try {
        require 'connection.php'; // Include your database connection
        
        // Prepare the SQL statement
        $stmt = $conn->prepare("SELECT COUNT(*) AS total_orders FROM orders");
        
        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . $conn->error);
        }
        
        // Execute the query
        if (!$stmt->execute()) {
            throw new Exception("Failed to execute query: " . $stmt->error);
        }
        
        // Get the result
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        // Close the statement
        $stmt->close();
        
        // Return the count
        return (int)$row['total_orders'];
        
    } catch (Exception $e) {
        // Log the error
        error_log("Error getting order count: " . $e->getMessage());
        
        // Return 0 or handle the error as needed
        return 0;
    }
}
?>