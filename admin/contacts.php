<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle mark as read
if (isset($_GET['mark_read'])) {
    $contact_id = $_GET['mark_read'];
    $stmt = $conn->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $contact_id);
    $stmt->execute();
    $success = "Message marked as read!";
}

// Handle delete
if (isset($_GET['delete'])) {
    $contact_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $contact_id);
    $stmt->execute();
    $success = "Message deleted successfully!";
}

// Get contacts
$contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Contacts - Baker Best</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">
    <!-- Admin Navigation -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand handwritten" href="dashboard.php">
                <i class="fas fa-crown me-2"></i>Baker Best Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?php echo $_SESSION['admin_username']; ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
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
                            <a class="nav-link active" href="contacts.php">
                                <i class="fas fa-envelope me-2"></i>Contacts
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Contacts</h1>
                </div>

                <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Contacts Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($contacts->num_rows > 0): ?>
                                        <?php while($contact = $contacts->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $contact['id']; ?></td>
                                            <td><?php echo $contact['name']; ?></td>
                                            <td><?php echo $contact['email']; ?></td>
                                            <td><?php echo $contact['subject']; ?></td>
                                            <td><?php echo substr($contact['message'], 0, 50) . '...'; ?></td>
                                            <td><?php echo date('M j, Y', strtotime($contact['created_at'])); ?></td>
                                            <td>
                                                <?php if($contact['is_read']): ?>
                                                    <span class="badge bg-success">Read</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Unread</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $contact['id']; ?>">
                                                    View
                                                </button>
                                                <?php if(!$contact['is_read']): ?>
                                                <a href="contacts.php?mark_read=<?php echo $contact['id']; ?>" class="btn btn-sm btn-success">Mark Read</a>
                                                <?php endif; ?>
                                                <a href="contacts.php?delete=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                            </td>
                                        </tr>

                                        <!-- Message Modal -->
                                        <div class="modal fade" id="messageModal<?php echo $contact['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Message from <?php echo $contact['name']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <p><strong>Name:</strong> <?php echo $contact['name']; ?></p>
                                                                <p><strong>Email:</strong> <?php echo $contact['email']; ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($contact['created_at'])); ?></p>
                                                                <p><strong>Status:</strong> 
                                                                    <?php if($contact['is_read']): ?>
                                                                        <span class="badge bg-success">Read</span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-warning">Unread</span>
                                                                    <?php endif; ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <h6>Subject</h6>
                                                            <p><?php echo $contact['subject']; ?></p>
                                                        </div>
                                                        <div>
                                                            <h6>Message</h6>
                                                            <p><?php echo nl2br($contact['message']); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <?php if(!$contact['is_read']): ?>
                                                        <a href="contacts.php?mark_read=<?php echo $contact['id']; ?>" class="btn btn-success">Mark as Read</a>
                                                        <?php endif; ?>
                                                        <a href="mailto:<?php echo $contact['email']; ?>?subject=Re: <?php echo urlencode($contact['subject']); ?>" class="btn btn-primary">Reply</a>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No messages found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>