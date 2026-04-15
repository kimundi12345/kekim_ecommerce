<?php include("includes/header.php"); ?>

<style>
.terms-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.terms-header {
    text-align: center;
    margin-bottom: 40px;
}

.terms-header h1 {
    font-size: 36px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
}

.terms-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.terms-card h2 {
    color: #333;
    font-size: 24px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #667eea;
}

.terms-card h3 {
    color: #667eea;
    font-size: 18px;
    margin: 20px 0 10px;
}

.terms-card p {
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}

.terms-card ul {
    margin: 15px 0;
    padding-left: 20px;
}

.terms-card li {
    color: #555;
    line-height: 1.6;
    margin-bottom: 8px;
}

.last-updated {
    text-align: center;
    color: #999;
    font-size: 14px;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .terms-container {
        padding: 20px 15px;
    }
    
    .terms-card {
        padding: 25px;
    }
}
</style>

<div class="terms-container">
    
    <div class="terms-header">
        <h1>📜 Terms & Conditions</h1>
        <p>Please read these terms carefully before using our platform.</p>
    </div>

    <div class="terms-card">
        <h2>1. Acceptance of Terms</h2>
        <p>By accessing or using Kekim Sales, you agree to be bound by these Terms and Conditions. If you do not agree with any part of these terms, you may not use our platform.</p>
    </div>

    <div class="terms-card">
        <h2>2. User Accounts</h2>
        
        <h3>2.1 Registration</h3>
        <p>To access certain features, you must register for an account. You agree to provide accurate and complete information and to update it as necessary.</p>
        
        <h3>2.2 Account Security</h3>
        <p>You are responsible for maintaining the confidentiality of your login credentials. Notify us immediately of any unauthorized use of your account.</p>
        
        <h3>2.3 Account Types</h3>
        <ul>
            <li><strong>Customer Accounts:</strong> For purchasing products</li>
            <li><strong>Vendor Accounts:</strong> For selling products (requires admin approval)</li>
            <li><strong>Admin Accounts:</strong> For platform management</li>
        </ul>
    </div>

    <div class="terms-card">
        <h2>3. Products and Pricing</h2>
        
        <h3>3.1 Product Information</h3>
        <p>Vendors are responsible for the accuracy of product descriptions, prices, and images. We do not guarantee the accuracy of vendor-provided information.</p>
        
        <h3>3.2 Pricing</h3>
        <p>All prices are in Kenyan Shillings (KES). Prices may change without notice. The price at checkout is final.</p>
        
        <h3>3.3 Availability</h3>
        <p>Products are subject to availability. If a product becomes unavailable after you order, the vendor will notify you and offer a refund or alternative.</p>
    </div>

    <div class="terms-card">
        <h2>4. Orders and Payments</h2>
        
        <h3>4.1 Order Process</h3>
        <p>When you place an order, you receive an order confirmation. This does not guarantee acceptance. The vendor may cancel orders at their discretion.</p>
        
        <h3>4.2 Payment</h3>
        <p>Payments are processed through M-Pesa. By completing a payment, you confirm that you are the authorized user of the M-Pesa account.</p>
        
        <h3>4.3 Order Cancellation</h3>
        <p>Customers may cancel orders before they are processed. Contact the vendor directly for cancellation requests.</p>
    </div>

    <div class="terms-card">
        <h2>5. Delivery</h2>
        
        <h3>5.1 Delivery Fees</h3>
        <p>Delivery fees are calculated based on distance (KES 50 per km). Fees are displayed before checkout.</p>
        
        <h3>5.2 Delivery Times</h3>
        <p>Delivery times are estimates. Actual delivery times may vary based on traffic, weather, and other factors.</p>
        
        <h3>5.3 Failed Deliveries</h3>
        <p>If delivery fails due to incorrect address or customer unavailability, additional fees may apply for re-delivery.</p>
    </div>

    <div class="terms-card">
        <h2>6. Returns and Refunds</h2>
        
        <h3>6.1 Return Policy</h3>
        <p>Returns are handled by individual vendors. Contact the vendor directly to initiate a return.</p>
        
        <h3>6.2 Refund Process</h3>
        <p>Refunds are processed through M-Pesa. Processing may take 3-5 business days after vendor approval.</p>
        
        <h3>6.3 Non-Returnable Items</h3>
        <p>Certain items may not be returnable, including perishable goods, personalized items, and digital products.</p>
    </div>

    <div class="terms-card">
        <h2>7. Vendor Responsibilities</h2>
        
        <h3>7.1 Product Quality</h3>
        <p>Vendors are responsible for the quality, authenticity, and legality of their products.</p>
        
        <h3>7.2 Order Fulfillment</h3>
        <p>Vendors must fulfill orders promptly and accurately, updating order status as items are processed and shipped.</p>
        
        <h3>7.3 Customer Service</h3>
        <p>Vendors must respond to customer inquiries within 24 hours and resolve issues professionally.</p>
    </div>

    <div class="terms-card">
        <h2>8. Prohibited Activities</h2>
        <p>You may not:</p>
        <ul>
            <li>Use the platform for illegal purposes</li>
            <li>Upload malicious code or viruses</li>
            <li>Attempt to gain unauthorized access to other accounts</li>
            <li>Harass, abuse, or harm other users</li>
            <li>Post false or misleading information</li>
            <li>Infringe on intellectual property rights</li>
        </ul>
    </div>

    <div class="terms-card">
        <h2>9. Limitation of Liability</h2>
        <p>Kekim Sales is a marketplace connecting buyers and sellers. We are not liable for:</p>
        <ul>
            <li>Product quality or defects</li>
            <li>Delivery delays or issues</li>
            <li>Vendor-customer disputes</li>
            <li>Indirect or consequential damages</li>
        </ul>
    </div>

    <div class="terms-card">
        <h2>10. Termination</h2>
        <p>We may suspend or terminate your account for violating these terms, engaging in fraudulent activity, or at our discretion. Vendors with pending orders may be given time to fulfill them.</p>
    </div>

    <div class="terms-card">
        <h2>11. Changes to Terms</h2>
        <p>We may update these terms at any time. Continued use of the platform after changes constitutes acceptance of the new terms.</p>
    </div>

    <div class="terms-card">
        <h2>12. Governing Law</h2>
        <p>These terms are governed by the laws of Kenya. Any disputes shall be resolved in Kenyan courts.</p>
    </div>

    <div class="terms-card">
        <h2>13. Contact Information</h2>
        <p>For questions about these terms, contact us:</p>
        <ul>
            <li><strong>Email:</strong> jkimundi2001@gmail.com</li>
            <li><strong>Phone:</strong> +254 740 226 915</li>
            <li><strong>Address:</strong> Nairobi, Kenya</li>
        </ul>
    </div>

    <div class="last-updated">
        <p>Last Updated: <?php echo date('F j, Y'); ?></p>
        <p>© <?php echo date("Y"); ?> Kekim Sales. All rights reserved.</p>
    </div>

</div>

<?php include("includes/footer.php"); ?>