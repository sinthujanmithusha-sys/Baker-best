<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Order Online";

// Get all active products
$products = getProducts();

// Initialize cart in session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart functionality
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;
    
    // Get product details
    $product = getProductById($product_id);
    
    if ($product) {
        $cart_item = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'total' => $product['price'] * $quantity,
            'image' => $product['image']
        ];
        
        // Check if product already in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] += $quantity;
                $item['total'] = $item['price'] * $item['quantity'];
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['cart'][] = $cart_item;
        }
        
        $success = "Product added to cart!";
    }
}

// Remove from cart
if (isset($_GET['remove_from_cart'])) {
    $remove_id = $_GET['remove_from_cart'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
}

// Update cart quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity <= 0) {
            // Remove item if quantity is 0
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id'] == $product_id) {
                    unset($_SESSION['cart'][$key]);
                    break;
                }
            }
        } else {
            // Update quantity
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $product_id) {
                    $item['quantity'] = $quantity;
                    $item['total'] = $item['price'] * $quantity;
                    break;
                }
            }
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
}

// Clear cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
}

// Calculate cart totals
$cart_total = 0;
$item_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['total'];
    $item_count += $item['quantity'];
}

// Process order form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    if (empty($_SESSION['cart'])) {
        $error = "Your cart is empty! Please add some products before placing order.";
    } else {
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $delivery_date = sanitizeInput($_POST['delivery_date']);
        $special_requests = sanitizeInput($_POST['special_requests']);
        $delivery_option = sanitizeInput($_POST['delivery_option']);
        
        // Build order details string
        $order_details = "Order Items:\n";
        foreach ($_SESSION['cart'] as $item) {
            $order_details .= "• {$item['name']} - Qty: {$item['quantity']} - Rs " . number_format($item['total'], 2) . "\n";
        }
        $order_details .= "\nTotal Amount: Rs " . number_format($cart_total, 2);
        
        if ($delivery_option == 'delivery') {
            $cart_total += 50; // Add delivery fee Rs 50 instead of $5
        }
        
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, phone, order_details, total_amount, delivery_date, special_requests, delivery_option) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdsss", $name, $email, $phone, $order_details, $cart_total, $delivery_date, $special_requests, $delivery_option);
        
        if ($stmt->execute()) {
            // Clear cart after successful order
            $_SESSION['cart'] = [];
            $order_success = true;
            $order_id = $stmt->insert_id;
        } else {
            $error = "Error placing order. Please try again.";
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="hero">
    <div class="container">
        <h1 class="handwritten">Order Online</h1>
        <p class="lead">Select your favorite baked goods and place your order</p>
    </div>
</section>

<!-- Order Process Steps -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <div class="order-steps">
                        <div class="step active">
                            <span class="step-number">1</span>
                            <span class="step-text">Select Products</span>
                        </div>
                        <div class="step <?php echo !empty($_SESSION['cart']) ? 'active' : ''; ?>">
                            <span class="step-number">2</span>
                            <span class="step-text">Review Order</span>
                        </div>
                        <div class="step <?php echo isset($order_success) ? 'active' : ''; ?>">
                            <span class="step-number">3</span>
                            <span class="step-text">Complete</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Message -->
<?php if(isset($order_success)): ?>
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-success">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fas fa-check-circle fa-5x text-success"></i>
                        </div>
                        <h2 class="text-success handwritten">Order Placed Successfully!</h2>
                        <p class="lead">Thank you for your order. We'll contact you soon to confirm.</p>
                        <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
                        <p><strong>Total Amount:</strong> Rs <?php echo number_format($cart_total, 2); ?></p>
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary me-3">Continue Shopping</a>
                            <a href="order.php" class="btn btn-outline-primary">Place Another Order</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php else: ?>

<div class="container-fluid">
    <div class="row">
        <!-- Product Selection -->
        <div class="col-lg-8">
            <section class="section-padding">
                <div class="container">
                    <h2 class="section-title text-start mb-4">Select Products</h2>
                    
                    <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <?php if ($products && $products->num_rows > 0): ?>
                            <?php while($product = $products->fetch_assoc()): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 product-card">
                                    <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                                         class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="height: 200px; object-fit: cover;"
                                         onerror="this.src='assets/images/products/default.jpg'">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <p class="card-text text-muted small"><?php echo htmlspecialchars($product['description']); ?></p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="price fw-bold text-brown">Rs <?php echo number_format($product['price'], 2); ?></span>
                                            <form method="POST" class="d-flex align-items-center">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <input type="number" name="quantity" value="1" min="1" max="10" 
                                                       class="form-control form-control-sm me-2" style="width: 70px;">
                                                <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-cart-plus"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center">
                                <p class="lead">No products available at the moment.</p>
                                <a href="contact.php" class="btn btn-primary">Contact Us</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>

        <!-- Shopping Cart -->
        <div class="col-lg-4">
            <section class="section-padding bg-light min-vh-100">
                <div class="container">
                    <div class="sticky-top" style="top: 100px;">
                        <h3 class="mb-4">
                            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                            <?php if($item_count > 0): ?>
                            <span class="badge bg-primary"><?php echo $item_count; ?></span>
                            <?php endif; ?>
                        </h3>
                        
                        <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <!-- Cart Items -->
                        <div class="cart-items mb-4">
                            <?php if(empty($_SESSION['cart'])): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Your cart is empty</p>
                                </div>
                            <?php else: ?>
                                <form method="POST" id="cartForm">
                                    <?php foreach($_SESSION['cart'] as $item): ?>
                                    <div class="cart-item card mb-2">
                                        <div class="card-body py-2">
                                            <div class="d-flex align-items-start">
                                                <img src="assets/images/products/<?php echo !empty($item['image']) ? $item['image'] : 'default.jpg'; ?>" 
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="flex-grow-1">
                                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                            <small class="text-muted">Rs <?php echo number_format($item['price'], 2); ?> each</small>
                                                        </div>
                                                        <div class="text-end">
                                                            <input type="number" name="quantities[<?php echo $item['id']; ?>]" 
                                                                   value="<?php echo $item['quantity']; ?>" min="0" max="10"
                                                                   class="form-control form-control-sm mb-1" style="width: 70px;">
                                                            <div class="fw-bold">Rs <?php echo number_format($item['total'], 2); ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="text-end mt-1">
                                                        <a href="?remove_from_cart=<?php echo $item['id']; ?>" class="text-danger small">
                                                            <i class="fas fa-trash"></i> Remove
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <div class="d-grid gap-2 mt-3">
                                        <button type="submit" name="update_cart" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-sync-alt me-1"></i>Update Cart
                                        </button>
                                        <button type="submit" name="clear_cart" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Are you sure you want to clear your cart?')">
                                            <i class="fas fa-trash me-1"></i>Clear Cart
                                        </button>
                                    </div>
                                </form>

                                <!-- Cart Summary -->
                                <div class="cart-summary mt-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>Rs <?php echo number_format($cart_total, 2); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery Fee:</span>
                                        <span id="deliveryFee">Rs 0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold fs-5">
                                        <span>Total:</span>
                                        <span id="cartTotal">Rs <?php echo number_format($cart_total, 2); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Checkout Form -->
                        <?php if(!empty($_SESSION['cart'])): ?>
                        <div class="checkout-form">
                            <h5 class="mb-3">Delivery Information</h5>
                            <form method="POST" id="orderForm">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="delivery_date" class="form-label">Preferred Date *</label>
                                    <input type="date" class="form-control" id="delivery_date" name="delivery_date" 
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Delivery Option *</label>
                                    <div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="delivery_option" 
                                                   id="pickup" value="pickup" checked onchange="updateTotal()">
                                            <label class="form-check-label" for="pickup">
                                                Pickup (Free)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="delivery_option" 
                                                   id="delivery" value="delivery" onchange="updateTotal()">
                                            <label class="form-check-label" for="delivery">
                                                Delivery (+Rs 50.00)
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="special_requests" class="form-label">Special Requests</label>
                                    <textarea class="form-control" id="special_requests" name="special_requests" 
                                              rows="3" placeholder="Allergies, custom instructions, etc."></textarea>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="place_order" class="btn btn-success btn-lg">
                                        <i class="fas fa-check me-2"></i>Place Order - Rs <span id="finalTotal"><?php echo number_format($cart_total, 2); ?></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function updateTotal() {
    const subtotal = <?php echo $cart_total; ?>;
    const deliveryFee = document.getElementById('delivery').checked ? 50 : 0; // Rs 50 instead of $5
    const total = subtotal + deliveryFee;
    
    document.getElementById('deliveryFee').textContent = 'Rs ' + deliveryFee.toFixed(2);
    document.getElementById('cartTotal').textContent = 'Rs ' + total.toFixed(2);
    document.getElementById('finalTotal').textContent = total.toFixed(2);
}

// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('delivery_date').min = today;
    
    // Initialize delivery fee display
    updateTotal();
});
</script>

<style>
.order-steps {
    display: flex;
    gap: 2rem;
    align-items: center;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}
.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #6c757d;
}
.step.active .step-number {
    background: var(--primary-brown);
    color: white;
}
.step-text {
    font-size: 0.9rem;
    color: #6c757d;
}
.step.active .step-text {
    color: var(--primary-brown);
    font-weight: bold;
}
.product-card {
    transition: transform 0.2s ease;
}
.product-card:hover {
    transform: translateY(-5px);
}
.cart-item {
    border-left: 3px solid var(--primary-brown);
}
.min-vh-100 {
    min-height: 100vh;
}
</style>

<?php include 'includes/footer.php'; ?>