<?php
require 'adminFunctions.php';

$action = $_GET['action'] ?? '';

switch($action) {
    case 'getAll':
        echo json_encode(getAllAdmins());
        break;
    case 'getById':
        $id = intval($_GET['id'] ?? 0);
        echo json_encode(getAdminById($id));
        break;
 case 'add':
    $data = json_decode(file_get_contents('php://input'), true);
    echo json_encode(addAdmin($data));
    break;
    case 'update':
        $id = intval($_GET['id'] ?? 0);
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode(updateAdmin($id, $data));
        break;
    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        echo json_encode(deleteAdmin($id));
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
