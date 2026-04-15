<?php include("includes/header.php"); ?>

<style>
.privacy-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.privacy-header {
    text-align: center;
    margin-bottom: 40px;
}

.privacy-header h1 {
    font-size: 36px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
}

.privacy-header p {
    color: #666;
    font-size: 16px;
}

.privacy-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.privacy-card h2 {
    color: #333;
    font-size: 24px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #667eea;
    display: inline-block;
}

.privacy-card h3 {
    color: #667eea;
    font-size: 18px;
    margin: 20px 0 10px;
}

.privacy-card p {
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}

.privacy-card ul {
    margin: 15px 0;
    padding-left: 20px;
}

.privacy-card li {
    color: #555;
    line-height: 1.6;
    margin-bottom: 8px;
}

.last-updated {
    text-align: center;
    color: #999;
    font-size: 14px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

@media (max-width: 768px) {
    .privacy-container {
        padding: 20px 15px;
    }
    
    .privacy-card {
        padding: 25px;
    }
    
    .privacy-header h1 {
        font-size: 28px;
    }
    
    .privacy-card h2 {
        font-size: 20px;
    }
}
</style>

<div class="privacy-container">
    
    <div class="privacy-header">
        <h1>🔒 Privacy Policy</h1>
        <p>Your privacy matters to us. Read how we protect your information.</p>
    </div>

    <div class="privacy-card">
        <h2>Information We Collect</h2>
        
        <h3>1. Personal Information</h3>
        <p>When you use our platform, we may collect the following personal information:</p>
        <ul>
            <li><strong>Name</strong> - To identify you as a customer or vendor</li>
            <li><strong>Email Address</strong> - For order confirmations and account communications</li>
            <li><strong>Phone Number</strong> - For order updates and delivery coordination</li>
            <li><strong>Shipping Address</strong> - To deliver your orders accurately</li>
            <li><strong>Location Data</strong> - To find nearby vendors (with your permission)</li>
        </ul>

        <h3>2. Transaction Information</h3>
        <p>We collect information about your purchases including:</p>
        <ul>
            <li>Order history and details</li>
            <li>Payment information (processed securely via M-Pesa)</li>
            <li>Delivery preferences</li>
        </ul>

        <h3>3. Usage Data</h3>
        <p>We automatically collect information about how you use our platform:</p>
        <ul>
            <li>Pages visited and time spent</li>
            <li>Products viewed and searched</li>
            <li>Device information (browser, operating system)</li>
            <li>IP address and location</li>
        </ul>
    </div>

    <div class="privacy-card">
        <h2>How We Use Your Information</h2>
        
        <h3>1. To Provide Services</h3>
        <ul>
            <li>Process and fulfill your orders</li>
            <li>Communicate order status updates</li>
            <li>Connect you with nearby vendors</li>
            <li>Process payments securely via M-Pesa</li>
        </ul>

        <h3>2. To Improve Our Platform</h3>
        <ul>
            <li>Analyze user behavior to enhance user experience</li>
            <li>Fix bugs and optimize performance</li>
            <li>Develop new features based on user needs</li>
        </ul>

        <h3>3. To Communicate With You</h3>
        <ul>
            <li>Send order confirmations and updates</li>
            <li>Respond to your inquiries and support requests</li>
            <li>Share important platform announcements</li>
        </ul>
    </div>

    <div class="privacy-card">
        <h2>Information Sharing</h2>
        
        <h3>1. With Vendors</h3>
        <p>When you place an order, we share your name, phone number, and delivery address with the vendor to fulfill your order. Your email is also shared for communication purposes.</p>

        <h3>2. With Service Providers</h3>
        <p>We share necessary information with:</p>
        <ul>
            <li><strong>Safaricom (M-Pesa)</strong> - To process your payments securely</li>
            <li><strong>Delivery Partners</strong> - To coordinate order delivery</li>
            <li><strong>Hosting Providers</strong> - To keep our platform running</li>
        </ul>

        <h3>3. Legal Requirements</h3>
        <p>We may disclose your information if required by law or to protect our rights, safety, or property.</p>

        <h3>4. We Do Not Sell Your Data</h3>
        <p><strong>We never sell, rent, or trade your personal information to third parties for marketing purposes.</strong></p>
    </div>

    <div class="privacy-card">
        <h2>Data Security</h2>
        
        <h3>1. Security Measures</h3>
        <ul>
            <li><strong>Encryption:</strong> Your data is encrypted during transmission using SSL technology</li>
            <li><strong>Password Protection:</strong> All passwords are hashed using bcrypt</li>
            <li><strong>Access Control:</strong> Only authorized personnel can access sensitive data</li>
            <li><strong>Regular Backups:</strong> Your data is backed up daily to prevent loss</li>
        </ul>

        <h3>2. Payment Security</h3>
        <p>All M-Pesa transactions are processed through Safaricom's secure API. We never store your M-Pesa PIN or sensitive payment information on our servers.</p>
    </div>

    <div class="privacy-card">
        <h2>Your Rights</h2>
        
        <p>You have the following rights regarding your personal information:</p>
        <ul>
            <li><strong>Access:</strong> Request a copy of the data we hold about you</li>
            <li><strong>Correction:</strong> Update or correct inaccurate information</li>
            <li><strong>Deletion:</strong> Request deletion of your account and data</li>
            <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
            <li><strong>Data Portability:</strong> Request your data in a machine-readable format</li>
        </ul>

        <p>To exercise these rights, please contact us at <strong>jkimundi2001@gmail.com</strong></p>
    </div>

    <div class="privacy-card">
        <h2>Cookies and Tracking</h2>
        
        <h3>1. What Are Cookies?</h3>
        <p>Cookies are small text files stored on your device that help us remember your preferences and improve your experience.</p>

        <h3>2. How We Use Cookies</h3>
        <ul>
            <li>Keep you logged in to your account</li>
            <li>Remember items in your shopping cart</li>
            <li>Analyze site traffic and usage patterns</li>
            <li>Personalize product recommendations</li>
        </ul>

        <h3>3. Managing Cookies</h3>
        <p>You can disable cookies in your browser settings. However, some features of our platform may not function properly without cookies.</p>
    </div>

    <div class="privacy-card">
        <h2>Children's Privacy</h2>
        <p>Our platform is not intended for children under 13 years of age. We do not knowingly collect personal information from children under 13. If you believe a child has provided us with personal information, please contact us immediately.</p>
    </div>

    <div class="privacy-card">
        <h2>Changes to This Policy</h2>
        <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "Last Updated" date below. We encourage you to review this policy periodically.</p>
    </div>

    <div class="privacy-card">
        <h2>Contact Us</h2>
        <p>If you have any questions about this Privacy Policy or how we handle your data, please contact us:</p>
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