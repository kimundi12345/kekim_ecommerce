<?php include("includes/header.php"); ?>
<?php include("config/db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Kekim E-commerce</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Additional inline styles for better visibility */
        .hero-section {
            text-align: center;
            padding: 60px 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            margin-bottom: 40px;
        }
        
        .features-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            margin: 40px 0;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            width: 260px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .feature-card h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 20px;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.5;
        }
        
        .quick-links {
            text-align: center;
            margin: 40px 0;
            padding: 30px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
        }
        
        .quick-links a {
            margin: 0 15px;
            padding: 10px 20px;
        }
        
        .cta-section {
            margin-top: 40px;
            text-align: center;
            padding: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            color: white;
        }
        
        .cta-section h2 {
            color: white;
            margin-bottom: 15px;
        }
        
        .cta-section p {
            color: rgba(255,255,255,0.9);
            margin-bottom: 20px;
        }
        
        .warning-text {
            background: rgba(255, 0, 0, 0.1);
            border-left: 4px solid #dc3545;
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
            color: #dc3545;
            font-weight: bold;
        }
        
        .btn-shop {
            background: #28a745;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s;
            margin: 5px;
        }
        
        .btn-shop:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .btn-sell {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s;
            margin: 5px;
        }
        
        .btn-sell:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }
        
        .btn-contact {
            background: #ffc107;
            color: #333;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-contact:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }
        
        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-size: 32px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 30px 20px;
            }
            
            .feature-card {
                width: 100%;
                max-width: 280px;
            }
            
            .quick-links a {
                display: inline-block;
                margin: 10px;
            }
            
            .cta-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    
    <!-- 🏠 HERO SECTION -->
    <div class="hero-section">
        <h1 style="font-size: 48px; margin-bottom: 20px; color: #333;">Welcome to Kekim Sales 🛒</h1>
        <p style="font-size: 18px; color: #666; max-width: 600px; margin: 0 auto;">
            Your trusted marketplace for buying and selling products locally.
        </p>

        <div style="margin-top: 30px;">
            <a href="customer/shop.php" class="btn-shop">
                🛍️ Start Shopping
            </a>
            <a href="vendor/login.php" class="btn-sell">
                🏪 Sell Your Products
            </a>
        </div>
    </div>

    <!-- ⭐ FEATURES SECTION -->
    <h2 class="section-title">Why Choose Kekim Sales?</h2>
    
    <div class="features-grid">
        <div class="feature-card">
            <div style="font-size: 48px; margin-bottom: 15px;">📦</div>
            <h3>Wide Products</h3>
            <p>Explore a variety of products from trusted vendors across different categories.</p>
        </div>

        <div class="feature-card">
            <div style="font-size: 48px; margin-bottom: 15px;">💳</div>
            <h3>Easy Payments</h3>
            <p>Secure checkout with M-Pesa integration for fast and convenient payments.</p>
        </div>

        <div class="feature-card">
            <div style="font-size: 48px; margin-bottom: 15px;">📍</div>
            <h3>Nearby Vendors</h3>
            <p>Find sellers near you using our smart location-based discovery feature.</p>
        </div>

        <div class="feature-card">
            <div style="font-size: 48px; margin-bottom: 15px;">🚚</div>
            <h3>Fast Delivery</h3>
            <p>Quick and reliable delivery system with real-time tracking and updates.</p>
        </div>
    </div>

    <!-- 🛒 QUICK LINKS -->
    <div class="quick-links">
        <h2 style="color: #333; margin-bottom: 20px;">Quick Access</h2>
        <a href="customer/shop.php" class="btn-shop">Shop Products</a>
        <a href="vendor/login.php" class="btn-sell">Vendor Login</a>
        <a href="admin/login.php" class="btn-dark" style="background: #343a40;">Admin Panel</a>
        <a href="usermanual.php" class="btn-info" style="background: #17a2b8;">📖 User Manual</a>
    </div>

    <!-- 📢 CALL TO ACTION -->
    <div class="cta-section">
        <h2>Start Your Online Business Today 🚀</h2>
        <p>Join Kekim Sales and grow your business with powerful digital tools.</p>
        
        <div class="warning-text">
            ⚠️ Vendor registration is restricted. Please contact the administrator for approval.
        </div>
        
        <div style="margin: 20px 0;">
            <a href="contact.php" class="btn-contact">
                📧 Contact Administrator
            </a>
        </div>
        
        <p style="margin-top: 15px; font-size: 14px;">
            Or contact us directly: <strong>jkimundi2001@gmail.com</strong>
        </p>
    </div>
    
    <!-- Additional Info: How It Works -->
    <div style="margin-top: 50px; padding: 30px; background: rgba(255,255,255,0.9); border-radius: 15px;">
        <h2 style="text-align: center; color: #333; margin-bottom: 30px;">How It Works</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div style="text-align: center;">
                <div style="font-size: 36px; background: #667eea; width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; margin-bottom: 15px;">1</div>
                <h3 style="color: #667eea;">Browse Products</h3>
                <p style="color: #666;">Explore thousands of products from trusted vendors</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 36px; background: #667eea; width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; margin-bottom: 15px;">2</div>
                <h3 style="color: #667eea;">Add to Cart</h3>
                <p style="color: #666;">Select items and add them to your shopping cart</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 36px; background: #667eea; width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; margin-bottom: 15px;">3</div>
                <h3 style="color: #667eea;">Checkout & Pay</h3>
                <p style="color: #666;">Complete payment securely via M-Pesa</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 36px; background: #667eea; width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; margin-bottom: 15px;">4</div>
                <h3 style="color: #667eea;">Get Delivery</h3>
                <p style="color: #666;">Track your order and receive it at your doorstep</p>
            </div>
        </div>
    </div>
    
    <!-- Statistics Section -->
    <?php
    // Get some statistics to display
    $total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0;
    $total_vendors = $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total'] ?? 0;
    $total_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='delivered'")->fetch_assoc()['total'] ?? 0;
    ?>
    
    <div style="margin-top: 50px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; text-align: center; color: white;">
            <div style="font-size: 36px; font-weight: bold;"><?php echo number_format($total_products); ?></div>
            <div>Products Available</div>
        </div>
        <div style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); padding: 25px; border-radius: 15px; text-align: center; color: white;">
            <div style="font-size: 36px; font-weight: bold;"><?php echo number_format($total_vendors); ?></div>
            <div>Trusted Vendors</div>
        </div>
        <div style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); padding: 25px; border-radius: 15px; text-align: center; color: white;">
            <div style="font-size: 36px; font-weight: bold;"><?php echo number_format($total_orders); ?></div>
            <div>Happy Customers</div>
        </div>
        <div style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); padding: 25px; border-radius: 15px; text-align: center; color: white;">
            <div style="font-size: 36px; font-weight: bold;">24/7</div>
            <div>Customer Support</div>
        </div>
    </div>
    
</div>


<?php include("includes/footer.php"); ?>