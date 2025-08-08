<?php 
header('Content-Type: application/json'); // <- important!
require 'connection.php';
        $action = $_GET['action'] ?? '';

switch ($action) {
    case 'getAll':
        echo json_encode(['success' => true, 'customers' => getAllCustomers()]);
        break;
        
    case 'getById':
        $id = $_GET['id'] ?? 0;
        echo json_encode(getCustomerById($id));
        break;
        
    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode(addCustomer($data));
        break;
        
    case 'update':
        $id = $_GET['id'] ?? 0;
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode(updateCustomer($id, $data));
        break;
        
    case 'delete':
        $id = $_GET['id'] ?? 0;
        echo json_encode(deleteCustomer($id));
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function getAllCustomers() {
    global $conn;
    $customers = [];

    $result = $conn->query("SELECT * FROM customers ORDER BY created_at DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }
    }
    return $customers;
}
function deleteCustomer($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = :id");
    return $stmt->execute([':id' => $id]);
}
function getCustomerById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>