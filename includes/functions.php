<?php
function getProducts($category = null) {
    global $conn;
    
    $sql = "SELECT * FROM products WHERE is_active = 1";
    if ($category) {
        $sql .= " AND category = ?";
    }
    $sql .= " ORDER BY created_at DESC";
    
    if ($category) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $category);
        $stmt->execute();
        return $stmt->get_result();
    } else {
        return $conn->query($sql);
    }
}

function getFeaturedProducts($limit = 3) {
    global $conn;
    
    $sql = "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result();
}

function getProductById($id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getOrders($status = null) {
    global $conn;
    
    $sql = "SELECT * FROM orders";
    if ($status) {
        $sql .= " WHERE status = ?";
    }
    $sql .= " ORDER BY created_at DESC";
    
    if ($status) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        return $stmt->get_result();
    } else {
        return $conn->query($sql);
    }
}

function getContacts($unread_only = false) {
    global $conn;
    
    $sql = "SELECT * FROM contacts";
    if ($unread_only) {
        $sql .= " WHERE is_read = 0";
    }
    $sql .= " ORDER BY created_at DESC";
    
    return $conn->query($sql);
}
?>