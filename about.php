<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();
include 'header.php';
?>

<div class="about-page">
    <div class="about-header">
        <h1>About GlowCosmetics</h1>
        <p>Discover our story, mission, and commitment to quality skincare</p>
    </div>
    
    <div class="about-content">
        <div class="about-section">
            <h2>Our Story</h2>
            <p>Founded in 2024, GlowCosmetics was born from a simple belief: everyone deserves to feel confident and beautiful in their own skin. What started as a small passion project has grown into a trusted destination for premium skincare and cosmetics.</p>
            
            <h2>Our Philosophy</h2>
            <p>We believe that beauty products should be effective, safe, and kind to both your skin and the planet. Every product in our collection is carefully curated to meet our strict standards for quality, sustainability, and ethical production.</p>
            
            <h2>Why Choose Us</h2>
            <ul class="feature-list">
                <li>High-quality, results-driven products</li>
                <li>Clean, natural ingredients</li>
                <li>Affordable luxury for everyone</li>
                <li>Fast, free shipping on orders over $50</li>
                <li>Exceptional customer service</li>
                <li>30-day satisfaction guarantee</li>
            </ul>
            
            <h2>Our Promise</h2>
            <p>Every product you see has been tested by our team of beauty experts. We're committed to transparency, sustainability, and helping you achieve your best skin yet.</p>
        </div>
        
        <div class="about-sidebar">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"Best skincare products I've ever used! My skin has never looked better."</p>
                <p class="testimonial-author">- Sarah M.</p>
                <p class="testimonial-verified">Verified Buyer</p>
            </div>
            
            <div class="stats-card">
                <h3>Our Impact</h3>
                <div class="stat">
                    <span class="stat-number">10,000+</span>
                    <span class="stat-label">Happy Customers</span>
                </div>
                <div class="stat">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Premium Products</span>
                </div>
                <div class="stat">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Cruelty-Free</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="team-section">
        <h2>Meet Our Experts</h2>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar"></div>
                <h3>Dr. Emily Chen</h3>
                <p>Chief Dermatologist</p>
                <span class="team-badge">15+ years experience</span>
            </div>
            <div class="team-card">
                <div class="team-avatar"></div>
                <h3>Maria Rodriguez</h3>
                <p>Product Formulator</p>
                <span class="team-badge">Cosmetics Chemist</span>
            </div>
            <div class="team-card">
                <div class="team-avatar"></div>
                <h3>Jessica Taylor</h3>
                <p>Beauty Expert</p>
                <span class="team-badge">Certified Consultant</span>
            </div>
        </div>
    </div>
</div>

<style>
.about-page {
    padding: 2rem 0;
}

.about-header {
    text-align: center;
    margin-bottom: 3rem;
}

.about-header h1 {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.about-header p {
    color: #7f8c8d;
    font-size: 1.1rem;
}

.about-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    margin-bottom: 4rem;
}

.about-section h2 {
    font-size: 1.5rem;
    color: #2c3e50;
    margin: 1.5rem 0 1rem;
    font-weight: 600;
}

.about-section h2:first-of-type {
    margin-top: 0;
}

.about-section p {
    color: #34495e;
    line-height: 1.7;
    margin-bottom: 1rem;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 1rem 0;
}

.feature-list li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
    color: #34495e;
}

.feature-list li:before {
    content: "✓";
    color: #3498db;
    position: absolute;
    left: 0;
    font-weight: bold;
}

.about-sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.testimonial-card {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.stars {
    color: #f39c12;
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.testimonial-card p {
    color: #34495e;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.testimonial-author {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0;
}

.testimonial-verified {
    color: #27ae60;
    font-size: 0.85rem;
}

.stats-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
    text-align: center;
}

.stats-card h3 {
    color: #2c3e50;
    margin-bottom: 1.5rem;
}

.stat {
    margin-bottom: 1rem;
}

.stat-number {
    display: block;
    font-size: 1.8rem;
    font-weight: 700;
    color: #3498db;
}

.stat-label {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.team-section {
    margin-top: 3rem;
}

.team-section h2 {
    text-align: center;
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 2rem;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
}

.team-card {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    text-align: center;
    border: 1px solid #ecf0f1;
    transition: transform 0.2s;
}

.team-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.team-avatar {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.team-card h3 {
    color: #2c3e50;
    margin-bottom: 0.3rem;
}

.team-card p {
    color: #7f8c8d;
    margin-bottom: 0.5rem;
}

.team-badge {
    display: inline-block;
    background: #ecf0f1;
    padding: 0.2rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    color: #3498db;
}

@media (max-width: 768px) {
    .about-content {
        grid-template-columns: 1fr;
    }
    
    .about-header h1 {
        font-size: 2rem;
    }
}
</style>

<?php include 'footer.php'; ?>