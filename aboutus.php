<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "About Us";
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="hero">
    <div class="container">
        <h1 class="handwritten">Our Story</h1>
        <p class="lead">Generations of baking excellence since 2010</p>
    </div>
</section>

<!-- Our Story Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title text-start">From Humble Beginnings</h2>
                <p class="lead">Baker Best began as a small family dream in 2010, born from Grandma Eleanor's passion for traditional baking and her secret family recipes passed down through generations.</p>
                
                <p>What started as a small neighborhood bakery with just one oven and a dream has grown into a beloved community institution, serving thousands of satisfied customers with our artisan baked goods.</p>
                
                <p>Our founder, Eleanor Johnson, started baking in her home kitchen, using the same recipes her grandmother brought from Italy. Today, we continue to honor those traditions while embracing modern baking techniques to bring you the very best.</p>
                
                <div class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-calendar-check fa-2x text-brown me-3"></i>
                                <div>
                                    <h5 class="mb-0">14+ Years</h5>
                                    <small>Of baking excellence</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-users fa-2x text-brown me-3"></i>
                                <div>
                                    <h5 class="mb-0">10,000+</h5>
                                    <small>Happy customers</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="assets\images\aboutusimage.jpg" class="img-fluid rounded shadow" alt="Our Bakery Kitchen" style="height: 500px; width: 100%; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 bg-brown text-white p-3 rounded-end">
                        <h5 class="mb-0 handwritten">Family Recipes Since 1950</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values Section -->
