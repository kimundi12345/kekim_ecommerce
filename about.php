<?php include("includes/header.php"); ?>

<link rel="stylesheet" href="assets/css/style.css">

<style>
.about-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.about-header {
    text-align: center;
    margin-bottom: 40px;
}

.about-header h2 {
    font-size: 36px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
}

.about-header h2::before {
    content: "📖 ";
    background: none;
    -webkit-text-fill-color: initial;
}

.about-header p {
    color: #666;
    font-size: 16px;
}

.about-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.about-card h3 {
    color: #667eea;
    font-size: 22px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}

.about-card p {
    color: #555;
    line-height: 1.7;
    margin-bottom: 15px;
}

.about-card ul {
    margin: 15px 0;
    padding-left: 20px;
}

.about-card li {
    color: #555;
    line-height: 1.7;
    margin-bottom: 10px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin: 30px 0;
    text-align: center;
}

.stat-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px;
    border-radius: 15px;
    transition: transform 0.3s;
}

.stat-box:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin: 30px 0;
}

.feature-item {
    text-align: center;
    padding: 25px;
    background: #f8f9fa;
    border-radius: 15px;
    transition: all 0.3s;
}

.feature-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.feature-icon {
    font-size: 48px;
    margin-bottom: 15px;
}

.feature-item h4 {
    color: #333;
    margin-bottom: 10px;
}

.feature-item p {
    font-size: 14px;
    margin: 0;
}

