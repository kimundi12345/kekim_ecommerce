<?php
include("includes/header.php");
?>

<link rel="stylesheet" href="assets/css/style.css">

<style>
.manual-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.manual-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 30px;
}

.manual-header h1 {
    margin: 0 0 10px 0;
    font-size: 32px;
}

.manual-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 16px;
}

.section-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.manual-section {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.manual-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

.section-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    font-size: 18px;
    font-weight: bold;
}

.section-header i {
    margin-right: 10px;
}

.section-content {
    padding: 20px;
}

.section-content ul {
    margin: 0;
    padding-left: 20px;
}

.section-content li {
    margin-bottom: 10px;
    line-height: 1.5;
    color: #555;
}

.section-content li strong {
    color: #667eea;
}

.note-box {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    margin: 15px 0;
    border-radius: 5px;
}

.note-box i {
    color: #ffc107;
    margin-right: 10px;
}

.tip-box {
    background: #d4edda;
    border-left: 4px solid #28a745;
    padding: 15px;
    margin: 15px 0;
    border-radius: 5px;
}

.tip-box i {
    color: #28a745;
    margin-right: 10px;
}

.warning-box {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
    padding: 15px;
    margin: 15px 0;
    border-radius: 5px;
}

.warning-box i {
    color: #dc3545;
    margin-right: 10px;
}

.badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    margin-left: 8px;
}

.badge-new {
    background: #28a745;
    color: white;
}

.badge-update {
    background: #ffc107;
    color: #333;
}

.badge-feature {
    background: #17a2b8;
    color: white;
}

.quick-links {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
    text-align: center;
}

.quick-links a {
    display: inline-block;
    margin: 5px 10px;
    padding: 8px 15px;
    background: #667eea;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: all 0.3s;
}

.quick-links a:hover {
    background: #5a67d8;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .section-grid {
        grid-template-columns: 1fr;
    }
    
    .manual-header {
        padding: 30px 20px;
    }
    
    .manual-header h1 {
        font-size: 24px;
    }
}
</style>

