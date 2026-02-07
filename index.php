<?php
/**
 * Home Page
 * Simple hero section with search form
 */

require_once __DIR__ . '/config/app.php';

$page_title = 'Home';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Discover Your Next Adventure</h1>
            <p>Explore amazing tour packages across India at the best prices</p>
            
            <form action="<?php echo e($BASE_URL); ?>/tours.php" method="GET" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="q">Destination</label>
                        <input 
                            type="text" 
                            id="q" 
                            name="q" 
                            placeholder="e.g., Goa, Manali, Jaipur"
                            class="form-control"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input 
                            type="date" 
                            id="start_date" 
                            name="start_date" 
                            class="form-control"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="max_price">Max Price (₹)</label>
                        <input 
                            type="number" 
                            id="max_price" 
                            name="max_price" 
                            placeholder="e.g., 15000"
                            class="form-control"
                            min="0"
                        >
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Search Tours</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Why Book With Us?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏖️</div>
                <h3>Best Destinations</h3>
                <p>Curated tour packages to India's most beautiful locations</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Best Prices</h3>
                <p>Competitive pricing with no hidden charges</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3>Secure Booking</h3>
                <p>Safe and secure payment processing</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📞</div>
                <h3>24/7 Support</h3>
                <p>Round-the-clock customer assistance</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
