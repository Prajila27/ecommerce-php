<?php
// Enable error reporting (for development only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

try {
    // Include connection
    require __DIR__ . '/connection.php';
    
    // Verify connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        throw new Exception("Invalid or empty JSON input");
    }

    // Validate required fields
    $required = ['name', 'sku', 'price', 'stock', 'status'];
    foreach ($required as $field) {
        if (!isset($input[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Sanitize and validate data
    $name = trim($input['name']);
    $sku = trim($input['sku']);
    $price = (float)$input['price'];
    $quantity = (int)$input['stock'];
    $status = in_array($input['status'], ['active', 'inactive']) ? $input['status'] : 'inactive';
    $description = trim($input['description'] ?? '');

    if (empty($name) || empty($sku)) {
        throw new Exception("Name and SKU cannot be empty");
    }

    if ($price <= 0) {
        throw new Exception("Price must be greater than 0");
    }

    if ($quantity < 0) {
        throw new Exception("Stock cannot be negative");
    }

    if (isset($input['id'])) {
        // Update existing product
        $id = (int)$input['id'];
        $stmt = $conn->prepare("UPDATE products SET product_name=?, sku=?, price=?, quantity=?, status=?, description=? WHERE product_id=?");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ssdissi", $name, $sku, $price, $quantity, $status, $description, $id);
    } else {
        // Insert new product
        $stmt = $conn->prepare("INSERT INTO products (product_name, sku, price, quantity, status, description) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ssdiss", $name, $sku, $price, $quantity, $status, $description);
    }

    $success = $stmt->execute();
    
    if (!$success) {
        throw new Exception("Database operation failed: " . $stmt->error);
    }

    $response = ['success' => true];
    if (!isset($input['id'])) {
        $response['id'] = $stmt->insert_id;
    }

    $stmt->close();
    $conn->close();

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(400); // Bad request
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => $e->getFile() . ':' . $e->getLine()
    ]);
}