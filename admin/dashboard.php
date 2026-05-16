<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Get counts for dashboard
$products_count = $conn->query("SELECT COUNT(*) as count FROM products WHERE is_active = 1")->fetch_assoc()['count'];
$orders_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$contacts_count = $conn->query("SELECT COUNT(*) as count FROM contacts")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baker Best</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-sidebar {
            background: linear-gradient(135deg, #654321, #8B4513);
            color: white;
            min-height: 100vh;
            padding: 0;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 0;
            border-left: 3px solid transparent;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: white;
        }
        .admin-navbar {
            background: #343a40;
            border-bottom: 1px solid #dee2e6;
        }
        .stats-card {
            border-left: 4px solid;
        }
        .stats-card.primary { border-left-color: #4e73df; }
        .stats-card.success { border-left-color: #1cc88a; }
        .stats-card.warning { border-left-color: #f6c23e; }
        .stats-card.info { border-left-color: #36b9cc; }
    </style>
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-dark admin-navbar">
        <div class="container-fluid">
            <a class="navbar-brand handwritten" href="dashboard.php">
                <i class="fas fa-crown me-2"></i>Baker Best Admin
            </a>
            <div class="navbar-nav ms-auto">
                <div class="d-flex align-items-center">
                    <span class="navbar-text me-3">
                        Welcome, <?php echo $_SESSION['admin_username']; ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">
                                <i class="fas fa-bread-slice me-2"></i>Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="orders.php">
                                <i class="fas fa-shopping-cart me-2"></i>Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contacts.php">
                                <i class="fas fa-envelope me-2"></i>Messages
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link" href="../index.php" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>View Website
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard Overview</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="btn btn-sm btn-outline-secondary"><?php echo date('F j, Y'); ?></span>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Products</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $products_count; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-bread-slice fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Orders</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $orders_count; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Pending Orders</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pending_orders; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Messages</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $contacts_count; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-envelope fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-shopping-cart me-2"></i>Recent Orders
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php
                                $recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
                                if ($recent_orders->num_rows > 0) {
                                    while($order = $recent_orders->fetch_assoc()) {
                                        $badge_color = '';
                                        switch($order['status']) {
                                            case 'pending': $badge_color = 'bg-warning'; break;
                                            case 'confirmed': $badge_color = 'bg-info'; break;
                                            case 'completed': $badge_color = 'bg-success'; break;
                                            case 'cancelled': $badge_color = 'bg-danger'; break;
                                        }
                                        echo "<div class='d-flex justify-content-between align-items-center mb-3 p-2 border rounded'>
                                                <div>
                                                    <strong class='d-block'>{$order['customer_name']}</strong>
                                                    <small class='text-muted'>{$order['email']}</small>
                                                </div>
                                                <span class='badge $badge_color'>{$order['status']}</span>
                                              </div>";
                                    }
                                } else {
                                    echo "<p class='text-center text-muted py-3'><i class='fas fa-inbox me-2'></i>No orders yet</p>";
                                }
                                ?>
                                <div class="text-center mt-3">
                                    <a href="orders.php" class="btn btn-sm btn-primary">
                                        <i class="fas fa-list me-1"></i>View All Orders
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-envelope me-2"></i>Recent Messages
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php
                                $recent_contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
                                if ($recent_contacts->num_rows > 0) {
                                    while($contact = $recent_contacts->fetch_assoc()) {
                                        $read_status = $contact['is_read'] ? 
                                            '<span class="badge bg-success">Read</span>' : 
                                            '<span class="badge bg-warning">Unread</span>';
                                        echo "<div class='mb-3 p-2 border rounded'>
                                                <div class='d-flex justify-content-between align-items-start'>
                                                    <strong class='d-block'>{$contact['name']}</strong>
                                                    $read_status
                                                </div>
                                                <small class='text-muted d-block'>{$contact['subject']}</small>
                                                <small class='text-muted'>" . substr($contact['message'], 0, 60) . "...</small>
                                              </div>";
                                    }
                                } else {
                                    echo "<p class='text-center text-muted py-3'><i class='fas fa-envelope me-2'></i>No messages yet</p>";
                                }
                                ?>
                                <div class="text-center mt-3">
                                    <a href="contacts.php" class="btn btn-sm btn-primary">
                                        <i class="fas fa-inbox me-1"></i>View All Messages
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>