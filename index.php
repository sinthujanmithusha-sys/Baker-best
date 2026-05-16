<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$page_title = "Home";
// Get only 3 featured products for home page
$featured_products = getFeaturedProducts(3);
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1 class="handwritten">Welcome to Baker Best</h1>
        <p class="lead">Artisan Bakery • Fresh Daily • Made with Love</p>
        <p>Experience the warmth of traditional baking with a modern twist</p>
        <div class="mt-4">
            <a href="menu.php" class="btn btn-primary btn-lg me-3">View Menu</a>
            <a href="order.php" class="btn btn-outline-light btn-lg">Order Online</a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Our Specialties</h2>
        <p class="text-center lead mb-5">A taste of our most popular creations</p>
        <div class="row">
            <?php if ($featured_products && $featured_products->num_rows > 0): ?>
                <?php while($product = $featured_products->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 product-card">
                        <img src="assets/images/products/<?php echo !empty($product['image']) ? $product['image'] : 'default.jpg'; ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>"
                             style="height: 250px; object-fit: cover;"
                             onerror="this.src='assets/images/products/default.jpg'">
                        <div class="card-body">
                            <h5 class="card-title handwritten"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="price text-brown fw-bold">Rs <?php echo number_format($product['price'], 2); ?></p>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <!-- View All Products Button -->
                <div class="col-12 text-center mt-4">
                    <a href="menu.php" class="btn btn-primary btn-lg">View Full Menu</a>
                </div>
                
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="lead">No featured products available at the moment.</p>
                    <a href="menu.php" class="btn btn-primary me-3">View Full Menu</a>
                    <a href="contact.php" class="btn btn-outline-primary">Contact Us</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="section-title text-start">Our Story</h2>
                <p>Baker Best began as a small family dream in 2010. With generations of baking expertise, we've been serving our community with love and the finest baked goods.</p>
                <p>Every product we make tells a story of tradition, quality, and passion for the art of baking.</p>
                <a href="aboutus.php" class="btn btn-primary">Learn More About Us</a>
            </div>
            <div class="col-md-6">
                <img src="assets\images\our bakery.webp" class="img-fluid rounded" alt="Our Bakery" style="height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- chef Feed -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Follow Us @BakerBest</h2>
            <h2 class="section-title">Our Chefs</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="instagram-post">
                        <img src="assets/images/chef5.jpg" class="img-fluid rounded" alt="Fresh baked buns">
                        <div class="chef-overlay">
                            <div class="chef-name">Chef Mitharsa</div>
                            <div class="chef-role">Founder & Bread Maker</div>
                            <div class="chef-bio">Mitharsa specializes in artisanal bread making, using traditional techniques and sourdough.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="instagram-post">
                        <img src="assets/images/chef2.jpg" class="img-fluid rounded" alt="Fresh baked buns">
                        <div class="chef-overlay">
                            <div class="chef-name">Chef Thanugika</div>
                            <div class="chef-role">Pastry Specialist</div>
                            <div class="chef-bio">With over 10 years of experience,thanugika creates the most delicate pastries and desserts.</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 col-6 mb-4">
                    <div class="instagram-post">
                        <img src="assets/images/chef3.jpg" class="img-fluid rounded" alt="Fresh baked buns">
                        <div class="chef-overlay">
                            <div class="chef-name">Chef Samantha</div>
                            <div class="chef-role">Cake Artist</div>
                            <div class="chef-bio">Samantha's creative cake designs have won multiple awards in international competitions.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="instagram-post">
                        <img src="assets/images/chef7.jpg" class="img-fluid rounded" alt="Fresh baked buns">
                        <div class="chef-overlay">
                            <div class="chef-name">Chef krithishetty</div>
                            <div class="chef-role">Head Baker</div>
                            <div class="chef-bio">krithishetty leads our team with 15 years of experience in French baking techniques.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>










<style>
.product-card {
    transition: transform 0.3s ease;
    border: none;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

.instagram-post {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
}

.instagram-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(139, 69, 19, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
    font-size: 2rem;
}

.instagram-post:hover .instagram-overlay {
    opacity: 1;
}

        .section-padding {
            padding: 80px 0;
            background: linear-gradient(135deg, #fdfcfb 0%, #e2d1c3 100%);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            color: #5a3921;
            position: relative;
        }
        
        .section-title:first-child {
            font-size: 1.8rem;
            color: #8b5a2b;
            margin-bottom: 10px;
        }
        
        .section-title:last-child {
            font-size: 2.5rem;
            margin-bottom: 50px;
        }
        
        .section-title:last-child::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: #d4a76a;
        }
        
        .instagram-post {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.5s ease;
            cursor: pointer;
        }
        
        .instagram-post img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .chef-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(90, 57, 33, 0.85);
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: transform 0.5s ease;
            text-align: center;
        }
        
        .chef-name {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .chef-role {
            font-size: 1rem;
            font-style: italic;
            margin-bottom: 10px;
        }
        
        .chef-bio {
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .instagram-post:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .instagram-post:hover img {
            transform: scale(1.05);
        }
        
        .instagram-post:hover .chef-overlay {
            transform: translateY(0);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        .animate-delay-1 {
            animation-delay: 0.2s;
        }
        
        .animate-delay-2 {
            animation-delay: 0.4s;
        }
        
        .animate-delay-3 {
            animation-delay: 0.6s;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(212, 167, 106, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(212, 167, 106, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(212, 167, 106, 0);
            }
        }
    
</style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation classes to each chef card
            const chefCards = document.querySelectorAll('.instagram-post');
            
            chefCards.forEach((card, index) => {
                // Add animation classes with delays
                card.classList.add('animate-fadeInUp');
                
                if (index === 1) {
                    card.classList.add('animate-delay-1');
                } else if (index === 2) {
                    card.classList.add('animate-delay-2');
                } else if (index === 3) {
                    card.classList.add('animate-delay-3');
                }
                
                // Add click event to each card
                card.addEventListener('click', function() {
                    // Toggle a special animation on click
                    this.classList.toggle('pulse-animation');
                    
                    // Remove animation after 2 seconds
                    if (this.classList.contains('pulse-animation')) {
                        setTimeout(() => {
                            this.classList.remove('pulse-animation');
                        }, 2000);
                    }
                });
            });
            
            // Add scroll animation
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe each chef card
            chefCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                observer.observe(card);
            });
            
            // Auto rotate animation every 5 seconds
            let currentActive = 0;
            setInterval(() => {
                // Remove active class from all cards
                chefCards.forEach(card => {
                    card.style.transform = 'translateY(0)';
                    card.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.1)';
                });
                
                // Add active class to current card
                chefCards[currentActive].style.transform = 'translateY(-15px)';
                chefCards[currentActive].style.boxShadow = '0 20px 50px rgba(0, 0, 0, 0.25)';
                
                // Move to next card
                currentActive = (currentActive + 1) % chefCards.length;
            }, 5000);
        });
    </script>

<?php include 'includes/footer.php'; ?>