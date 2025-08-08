<?php
function getTotalProducts() {
    // Include the database connection
    require 'connection.php';

    // SQL query to count products
    $sql = "SELECT COUNT(*) AS total FROM products";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        $total = $row['total'];
    } else {
        $total = 0;
    }

    // Close the connection
    $conn->close();

    return $total;
}

?>
