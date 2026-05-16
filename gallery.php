<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = "Gallery";
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="hero">
    <div class="container">
        <h1 class="handwritten">Our Gallery</h1>
        <p class="lead">A visual journey through our delicious creations</p>
    </div>
</section>

<!-- Gallery Navigation -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav>
                    <div class="nav nav-pills justify-content-center" id="galleryTabs" role="tablist">
                        <button class="nav-link active" data-category="all" type="button">All Photos</button>
                        <button class="nav-link" data-category="breads" type="button">Artisan Breads</button>
                        <button class="nav-link" data-category="pastries" type="button">Pastries</button>
                        <button class="nav-link" data-category="cakes" type="button">Cakes & Desserts</button>
                        <button class="nav-link" data-category="seasonal" type="button">Seasonal Specials</button>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Content -->
<section class="section-padding">
    <div class="container">
        <div class="row" id="gallery-container">
            <!-- All products will be loaded here dynamically -->
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-brown text-white">
    <div class="container text-center">
        <h2 class="handwritten mb-3">Ready to Taste Our Creations?</h2>
        <p class="lead mb-4">Visit our bakery or place an order online to experience the Baker Best difference.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="order.php" class="btn btn-light btn-lg">Order Online</a>
            <a href="contact.php" class="btn btn-outline-light btn-lg">Visit Us</a>
        </div>
    </div>
</section>

<style>
.gallery-card {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    height: 100%;
}

.gallery-card:hover {
    transform: translateY(-5px);
}

.gallery-card img {
    width: 100%;
    height: 350px; /* Fixed height */
    object-fit: cover; /* Ensures images maintain aspect ratio while filling the container */
    display: block;
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.7));
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-card:hover .gallery-overlay {
    transform: translateY(0);
}

.gallery-text h5 {
    margin-bottom: 5px;
    font-weight: 600;
}

.gallery-text p {
    margin-bottom: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Active tab styling */
.nav-pills .nav-link.active {
    background-color: #8B4513; /* Brown color */
    color: white;
}

.nav-pills .nav-link {
    color: #8B4513;
    margin: 0 5px;
}

.nav-pills .nav-link:hover {
    background-color: rgba(139, 69, 19, 0.1);
}
</style>

<script>
// Gallery data - you could also fetch this from a database
const galleryItems = [
    // Breads
    {
        id: 1,
        category: 'breads',
        image: 'assets/images/bread.jpg',
        title: 'Artisan Bread',
        description: 'Freshly baked daily'
    },
    {
        id: 2,
        category: 'breads',
        image: 'assets/images/galeggbread.jpg',
        title: 'Egg Bread',
        description: 'Traditional fermentation'
    },
    {
        id: 3,
        category: 'breads',
        image: 'assets/images/galitalian.jpg',
        title: 'Italian Bread',
        description: 'Crispy golden crust'
    },
    {
        id: 4,
        category: 'breads',
        image: 'assets/images/galbread.jpg',
        title: 'Bread',
        description: 'Freshly baked daily'
    },
    {
        id: 5,
        category: 'breads',
        image: 'assets/images/roast bread.jpg',
        title: 'Roast Bread',
        description: 'Traditional fermentation'
    },
    {
        id: 6,
        category: 'breads',
        image: 'assets/images/galwheatbread.webp',
        title: 'Wheat Bread',
        description: 'Healthy and nutritious'
    },
    
    // Pastries
    {
        id: 7,
        category: 'pastries',
        image: 'assets/images/chicke pastry.webp',
        title: 'Chicken Pastries',
        description: 'Flaky and buttery'
    },
    {
        id: 8,
        category: 'pastries',
        image: 'assets/images/egg puff.jpg',
        title: 'Egg Puff',
        description: 'Buttery layers'
    },
    {
        id: 9,
        category: 'pastries',
        image: 'assets/images/fish.jpg',
        title: 'Fish Pastries',
        description: 'Various flavors'
    },
    
    // Cakes
    {
        id: 10,
        category: 'cakes',
        image: 'assets/images/chocalate.png',
        title: 'Chocalate Cake',
        description: 'Custom decorations'
    },
    {
        id: 11,
        category: 'cakes',
        image: 'assets/images/lemon.jpg',
        title: 'Lemon Cakes',
        description: 'Feel the flavour'
    },
    {
        id: 12,
        category: 'cakes',
        image: 'assets/images/cheese.webp',
        title: 'Cheese Cake',
        description: 'Rich and decadent'
    },
    
    // Seasonal
    {
        id: 13,
        category: 'seasonal',
        image: 'assets/images/galbun.jpg',
        title: 'Fresh Buns',
        description: 'Soft and fluffy'
    },
    {
        id: 14,
        category: 'seasonal',
        image: 'assets/images/galch.jpg',
        title: 'Chocolate Cookies',
        description: 'Freshly baked'
    },
    {
        id: 15,
        category: 'seasonal',
        image: 'assets/images/galdo.jpg',
        title: 'Donuts',
        description: 'fresh donuts'
    }
];

// Function to render gallery items
function renderGallery(category = 'all') {
    const container = document.getElementById('gallery-container');
    container.innerHTML = '';
    
    const filteredItems = category === 'all' 
        ? galleryItems 
        : galleryItems.filter(item => item.category === category);
    
    if (filteredItems.length === 0) {
        container.innerHTML = '<div class="col-12 text-center"><p>No items found in this category.</p></div>';
        return;
    }
    
    filteredItems.forEach(item => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        
        col.innerHTML = `
            <div class="gallery-card">
                <img src="${item.image}" class="img-fluid" alt="${item.title}">
                <div class="gallery-overlay">
                    <div class="gallery-text">
                        <h5>${item.title}</h5>
                        <p>${item.description}</p>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(col);
    });
}

// Initialize gallery on page load
document.addEventListener('DOMContentLoaded', function() {
    // Render all items initially
    renderGallery();
    
    // Add event listeners to category tabs
    const tabButtons = document.querySelectorAll('#galleryTabs .nav-link');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update active button
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Render filtered gallery
            renderGallery(category);
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>