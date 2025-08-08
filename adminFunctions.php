<?php
require 'connection.php';

/**
 * Get all admins
 */
function getAllAdmins() {
    global $conn;
    $admins = [];

    $sql = "SELECT admin_id, username, full_name, email, role, created_at FROM admin ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $admins[] = $row;
        }
    }
    return $admins;
}

/**
 * Get admin by ID
 */
function getAdminById($id) {
    global $conn;

    $stmt = $conn->prepare("SELECT admin_id, username, full_name, email, role, created_at FROM admin WHERE admin_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    return null;
}

/**
 * Add new admin
 * $data = ['username' => '', 'password' => '', 'full_name' => '', 'email' => '', 'role' => '']
 */
function addAdmin($data) {
    global $conn;

    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin (username, password, full_name, email, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $data['username'], $hashedPassword, $data['full_name'], $data['email'], $data['role']);

    if ($stmt->execute()) {
        return ['success' => true, 'admin_id' => $stmt->insert_id];
    } else {
        return ['success' => false, 'error' => $stmt->error];
    }
}

/**
 * Update admin
 * $data = ['username' => '', 'password' => '', 'full_name' => '', 'email' => '', 'role' => '']
 */
function updateAdmin($id, $data) {
    global $conn;

    if (!empty($data['password'])) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admin SET username = ?, password = ?, full_name = ?, email = ?, role = ? WHERE admin_id = ?");
        $stmt->bind_param("sssssi", $data['username'], $hashedPassword, $data['full_name'], $data['email'], $data['role'], $id);
    } else {
        $stmt = $conn->prepare("UPDATE admin SET username = ?, full_name = ?, email = ?, role = ? WHERE admin_id = ?");
        $stmt->bind_param("ssssi", $data['username'], $data['full_name'], $data['email'], $data['role'], $id);
    }

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false, 'error' => $stmt->error];
    }
}

/**
 * Delete admin
 */
function deleteAdmin($id) {
    global $conn;

    $stmt = $conn->prepare("DELETE FROM admin WHERE admin_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false, 'error' => $stmt->error];
    }
}

/**
 * Sign in admin by email and password
 */
function signinAdmin($email, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT admin_id, username, email, password, full_name, role FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['username'] = $admin['username'];
                $_SESSION['email'] = $admin['email'];
                $_SESSION['full_name'] = $admin['full_name'];
                $_SESSION['role'] = $admin['role'];
                $_SESSION['logged_in'] = true;

                return ['success' => true, 'admin' => $admin];
            } else {
                return ['success' => false, 'error' => 'Invalid password'];
            }
        } else {
            return ['success' => false, 'error' => 'Admin account not found'];
        }
    }
    return ['success' => false, 'error' => 'Database error: ' . $stmt->error];
}
?>