/* Founder Section Styles */
.founder-section {
    display: flex;
    gap: 35px;
    align-items: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 30px;
    border-radius: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.founder-image {
    flex: 0 0 180px;
    text-align: center;
}

.founder-image img {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #667eea;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
}

.founder-image img:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.founder-avatar-placeholder {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 70px;
    margin: 0 auto;
    border: 4px solid white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.founder-details {
    flex: 1;
}

.founder-details h3 {
    color: #333;
    font-size: 28px;
    margin-bottom: 5px;
    border-bottom: none;
    padding-bottom: 0;
}

.founder-title {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 5px 15px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 15px;
}

.founder-bio {
    color: #555;
    line-height: 1.7;
    margin-bottom: 20px;
}

.founder-social {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.social-icon {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    background: white;
    color: #555;
    text-decoration: none;
    border-radius: 30px;
    transition: all 0.3s;
    font-size: 14px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.social-icon:hover {
    background: #667eea;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(102,126,234,0.3);
}

/* Team Grid */
.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 25px;
    margin: 30px 0;
}

.team-member {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 15px;
    transition: all 0.3s;
}

.team-member:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.team-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 40px;
    color: white;
}

.team-name {
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
}

.team-role {
    font-size: 12px;
    color: #666;
}

/* CTA Box */
.cta-box {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    text-align: center;
    padding: 40px;
    border-radius: 20px;
    margin-top: 30px;
}

.cta-box h3 {
    color: white;
    border-bottom: none;
    margin-bottom: 15px;
}

.cta-box p {
    color: rgba(255,255,255,0.9);
    margin-bottom: 20px;
}

.btn-cta {
    display: inline-block;
    background: white;
    color: #28a745;
    padding: 12px 30px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .about-container {
        padding: 20px 15px;
    }
    
    .about-card {
        padding: 25px;
    }
    
    .about-header h2 {
        font-size: 28px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .founder-section {
        flex-direction: column;
        text-align: center;
        padding: 25px;
    }
    
    .founder-social {
        justify-content: center;
    }
    
    .founder-details h3 {
        font-size: 24px;
    }
    
    .team-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .team-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="about-container">

    <div class="about-header">
        <h2>About Kekim Sales</h2>
        <p>Your trusted marketplace for local businesses</p>
    </div>

    <div class="about-card">
        <h3>🏪 Who We Are</h3>
        <p>Welcome to our platform — a modern e-commerce system designed to help local businesses grow through digital technology. Our system allows vendors to sell products online, manage inventory, and track orders efficiently.</p>
        <p>The platform integrates secure mobile payments using M-Pesa, real-time order tracking, and advanced analytics to help businesses make informed decisions.</p>
        <p>Customers can browse products, add items to their cart, and enjoy a seamless checkout experience while receiving notifications on their orders.</p>
    </div>

    <!-- Statistics Section -->
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-number">14+</div>
            <div class="stat-label">Products</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">4+</div>
            <div class="stat-label">Vendors</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">189+</div>
            <div class="stat-label">Orders</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">1.8M+</div>
            <div class="stat-label">Revenue (KES)</div>
        </div>
    </div>

    <div class="about-card">
        <h3>🚀 Our Mission</h3>
        <p>To empower local businesses by providing a powerful, easy-to-use digital marketplace that enhances sales, efficiency, and customer engagement.</p>
    </div>

    <div class="about-card">
        <h3>💡 Our Vision</h3>
        <p>To become a leading e-commerce platform that connects vendors and customers seamlessly using modern technology and AI-driven insights.</p>
    </div>

    <div class="about-card">
        <h3>⭐ Our Core Values</h3>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">🔒</div>
                <h4>Security</h4>
                <p>Secure payments and data protection</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🤝</div>
                <h4>Trust</h4>
                <p>Building honest relationships</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💡</div>
                <h4>Innovation</h4>
                <p>Leveraging cutting-edge technology</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🌍</div>
                <h4>Inclusion</h4>
                <p>Empowering all businesses</p>
            </div>
        </div>
    </div>

    <div class="about-card">
        <h3>🛠️ What We Offer</h3>
        <ul>
            <li><strong>For Customers:</strong> Easy product discovery, secure M-Pesa payments, order tracking, and location-based vendor search</li>
            <li><strong>For Vendors:</strong> Product management tools, order processing, sales analytics, and low stock alerts</li>
            <li><strong>For Admin:</strong> Platform oversight, vendor management, sales reporting, and AI-powered insights</li>
        </ul>
    </div>

    <div class="about-card">
        <h3>🌟 Why Choose Us</h3>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">📍</div>
                <h4>Local Focus</h4>
                <p>Tailored for Kenyan businesses</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <h4>M-Pesa Integration</h4>
                <p>Seamless mobile payments</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🗺️</div>
                <h4>Location-Based</h4>
                <p>Find nearby vendors easily</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <h4>AI Insights</h4>
                <p>Data-driven decisions</p>
            </div>
        </div>
    </div>

    <!-- Founder Section with Photo - FIXED PATH -->
    <div class="founder-section">
        <div class="founder-image">
            <?php 
            // Try multiple possible paths
            $image_found = false;
            $possible_paths = [
                "assets/images/founder.jpg",
                "assets/images/founder.png",
                "../assets/images/founder.jpg",
                "../assets/images/founder.png",
                "/kekim_ecommerce/assets/images/founder.jpg",
                "/kekim_ecommerce/assets/images/founder.jpg",
                  "/C:xampp/htdocs/kekim_ecommerce/assets/images/founder.png",
                "/kekim_ecommerce/assets/images/founder.png"
            ];
            
            foreach($possible_paths as $path) {
                // Convert to filesystem path to check
                $fs_path = $_SERVER['DOCUMENT_ROOT'] . "/kekim_ecommerce/" . ltrim($path, '/');
                $fs_path = str_replace("/kekim_ecommerce/kekim_ecommerce", "/kekim_ecommerce", $fs_path);
                
                if(file_exists($fs_path)) {
                    $image_found = true;
                    $image_src = $path;
                    break;
                }
            }
            
            if($image_found): 
            ?>
                <img src="<?php echo $image_src; ?>" alt="Justus Kimundi - Founder">
            <?php else: ?>
                <div class="founder-avatar-placeholder">👨‍💻</div>
            <?php endif; ?>
        </div>
        <div class="founder-details">
            <h3>Justus Kimundi</h3>
            <div class="founder-title">🌟 Founder & Lead Developer</div>
            <p class="founder-bio">Passionate about technology and empowering local businesses through digital solutions. With expertise in web development, API integration, and e-commerce systems, Justus built this platform to help Kenyan businesses thrive in the digital economy. Dedicated to creating innovative solutions that make a real difference in the community.</p>
            <div class="founder-social">
                <a href="mailto:jkimundi2001@gmail.com" class="social-icon">📧 Email</a>
                <a href="https://wa.me/254740226915" target="_blank" class="social-icon">💬 WhatsApp</a>
                <a href="#" target="_blank" class="social-icon">🔗 LinkedIn</a>
                <a href="#" target="_blank" class="social-icon">💻 GitHub</a>
            </div>
        </div>
    </div>

    <!-- Team Members -->
    <div class="about-card">
        <h3>👥 Our Team</h3>
        <div class="team-grid">
            <div class="team-member">
                <div class="team-avatar">👩‍💼</div>
                <div class="team-name">Support Team</div>
                <div class="team-role">Customer Support</div>
            </div>
            <div class="team-member">
                <div class="team-avatar">📦</div>
                <div class="team-name">Vendor Team</div>
                <div class="team-role">Vendor Relations</div>
            </div>
            <div class="team-member">
                <div class="team-avatar">🔒</div>
                <div class="team-name">Security Team</div>
                <div class="team-role">Data Protection</div>
            </div>
            <div class="team-member">
                <div class="team-avatar">🎨</div>
                <div class="team-name">Design Team</div>
                <div class="team-role">UI/UX Design</div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="cta-box">
        <h3>Ready to Start Selling?</h3>
        <p>Join our platform today and reach more customers online</p>
        <a href="/kekim_ecommerce/vendor/register.php" class="btn-cta">Become a Vendor →</a>
    </div>

</div>

<?php include("includes/footer.php"); ?>