<div class="manual-container">
    
    <!-- Header -->
    <div class="manual-header">
        <h1>📖 Kekim Sales User Manual</h1>
        <p>Your complete guide to navigating and using the Kekim E-commerce Platform</p>
        <p style="margin-top: 15px; font-size: 14px;">Version 2.0 | Last Updated: <?php echo date('F Y'); ?></p>
    </div>
    
    <div class="section-grid">
        
        <!-- Customer Guide -->
        <div class="manual-section">
            <div class="section-header">
                <i>🛍️</i> Customer Guide
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Browse Products:</strong> Explore products on the <strong>Home</strong> page or <strong>Shop</strong> section</li>
                   
                    <li><strong>Add to Cart:</strong> Click <strong>Add to Cart</strong> to select items you want to purchase</li>
                    <li><strong>Review Cart:</strong> Open the <strong>Cart</strong> to review your items, update quantities, or remove items</li>
                    <li><strong>Checkout:</strong> Click <strong>Checkout</strong> and enter your name ,email and phone number</li>
                    <li><strong>Payment:</strong> Complete payment via <strong>M-Pesa STK Push</strong> - you'll receive a prompt on your phone</li>
                    <li><strong>Order Confirmation:</strong> You'll receive a confirmation message after successful payment</li>
                </ul>
                <div class="tip-box">
                    <i>💡</i> <strong>Tip:</strong> recommended for based on what others have been purchasing mostly!
                </div>
            </div>
        </div>
        
        <!-- Payment Process -->
        <div class="manual-section">
            <div class="section-header">
                <i>💳</i> M-Pesa Payment Process
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>STK Push:</strong> After checkout, the system sends an <strong>STK Push</strong> to your registered M-Pesa phone number</li>
                    <li><strong>Enter PIN:</strong> Open your phone and enter your M-Pesa PIN to authorize the payment</li>
                    <li><strong>Confirmation:</strong> You'll receive an SMS confirmation from M-Pesa</li>
                    <li><strong>Auto-Record:</strong> Payment is recorded automatically in the system</li>
                    <li><strong>Failed Payment:</strong> If payment fails, you can retry</li>
                </ul>
                <div class="note-box">
                    <i>📝</i> <strong>Note:</strong> Ensure you have sufficient funds in your M-Pesa account before checkout
                </div>
            </div>
        </div>
        
        <!-- Order Tracking -->
        <div class="manual-section">
            <div class="section-header">
                <i>🚚</i> Order Tracking
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Order Status:</strong> Track your order status in real-time</li>
                    <li><strong>Status Flow:</strong> <strong>Pending → Processing → Shipped → Delivered</strong></li>
                    <li><strong>Email Updates:</strong> Receive email notifications when your order status changes</li>
                    <li><strong>Tracking Number:</strong> Once shipped, you'll receive a tracking number</li>
                </ul>
                <div class="tip-box">
                    <i>💡</i> <strong>Tip:</strong> Contact the admin directly if you have questions about your order
                </div>
            </div>
        </div>
        
        <!-- Vendor Guide -->
        <div class="manual-section">
            <div class="section-header">
                <i>🏪</i> Vendor Guide
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Login:</strong> Access your account via <strong>Vendor Login</strong></li>
                    <li><strong>Dashboard:</strong> View sales, orders, and product statistics</li>
                    <li><strong>Product Management:</strong> Add, edit, or delete products easily</li>
                    <li><strong>Order Management:</strong> View and manage customer orders</li>
                    <li><strong>Update Status:</strong> Change order status (Pending, Shipped, Delivered)</li>
                    <li><strong>Notifications:</strong> Receive alerts for new orders and low stock</li>
                    <li><strong>Profile Settings:</strong> Update your store information and location</li>
                    <li><strong>Sales Reports:</strong> Download sales reports and analytics</li>
                </ul>
                <div class="warning-box">
                    <i>⚠️</i> <strong>Important:</strong> Always update order status promptly to ensure customer satisfaction
                </div>
            </div>
        </div>
        
        <!-- Vendor Discovery Map -->
        <div class="manual-section">
            <div class="section-header">
                <i>🗺️</i> Vendor Discovery (Map Feature)
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Find Vendors:</strong> Customers can discover vendors using the interactive map</li>
                    <li><strong>Location-Based:</strong> System shows nearby vendors based on customer location</li>
                    <li><strong>Distance Calculation:</strong> Distance from customer to vendor is calculated automatically</li>
                    <li><strong>Delivery Cost:</strong> Delivery fee = <strong>Distance × Rate per KM</strong></li>
                    <li><strong>ETA:</strong> Estimated arrival time is displayed for each vendor</li>
                    <li><strong>Navigate:</strong> Click "Get Directions" to open Google Maps for navigation</li>
                    <li><strong>Filter:</strong> Filter vendors by distance (5km, 20km, 50km)</li>
                    <li><strong>Search:</strong> Search for specific shops by name</li>
                </ul>
                <div class="note-box">
                    <i>📝</i> <strong>Note:</strong> Enable location services for the best experience
                </div>
            </div>
        </div>
        
        <!-- Delivery Fee Calculation -->
        <div class="manual-section">
            <div class="section-header">
                <i>💰</i> Delivery Fee Calculation
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Formula:</strong> Delivery Fee = Distance (km) × Rate (KES 50 per km)</li>
                    <li><strong>Example:</strong> If distance is 10km, delivery fee = 10 × 50 = KES 500</li>
                    <li><strong>Free Delivery:</strong> Orders above KES 1,000 may qualify for free delivery (vendor-specific)</li>
                    <li><strong>Vendor Settings:</strong> Vendors can set their own delivery rates</li>
                    <li><strong>Real-time Update:</strong> Delivery fee updates automatically when distance changes</li>
                </ul>
                <div class="tip-box">
                    <i>💡</i> <strong>Tip:</strong> Combine orders to reach free delivery minimum and save on delivery costs!
                </div>
            </div>
        </div>
        
        <!-- Admin Dashboard -->
        <div class="manual-section">
            <div class="section-header">
                <i>👨‍💼</i> Admin Dashboard
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Overview:</strong> View total sales, orders, vendors, and products at a glance</li>
                    <li><strong>Sales Analytics:</strong> Analyze sales trends using interactive charts</li>
                    <li><strong>Reports:</strong> Filter reports by date (today, week, month, custom)</li>
                    <li><strong>Export:</strong> Download reports as PDF for record-keeping</li>
                    <li><strong>Vendor Management:</strong> Approve, suspend, or manage vendor accounts</li>
                    <li><strong>Product Management:</strong> Review and manage all products in the marketplace</li>
                    <li><strong>Messages:</strong> View and reply to customer messages</li>
                    <li><strong>AI Insights:</strong> Get AI-powered recommendations and business insights</li>
                </ul>
                <div class="note-box">
                    <i>📝</i> <strong>Note:</strong> Admin access is restricted to authorized personnel only
                </div>
            </div>
        </div>
        
        <!-- AI Recommendations -->
        <div class="manual-section">
            <div class="section-header">
                <i>🤖</i> AI Recommendations
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Smart Suggestions:</strong> System suggests products based on customer behavior and purchase history</li>
                    <li><strong>Personalized Experience:</strong> Helps customers discover relevant items easily</li>
                    <li><strong>Trend Analysis:</strong> Identifies trending products and seasonal demands</li>
                    <li><strong>Inventory Alerts:</strong> AI predicts when to restock based on sales patterns</li>
                    <li><strong>Price Optimization:</strong> Suggests optimal pricing based on market trends</li>
                </ul>
                <div class="tip-box">
                    <i>💡</i> <strong>Tip:</strong> The more customers interact with the platform, the better recommendations become!
                </div>
            </div>
        </div>
        
        <!-- Communication System -->
        <div class="manual-section">
            <div class="section-header">
                <i>💬</i> Communication System
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Contact Form:</strong> Customers can send messages via the <strong>Contact</strong> page</li>
                    <li><strong>Email Notifications:</strong> Admin receives email notifications for new messages</li>
                    <li><strong>Admin Replies:</strong> Admin can reply directly via email</li>
                    <li><strong>Order Updates:</strong> Automatic email for order status changes</li>
                    <li><strong>Vendor Contact:</strong> Customers can contact admin directly through the platform</li>
                </ul>
            </div>
        </div>
        
        <!-- Security Features -->
        <div class="manual-section">
            <div class="section-header">
                <i>🔒</i> Security Features
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Secure Login:</strong> Password-protected access for vendors and admin</li>
                    <li><strong>Password Hashing:</strong> All passwords are securely hashed in the database</li>
                    <li><strong>M-Pesa API:</strong> Safe and encrypted payment processing</li>
                    <li><strong>SQL Injection Protection:</strong> All queries use prepared statements or escaped inputs</li>
                    <li><strong>Data Encryption:</strong> Sensitive data is stored securely</li>
                </ul>
                <div class="warning-box">
                    <i>⚠️</i> <strong>Security Tip:</strong> Always use strong passwords and never share your login credentials
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Additional Sections -->
    <div class="section-grid">
        
        <!-- Low Stock Management -->
        <div class="manual-section">
            <div class="section-header">
                <i>⚠️</i> Low Stock Management
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Alerts:</strong> Vendors receive notifications when stock falls below 5 units</li>
                    <li><strong>Dashboard:</strong> View all low stock products in one place</li>
                    <li><strong>Bulk Update:</strong> Update stock levels for multiple products at once</li>
                    <li><strong>Quick Restock:</strong> One-click restock with suggested quantities</li>
                    <li><strong>Auto-disable:</strong> Products automatically hidden when out of stock</li>
                </ul>
            </div>
        </div>
        
        <!-- FAQ -->
        <div class="manual-section">
            <div class="section-header">
                <i>❓</i> Frequently Asked Questions
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>How do I register as a vendor?</strong> Click "Sell Your Products" on the homepage and complete registration</li>
                    <li><strong>How long does delivery take?</strong> Delivery time depends on distance, typically 1-3 days</li>
                    <li><strong>Can I cancel an order?</strong> Contact the vendor immediately for cancellation requests</li>
                    <li><strong>What if payment fails?</strong> You can retry payment or contact support for assistance</li>
                    <li><strong>How do I track my order?</strong> Check order status in your account dashboard</li>
                    <li><strong>How do I contact a vendor?</strong> Use the contact form or message feature on vendor profile</li>
                </ul>
            </div>
        </div>
        
        <!-- Support & Help -->
        <div class="manual-section">
            <div class="section-header">
                <i>📞</i> Need Help?
            </div>
            <div class="section-content">
                <ul>
                    <li><strong>Email Support:</strong> support@kekim.com</li>
                    <li><strong>Phone Support:</strong> +254 740 226 915</li>
                    <li><strong>Live Chat:</strong> Available Monday-Friday, 9 AM - 5 PM</li>
                    <li><strong>WhatsApp:</strong> +254 740 226 915</li>
                    <li><strong>Response Time:</strong> Usually within 24 hours</li>
                </ul>
                <div class="note-box">
                    <i>📝</i> <strong>Note:</strong> For urgent issues, please call or WhatsApp for faster response
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Quick Links -->
    <div class="quick-links">
        <h3>Quick Links</h3>
        <a href="/kekim_ecommerce/">🏠 Home</a>
        <a href="/kekim_ecommerce/customer/shop.php">🛍️ Shop</a>
        <a href="/kekim_ecommerce/vendor/login.php">🏪 Vendor Login</a>
        <a href="/kekim_ecommerce/admin/login.php">👨‍💼 Admin Login</a>
        <a href="/kekim_ecommerce/contact.php">💬 Contact Us</a>
        <a href="FAQ.php">❓ FAQ</a>
    </div>
    
    <!-- Version Info -->
    <div style="text-align: center; margin-top: 30px; padding: 20px; color: #666; font-size: 12px;">
        <p>© <?php echo date('Y'); ?> Kekim E-commerce. All rights reserved.</p>
        <p>This manual is updated regularly. For the latest version, visit our website.</p>
    </div>
    
</div>

<?php include("includes/footer.php"); ?>