<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center">Our Baking Philosophy</h2>
        <p class="text-center lead mb-5">We believe that great baking comes from great ingredients, traditional techniques, and a whole lot of love.</p>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body">
                        <div class="values-icon mb-3">
                            <i class="fas fa-seedling fa-3x text-brown"></i>
                        </div>
                        <h4>Quality Ingredients</h4>
                        <p>We source only the finest, locally-sourced ingredients. Our flours are organic, our butter is European-style, and our fruits are always fresh and seasonal.</p>
                        <ul class="list-unstyled text-start">
                            <li><i class="fas fa-check text-success me-2"></i>Organic flours</li>
                            <li><i class="fas fa-check text-success me-2"></i>Local dairy products</li>
                            <li><i class="fas fa-check text-success me-2"></i>Seasonal fruits</li>
                            <li><i class="fas fa-check text-success me-2"></i>No artificial preservatives</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body">
                        <div class="values-icon mb-3">
                            <i class="fas fa-heart fa-3x text-brown"></i>
                        </div>
                        <h4>Made with Love</h4>
                        <p>Every item is handcrafted with care and attention to detail. Our bakers start early to ensure everything is fresh and perfect for your enjoyment.</p>
                        <ul class="list-unstyled text-start">
                            <li><i class="fas fa-check text-success me-2"></i>Handcrafted daily</li>
                            <li><i class="fas fa-check text-success me-2"></i>Family recipes</li>
                            <li><i class="fas fa-check text-success me-2"></i>Attention to detail</li>
                            <li><i class="fas fa-check text-success me-2"></i>Freshly baked</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 text-center">
                    <div class="card-body">
                        <div class="values-icon mb-3">
                            <i class="fas fa-recycle fa-3x text-brown"></i>
                        </div>
                        <h4>Sustainable Practices</h4>
                        <p>We're committed to eco-friendly practices, from our packaging to our energy use. We believe in taking care of our community and our planet.</p>
                        <ul class="list-unstyled text-start">
                            <li><i class="fas fa-check text-success me-2"></i>Eco-friendly packaging</li>
                            <li><i class="fas fa-check text-success me-2"></i>Local suppliers</li>
                            <li><i class="fas fa-check text-success me-2"></i>Energy efficient ovens</li>
                            <li><i class="fas fa-check text-success me-2"></i>Food waste reduction</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Team Section -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title text-center">Meet Our Baking Family</h2>
        <p class="text-center lead mb-5">Our talented team of bakers and pastry chefs bring passion and expertise to every creation.</p>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card team-card text-center border-0">
                    <div class="card-img-wrapper">
                        <img src="assets\images\chef5.jpg" class="img-fluid rounded" alt="Fresh baked buns" style="width:280px; height:350px;" >
                        <div class="team-overlay">
                            <div class="team-social">
                                <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                                <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.linkedin.com/login"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title handwritten">Mitharsa</h5>
                        <p class="text-muted">Head Baker & Founder</p>
                        <p class="card-text">Trained in colombo, Michael brings French techniques to our traditional recipes. His croissants are the flakiest you'll ever taste!</p>
                        <div class="specialty-tags">
                            <span class="badge bg-light text-brown">French Pastries</span>
                            <span class="badge bg-light text-brown">cakes</span>
                            <span class="badge bg-light text-brown">Chocolate Work</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card team-card text-center border-0">
                    <div class="card-img-wrapper">
                        <img src="assets\images\chef2.jpg" class="img-fluid rounded" alt="Fresh baked buns" style="width:280px; height:350px;" >
                        <div class="team-overlay">
                            <div class="team-social">
                                <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                                <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.linkedin.com/login"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title handwritten">Thanugika</h5>
                        <p class="text-muted">Chef</p>
                        <p class="card-text">With over 40 years of baking experience, Eleanor ensures every recipe meets our family's high standards. Her sourdough starter is legendary!</p>
                        <div class="specialty-tags">
                            <span class="badge bg-light text-brown">cakes</span>
                            <span class="badge bg-light text-brown">Traditional Breads</span>
                            <span class="badge bg-light text-brown">Family Recipes</span>
                        </div>
                    </div>
                </div>
            </div>
            
            
            
            <div class="col-md-4 mb-4">
                <div class="card team-card text-center border-0">
                    <div class="card-img-wrapper">
                        <img src="assets\images\chef3.jpg" class="img-fluid rounded" alt="Fresh baked buns" style="width:280px; height:350px;" >
                        <div class="team-overlay">
                            <div class="team-social">
                                <a href="https://www.facebook.com/"><i class="fab fa-facebook"></i></a>
                                <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.linkedin.com/login"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title handwritten">Samantha</h5>
                        <p class="text-muted">Bread Specialist</p>
                        <p class="card-text">Samantha's expertise in fermentation and grain varieties makes our artisan breads exceptional. Her multigrain loaf is a customer favorite!</p>
                        <div class="specialty-tags">
                            <span class="badge bg-light text-brown">Buns</span>
                            <span class="badge bg-light text-brown">Cookies</span>
                            <span class="badge bg-light text-brown">Whole Grains</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-3 col-6 text-center">
                <div class="counter-item">
                    <h3 class="text-brown handwritten">14+</h3>
                    <p>Years Experience</p>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="counter-item">
                    <h3 class="text-brown handwritten">50+</h3>
                    <p>Recipes</p>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="counter-item">
                    <h3 class="text-brown handwritten">10K+</h3>
                    <p>Happy Customers</p>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="counter-item">
                    <h3 class="text-brown handwritten">24/7</h3>
                    <p>Fresh Baking</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- our journey -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakery Timeline</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fef9f5;
            color: #5a3921;
            line-height: 1.6;
        }

        .section-padding {
            padding: 80px 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 60px;
            color: #8b4513;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(to right, transparent, #000000ff, transparent);
        }

        /* Timeline Styles */
        .timeline {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 4px;
            background: linear-gradient(to bottom, #d4a76a, #8b4513);
            transform: translateX(-50%);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(139, 69, 19, 0.3);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 80px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-item:nth-child(odd) {
            padding-right: calc(50% + 30px);
            text-align: right;
        }

        .timeline-item:nth-child(even) {
            padding-left: calc(50% + 30px);
        }

        .timeline-date {
            position: absolute;
            top: 0;
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #000000ff, #8b4513);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
            z-index: 10;
            transition: all 0.5s ease;
        }

        .timeline-item:nth-child(odd) .timeline-date {
            right: calc(50% - 60px);
        }

        .timeline-item:nth-child(even) .timeline-date {
            left: calc(50% - 60px);
        }

        .timeline-date:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.5);
        }

        .timeline-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            transition: all 0.5s ease;
        }

        .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .timeline-content::after {
            content: '';
            position: absolute;
            top: 20px;
            width: 20px;
            height: 20px;
            background: white;
            transform: rotate(45deg);
        }

        .timeline-item:nth-child(odd) .timeline-content::after {
            right: -10px;
        }

        .timeline-item:nth-child(even) .timeline-content::after {
            left: -10px;
        }

        .timeline-content h5 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #8b4513;
        }

        .timeline-content p {
            color: #7a5c3c;
            font-size: 1rem;
        }

        /* Animation for the timeline line */
        @keyframes lineGrowth {
            from { height: 0; }
            to { height: 100%; }
        }

        .timeline::before {
            animation: lineGrowth 2s ease-out forwards;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .timeline::before {
                left: 30px;
            }

            .timeline-item {
                padding-left: 80px !important;
                padding-right: 0 !important;
                text-align: left !important;
            }

            .timeline-date {
                left: 0 !important;
                width: 60px;
                height: 60px;
                font-size: 0.9rem;
            }

            .timeline-content::after {
                left: -10px !important;
                right: auto !important;
            }

            .section-title {
                font-size: 2.2rem;
            }
        }
    </style>
