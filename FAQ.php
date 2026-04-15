<?php include("includes/header.php"); ?>

<link rel="stylesheet" href="assets/css/style.css">

<style>
.faq-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.faq-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 40px;
    border-radius: 20px;
    text-align: center;
    margin-bottom: 40px;
}

.faq-header h1 {
    font-size: 48px;
    margin-bottom: 15px;
    color: white;
}

.faq-header p {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

.faq-search {
    margin: 30px auto;
    max-width: 500px;
}

.faq-search input {
    width: 100%;
    padding: 15px 20px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.faq-categories {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 40px;
}

.category-btn {
    padding: 10px 25px;
    background: white;
    border: 2px solid #667eea;
    color: #667eea;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s;
}

.category-btn:hover,
.category-btn.active {
    background: #667eea;
    color: white;
}

.faq-section {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}

.faq-section h2 {
    color: #667eea;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
    text-align: left;
}

.faq-item {
    margin-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 15px;
}

.faq-question {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
    transition: all 0.3s;
}

.faq-question:hover {
    background: #e9ecef;
}

.faq-question .icon {
    font-size: 20px;
    transition: transform 0.3s;
}

.faq-question.active .icon {
    transform: rotate(180deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
    padding: 0 10px;
}

.faq-answer.active {
    max-height: 500px;
    padding: 15px 10px;
}

.faq-answer p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 10px;
}

.faq-answer ul,
.faq-answer ol {
    margin: 10px 0 10px 20px;
    color: #666;
}

.faq-answer li {
    margin: 5px 0;
}

.contact-support {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 15px;
    padding: 40px;
    text-align: center;
    margin-top: 40px;
}

.contact-support h3 {
    font-size: 24px;
    margin-bottom: 15px;
    color: #333;
}

.contact-support p {
    color: #666;
    margin-bottom: 20px;
}

.support-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.support-btn {
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.support-btn.email {
    background: #dc3545;
    color: white;
}

.support-btn.email:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.support-btn.whatsapp {
    background: #25D366;
    color: white;
}

.support-btn.whatsapp:hover {
    background: #128C7E;
    transform: translateY(-2px);
}

.support-btn.phone {
    background: #007bff;
    color: white;
}

.support-btn.phone:hover {
    background: #0056b3;
    transform: translateY(-2px);
}

.no-results {
    text-align: center;
    padding: 40px;
    color: #999;
    font-size: 18px;
}

.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: #667eea;
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    transition: all 0.3s;
    z-index: 1000;
}

.back-to-top.show {
    opacity: 1;
}

.back-to-top:hover {
    background: #5a67d8;
    transform: translateY(-5px);
}

@media (max-width: 768px) {
    .faq-header h1 {
        font-size: 32px;
    }
    
    .faq-header p {
        font-size: 16px;
    }
    
    .faq-section {
        padding: 20px;
    }
    
    .faq-question {
        font-size: 16px;
    }
    
    .support-buttons {
        flex-direction: column;
    }
    
    .support-btn {
        justify-content: center;
    }
    
    .back-to-top {
        bottom: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
    }
}
</style>

<div class="faq-container">
    
    <!-- Header -->
    <div class="faq-header">
        <h1>❓ Frequently Asked Questions</h1>
        <p>Find answers to common questions about Kekim E-commerce platform</p>
        
        <div class="faq-search">
            <input type="text" id="searchFaq" placeholder="🔍 Search questions..." onkeyup="searchFaq()">
        </div>
    </div>
    
    <!-- Categories -->
    <div class="faq-categories">
        <button class="category-btn active" onclick="filterCategory('all')">All Questions</button>
        <button class="category-btn" onclick="filterCategory('customers')">For Customers</button>
        <button class="category-btn" onclick="filterCategory('vendors')">For Vendors</button>
        <button class="category-btn" onclick="filterCategory('payments')">Payments</button>
        <button class="category-btn" onclick="filterCategory('delivery')">Delivery</button>
        <button class="category-btn" onclick="filterCategory('account')">Account</button>
    </div>
    
    <!-- FAQ Sections -->
    <div id="faqContent">
        
        <!-- For Customers Section -->
        <div class="faq-section" data-category="customers">
            <h2>🛍️ For Customers</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I create a customer account?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To create a customer account:</p>
                    <ol>
                        <li>Click on "Login" in the top navigation bar</li>
                        <li>Select "Register as Customer"</li>
                        <li>Fill in your name, email, and phone number</li>
                        <li>Create a secure password</li>
                        <li>Click "Register" to complete the process</li>
                    </ol>
                    <p>You can also checkout as a guest without creating an account.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I search for products?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>You can search for products in several ways:</p>
                    <ul>
                        <li><strong>Search Bar:</strong> Type product name or keywords in the search bar</li>
                        <li><strong>Categories:</strong> Browse products by category from the shop page</li>
                        <li><strong>Filters:</strong> Use price filters and sort options to narrow down results</li>
                        <li><strong>Vendors:</strong> Find products from specific vendors using the map feature</li>
                    </ul>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I track my order?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To track your order:</p>
                    <ul>
                        <li>Log in to your account and go to "My Orders"</li>
                        <li>Click on the order you want to track</li>
                        <li>View the current status: Pending → Processing → Shipped → Delivered</li>
                        <li>If shipped, you'll see a tracking number</li>
                        <li>You'll also receive email/SMS updates when status changes</li>
                    </ul>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    Can I cancel my order?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Order cancellation depends on the current status:</p>
                    <ul>
                        <li><strong>Pending orders:</strong> Can be cancelled by contacting the vendor</li>
                        <li><strong>Processing/Shipped orders:</strong> Cancellation may not be possible</li>
                        <li><strong>Delivered orders:</strong> Cannot be cancelled (refer to return policy)</li>
                    </ul>
                    <p>To request cancellation, contact the vendor immediately through the order details page.</p>
                </div>
            </div>
        </div>
        
        <!-- For Vendors Section -->
        <div class="faq-section" data-category="vendors">
            <h2>🏪 For Vendors</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I register as a vendor?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p><strong>⚠️ Vendor registration is restricted and requires admin approval.</strong></p>
                    <p>To become a vendor:</p>
                    <ol>
                        <li>Click "Sell Your Products" on the homepage</li>
                        <li>Fill in your business details (shop name, email, phone)</li>
                        <li>Set your shop location on the map</li>
                        <li>Submit your application for review</li>
                        <li>Wait for admin approval (typically 24-48 hours)</li>
                        <li>Once approved, you'll receive login credentials via email</li>
                    </ol>
                    <p>For assistance, contact the administrator at <strong>jkimundi2001@gmail.com</strong></p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I add products to my store?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To add products:</p>
                    <ol>
                        <li>Log in to your vendor dashboard</li>
                        <li>Click "Add Product" from the menu</li>
                        <li>Enter product details (name, description, price, category)</li>
                        <li>Upload product images (max 5 images)</li>
                        <li>Set initial stock quantity</li>
                        <li>Click "Save Product" to publish</li>
                    </ol>
                    <p>Your products will appear in the shop immediately after adding.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I manage orders?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To manage customer orders:</p>
                    <ul>
                        <li>Go to "View Orders" in your vendor dashboard</li>
                        <li>See all orders with customer details</li>
                        <li>Update order status: Pending → Processing → Shipped → Delivered</li>
                        <li>Add tracking numbers when shipping orders</li>
                        <li>Customers receive email notifications when status changes</li>
                    </ul>
                    <p>Always update status promptly to ensure customer satisfaction.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I receive payments?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Payment process for vendors:</p>
                    <ul>
                        <li>Customers pay via M-Pesa during checkout</li>
                        <li>Payments are held in escrow until order is delivered</li>
                        <li>Once order is marked "Delivered", funds are released to your account</li>
                        <li>Payouts are processed weekly on Mondays</li>
                        <li>You'll receive SMS notification when payment is sent</li>
                    </ul>
                    <p>For payment inquiries, contact admin at jkimundi2001@gmail.com</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I handle low stock alerts?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Low stock management:</p>
                    <ul>
                        <li>You'll receive notifications when stock falls below 5 units</li>
                        <li>Visit "Low Stock" section in your dashboard</li>
                        <li>Update stock quantities for affected products</li>
                        <li>Use "Quick Restock" for suggested quantities</li>
                        <li>Products out of stock are automatically hidden from customers</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Payments Section -->
        <div class="faq-section" data-category="payments">
            <h2>💳 Payments</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    What payment methods are accepted?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>We currently accept payments via:</p>
                    <ul>
                        <li><strong>M-Pesa STK Push</strong> - Instant payment from your phone</li>
                        <li><strong>M-Pesa Paybill</strong> - Alternative if STK Push fails</li>
                        <li><strong>Cash on Delivery</strong> - Available for select vendors</li>
                    </ul>
                    <p>All payments are processed securely through our integrated payment gateway.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    What if my M-Pesa payment fails?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>If payment fails:</p>
                    <ol>
                        <li>Check if you have sufficient funds in your M-Pesa account</li>
                        <li>Ensure you have a stable network connection</li>
                        <li>Wait 5 minutes and try again</li>
                        <li>If still failing, try the alternative Paybill option</li>
                        <li>Contact support if the issue persists</li>
                    </ol>
                    <p>Your order will not be processed until payment is confirmed.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    Is my payment information secure?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Yes! We take security seriously:</p>
                    <ul>
                        <li>All payments are processed through Safaricom's secure M-Pesa API</li>
                        <li>We never store your M-Pesa PIN or payment details</li>
                        <li>Transactions are encrypted using SSL/TLS technology</li>
                        <li>Payment confirmations are sent directly from M-Pesa</li>
                    </ul>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I get a refund?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Refund process:</p>
                    <ul>
                        <li>Contact the vendor directly through your order details</li>
                        <li>Explain the reason for refund request</li>
                        <li>If vendor agrees, they will process the refund</li>
                        <li>Refunds are processed within 3-5 business days</li>
                        <li>You'll receive an SMS confirmation from M-Pesa</li>
                    </ul>
                    <p>Refunds are only available for valid reasons (damaged items, wrong products, etc.)</p>
                </div>
            </div>
        </div>
        
        <!-- Delivery Section -->
        <div class="faq-section" data-category="delivery">
            <h2>🚚 Delivery</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How is delivery fee calculated?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Delivery fee is calculated based on distance:</p>
                    <ul>
                        <li><strong>Formula:</strong> Distance × Rate per KM (KES 50)</li>
                        <li><strong>Example:</strong> 10km distance = KES 500 delivery fee</li>
                        <li><strong>Free Delivery:</strong> Orders above KES 1,000 may qualify</li>
                        <li><strong>Vendor Settings:</strong> Some vendors may offer special rates</li>
                    </ul>
                    <p>Distance is calculated automatically using the map feature when you select a vendor.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How long does delivery take?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Delivery time depends on several factors:</p>
                    <ul>
                        <li><strong>Distance:</strong> Estimated at 40 km/hour</li>
                        <li><strong>Location:</strong> Urban areas typically faster than rural</li>
                        <li><strong>Vendor processing:</strong> 1-2 days for order preparation</li>
                        <li><strong>Typical timeframe:</strong> 1-3 business days</li>
                        <li><strong>Express delivery:</strong> Available for select locations (additional fee)</li>
                    </ul>
                    <p>You can track your delivery progress in real-time through your order details.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    Can I change my delivery address after ordering?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Address changes:</p>
                    <ul>
                        <li>Contact the vendor immediately if order is still pending</li>
                        <li>If order is already shipped, address cannot be changed</li>
                        <li>You may need to arrange with the delivery person</li>
                        <li>Additional fees may apply for address changes</li>
                    </ul>
                    <p>Always double-check your address before confirming the order.</p>
                </div>
            </div>
        </div>
        
        <!-- Account Section -->
        <div class="faq-section" data-category="account">
            <h2>🔐 Account</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I reset my password?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To reset your password:</p>
                    <ol>
                        <li>Click "Forgot Password" on the login page</li>
                        <li>Enter your registered email address</li>
                        <li>Check your email for a password reset link</li>
                        <li>Click the link and enter your new password</li>
                        <li>Login with your new password</li>
                    </ol>
                    <p>If you don't receive the email, check your spam folder or contact support.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I update my profile information?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To update your profile:</p>
                    <ul>
                        <li>Log in to your account</li>
                        <li>Go to "My Profile" or "Settings"</li>
                        <li>Update your name, email, or phone number</li>
                        <li>For vendors, you can also update shop details and location</li>
                        <li>Click "Save Changes" to update</li>
                    </ul>
                    <p>Some changes may require verification for security purposes.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleAnswer(this)">
                    How do I delete my account?
                    <span class="icon">▼</span>
                </div>
                <div class="faq-answer">
                    <p>To delete your account:</p>
                    <ul>
                        <li>Contact customer support with your account details</li>
                        <li>Verify your identity for security</li>
                        <li>Ensure no pending orders or payments</li>
                        <li>Account deletion is permanent and cannot be undone</li>
                        <li>Your data will be removed within 30 days</li>
                    </ul>
                    <p>We recommend downloading any important information before account deletion.</p>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- No Results Message -->
    <div id="noResults" class="no-results" style="display: none;">
        <p>🔍 No questions found matching your search.</p>
        <p>Try different keywords or <a href="contact.php" style="background: none; color: #667eea; padding: 0;">contact support</a> for help.</p>
    </div>
    
    <!-- Contact Support -->
    <div class="contact-support">
        <h3>Still have questions?</h3>
        <p>Our support team is here to help you 24/7</p>
        <div class="support-buttons">
            <a href="contact.php" class="support-btn email">
                📧 Email Support
            </a>
            <a href="https://wa.me/254740226915" target="_blank" class="support-btn whatsapp">
                💬 WhatsApp
            </a>
            <a href="tel:+254740226915" class="support-btn phone">
                📞 Call Us
            </a>
        </div>
    </div>
    
</div>

<script>
// Toggle FAQ answer
function toggleAnswer(element) {
    element.classList.toggle('active');
    const answer = element.nextElementSibling;
    answer.classList.toggle('active');
}

// Search functionality
function searchFaq() {
    const searchTerm = document.getElementById('searchFaq').value.toLowerCase();
    const faqItems = document.querySelectorAll('.faq-item');
    let hasResults = false;
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question').innerText.toLowerCase();
        const answer = item.querySelector('.faq-answer').innerText.toLowerCase();
        
        if (question.includes(searchTerm) || answer.includes(searchTerm)) {
            item.style.display = 'block';
            hasResults = true;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show/hide no results message
    const noResults = document.getElementById('noResults');
    if (!hasResults && searchTerm !== '') {
        noResults.style.display = 'block';
    } else {
        noResults.style.display = 'none';
    }
}

// Filter by category
function filterCategory(category) {
    const sections = document.querySelectorAll('.faq-section');
    const buttons = document.querySelectorAll('.category-btn');
    
    // Update active button
    buttons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.innerText.toLowerCase().includes(category) || 
            (category === 'all' && btn.innerText === 'All Questions')) {
            btn.classList.add('active');
        }
    });
    
    // Show/hide sections based on category
    sections.forEach(section => {
        if (category === 'all') {
            section.style.display = 'block';
        } else if (section.getAttribute('data-category') === category) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    });
    
    // Clear search when filtering
    document.getElementById('searchFaq').value = '';
    document.getElementById('noResults').style.display = 'none';
}

// Back to top button
const backToTop = document.createElement('div');
backToTop.className = 'back-to-top';
backToTop.innerHTML = '↑';
backToTop.onclick = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};
document.body.appendChild(backToTop);

window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});

// Open first FAQ item by default on each section
document.querySelectorAll('.faq-section').forEach(section => {
    const firstItem = section.querySelector('.faq-item');
    if (firstItem) {
        const question = firstItem.querySelector('.faq-question');
        const answer = firstItem.querySelector('.faq-answer');
        if (question && answer) {
            // Uncomment to open first item by default
            // question.classList.add('active');
            // answer.classList.add('active');
        }
    }
});
</script>

<?php include("includes/footer.php"); ?>