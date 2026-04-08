<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['success'] = "Thank you for contacting us! We'll respond within 24 hours.";
    header("Location: contact.php");
    exit();
}

include 'header.php';
?>

<div class="contact-page">
    <div class="contact-header">
        <h1>Contact Us</h1>
        <p>We're here to help. Send us a message and we'll respond as soon as possible.</p>
    </div>
    
    <div class="contact-grid">
        <!-- Contact Information -->
        <div class="contact-info">
            <div class="info-card">
                <h3>Get in Touch</h3>
                
                <div class="info-item">
                    <div class="info-icon">Address:</div>
                    <div>
                        <strong>Visit Us</strong>
                        <p>KG 123 Ave, Kigali Heights<br>Kigali, Rwanda</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">Email:</div>
                    <div>
                        <strong>Email Us</strong>
                        <p>glowcosmetics@gmail.com<br>support@glowcosmetics.com</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">Phone:</div>
                    <div>
                        <strong>Call Us</strong>
                        <p>+250788698529<br>Mon-Fri, 9AM - 6PM</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">Social:</div>
                    <div>
                        <strong>Social Media</strong>
                        <p>Instagram: @glowcosmetics<br>Facebook: /glowcosmetics</p>
                    </div>
                </div>
            </div>
            
            <div class="hours-card">
                <h3>Business Hours</h3>
                <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                <p><strong>Saturday:</strong> 10:00 AM - 4:00 PM</p>
                <p><strong>Sunday:</strong> Closed</p>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form-container">
            <form method="POST" class="contact-form">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <select id="subject" name="subject" required>
                        <option value="">Select a subject</option>
                        <option>Product Inquiry</option>
                        <option>Order Support</option>
                        <option>Returns & Exchanges</option>
                        <option>Partnership Opportunities</option>
                        <option>General Question</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required placeholder="How can we help you?"></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Send Message</button>
            </form>
            
            <div class="response-note">
                <p>Response time: Within 24 hours</p>
                <p>Your information is secure with us</p>
            </div>
        </div>
    </div>
    
    <!-- FAQ Section -->
    <div class="faq-section">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-grid">
            <div class="faq-card">
                <h4>Shipping Policy</h4>
                <p>Free shipping on all orders over $50. Standard shipping takes 3-5 business days.</p>
            </div>
            <div class="faq-card">
                <h4>Returns & Exchanges</h4>
                <p>30-day return policy for unused products in original packaging.</p>
            </div>
            <div class="faq-card">
                <h4>Payment Methods</h4>
                <p>We accept all major credit cards, PayPal, and Mobile Money.</p>
            </div>
            <div class="faq-card">
                <h4>Product Guarantee</h4>
                <p>100% satisfaction guaranteed or your money back.</p>
            </div>
        </div>
    </div>
    
    <!-- Map Section -->
    <div class="map-section">
        <h3>Find Our Store</h3>
        <div class="map-placeholder">
            <div class="map-content">
                <p>Interactive Map Would Load Here</p>
                <p class="map-address">KG 123 Ave, Kigali Heights, Kigali, Rwanda</p>
            </div>
        </div>
    </div>
</div>

<style>
.contact-page {
    padding: 2rem 0;
}

.contact-header {
    text-align: center;
    margin-bottom: 3rem;
}

.contact-header h1 {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.contact-header p {
    color: #7f8c8d;
    font-size: 1.1rem;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
    margin-bottom: 4rem;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.info-card, .hours-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.info-card h3, .hours-card h3 {
    color: #2c3e50;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}

.info-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.info-icon {
    min-width: 60px;
    font-weight: 600;
    color: #2c3e50;
}

.info-item strong {
    display: block;
    color: #2c3e50;
    margin-bottom: 0.3rem;
}

.info-item p {
    color: #7f8c8d;
    line-height: 1.5;
}

.hours-card p {
    color: #34495e;
    margin-bottom: 0.5rem;
}

.contact-form-container {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.contact-form .form-group {
    margin-bottom: 1.2rem;
}

.contact-form label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.contact-form input,
.contact-form select,
.contact-form textarea {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ecf0f1;
    border-radius: 8px;
    font-size: 0.95rem;
    font-family: inherit;
}

.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: #3498db;
}

.response-note {
    margin-top: 1.5rem;
    text-align: center;
    font-size: 0.85rem;
    color: #7f8c8d;
}

.response-note p {
    margin: 0.3rem 0;
}

.faq-section {
    margin: 4rem 0;
}

.faq-section h2 {
    text-align: center;
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 2rem;
}

.faq-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.faq-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.faq-card h4 {
    color: #2c3e50;
    margin-bottom: 0.8rem;
    font-size: 1.1rem;
}

.faq-card p {
    color: #7f8c8d;
    line-height: 1.5;
}

.map-section {
    margin-top: 3rem;
}

.map-section h3 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}

.map-placeholder {
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.map-content {
    text-align: center;
}

.map-content p {
    color: #7f8c8d;
    margin: 0.5rem 0;
}

.map-address {
    color: #34495e;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }
    
    .contact-header h1 {
        font-size: 2rem;
    }
    
    .faq-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'footer.php'; ?>