<!-- </head> -->
<body>
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">2010</div>
                    <div class="timeline-content">
                        <h5>Grand Opening</h5>
                        <p>Baker Best opens its doors with just one oven and Grandma Eleanor's secret recipes</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2012</div>
                    <div class="timeline-content">
                        <h5>First Expansion</h5>
                        <p>Added second oven and hired our first assistant baker to meet growing demand</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2015</div>
                    <div class="timeline-content">
                        <h5>Pastry Department</h5>
                        <p>Michael joins the team, bringing French pastry techniques to our bakery</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2018</div>
                    <div class="timeline-content">
                        <h5>Online Orders</h5>
                        <p>Launched our online ordering system to serve customers beyond our neighborhood</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2020</div>
                    <div class="timeline-content">
                        <h5>Community Support</h5>
                        <p>Started our "Bread for All" program, donating unsold goods to local shelters</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2024</div>
                    <div class="timeline-content">
                        <h5>Today</h5>
                        <p>Serving the community with the same passion and quality as day one</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Animation for timeline items
        document.addEventListener('DOMContentLoaded', function() {
            const timelineItems = document.querySelectorAll('.timeline-item');
            
            // Function to check if element is in viewport
            function isInViewport(element) {
                const rect = element.getBoundingClientRect();
                return (
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.8 &&
                    rect.bottom >= 0
                );
            }
            
            // Function to handle scroll animation
            function handleScrollAnimation() {
                timelineItems.forEach(item => {
                    if (isInViewport(item)) {
                        item.classList.add('visible');
                    }
                });
            }
            
            // Initial check
            handleScrollAnimation();
            
            // Add scroll event listener
            window.addEventListener('scroll', handleScrollAnimation);
        });
    </script>
</body>
</html>

<!-- Community Involvement -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title text-start">Giving Back to Our Community</h2>
                <p>At Baker Best, we believe in supporting our local community. That's why we're involved in several initiatives:</p>
                
                <div class="community-initiatives">
                    <div class="initiative-item d-flex mb-3">
                        <i class="fas fa-bread-slice fa-2x text-brown me-3"></i>
                        <div>
                            <h5>Bread for All Program</h5>
                            <p class="mb-0">Donating unsold bread and pastries to local shelters and food banks daily</p>
                        </div>
                    </div>
                    
                    <div class="initiative-item d-flex mb-3">
                        <i class="fas fa-graduation-cap fa-2x text-brown me-3"></i>
                        <div>
                            <h5>Baking Workshops</h5>
                            <p class="mb-0">Free monthly baking classes for underprivileged youth in our community</p>
                        </div>
                    </div>
                    
                    <div class="initiative-item d-flex mb-3">
                        <i class="fas fa-seedling fa-2x text-brown me-3"></i>
                        <div>
                            <h5>Local Suppliers</h5>
                            <p class="mb-0">Partnering with local farms for our ingredients to support regional agriculture</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="community-image">
                    <img src="assets\images\workshop.jpg" class="img-fluid rounded shadow" alt="Community Baking Workshop" style="height: 400px; width: 100%; object-fit: cover;">
                    <div class="text-center mt-3">
                        <small class="text-muted">Our monthly community baking workshop brings people together through the joy of baking</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-brown text-white">
    <div class="container text-center">
        <h2 class="handwritten mb-3">Come Visit Our Family</h2>
        <p class="lead mb-4">Experience the warmth of our bakery and taste the difference that family tradition makes.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="contact.php" class="btn btn-light btn-lg">Visit Our Bakery</a>
            <a href="order.php" class="btn btn-outline-light btn-lg">Order Online</a>
            <a href="menu.php" class="btn btn-outline-light btn-lg">View Menu</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>