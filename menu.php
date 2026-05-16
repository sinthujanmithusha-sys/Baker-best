<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Menu";
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="hero">
    <div class="container">
        <h1 class="handwritten">Our Menu</h1>
        <p class="lead">Freshly baked delights for every occasion</p>
    </div>
</section>

<!-- Menu Navigation
<section class="py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav>
                    <div class="nav nav-pills justify-content-center" id="menuTabs" role="tablist">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">All Items</button>
                        <button class="nav-link" id="bread-tab" data-bs-toggle="tab" data-bs-target="#bread" type="button">Artisan Breads</button>
                        <button class="nav-link" id="pastries-tab" data-bs-toggle="tab" data-bs-target="#pastries" type="button">Pastries</button>
                        <button class="nav-link" id="cakes-tab" data-bs-toggle="tab" data-bs-target="#cakes" type="button">Cakes & Desserts</button>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</section> -->

<!-- Menu Content -->
<section class="section-padding">
    <div class="container">
        <div class="tab-content" id="menuTabsContent">
            <!-- All Items -->
            <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                <h2 class="section-title">All Products</h2>
                <div class="row">
                    <?php
                    $products = getProducts();
                    if ($products && $products->num_rows > 0) {
                        while($product = $products->fetch_assoc()) {
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 menu-item-card">
                            <!-- Product Image -->
                            <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='assets/images/products/default.jpg'">
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <span class="price text-brown fw-bold">Rs <?php echo number_format($product['price'], 2); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($product['description']); ?></p>
                                <small class="text-muted">Category: <?php echo htmlspecialchars(ucfirst($product['category'])); ?></small>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center'>No products available.</p></div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Bread Category -->
            <div class="tab-pane fade" id="bread" role="tabpanel" aria-labelledby="bread-tab">
                <h2 class="section-title">Artisan Breads</h2>
                <div class="row">
                    <?php
                    $bread_products = getProductsByCategory('bread');
                    if ($bread_products && $bread_products->num_rows > 0) {
                        while($product = $bread_products->fetch_assoc()) {
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 menu-item-card">
                            <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='assets/images/products/default.jpg'">
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <span class="price text-brown fw-bold">Rs <?php echo number_format($product['price'], 2); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($product['description']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center'>No bread products available.</p></div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Pastries Category -->
            <div class="tab-pane fade" id="pastries" role="tabpanel" aria-labelledby="pastries-tab">
                <h2 class="section-title">Pastries</h2>
                <div class="row">
                    <?php
                    $pastry_products = getProductsByCategory('pastries');
                    if ($pastry_products && $pastry_products->num_rows > 0) {
                        while($product = $pastry_products->fetch_assoc()) {
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 menu-item-card">
                            <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='assets/images/products/default.jpg'">
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <span class="price text-brown fw-bold">Rs <?php echo number_format($product['price'], 2); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($product['description']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center'>No pastry products available.</p></div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Cakes Category -->
            <div class="tab-pane fade" id="cakes" role="tabpanel" aria-labelledby="cakes-tab">
                <h2 class="section-title">Cakes & Desserts</h2>
                <div class="row">
                    <?php
                    $cake_products = getProductsByCategory('cakes');
                    if ($cake_products && $cake_products->num_rows > 0) {
                        while($product = $cake_products->fetch_assoc()) {
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 menu-item-card">
                            <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='assets/images/products/default.jpg'">
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <span class="price text-brown fw-bold">Rs <?php echo number_format($product['price'], 2); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($product['description']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center'>No cake products available.</p></div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.menu-item-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.menu-item-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.price {
    font-size: 1.2rem;
    color: #8B4513;
}

.card-img-top {
    border-bottom: 1px solid #eee;
}

.nav-pills .nav-link.active {
    background-color: var(--primary-brown);
    color: white;
}

.nav-pills .nav-link {
    color: var(--primary-brown);
    border: 1px solid var(--primary-brown);
    margin: 0 5px;
}
</style>

<?php include 'includes/footer.php'; ?>