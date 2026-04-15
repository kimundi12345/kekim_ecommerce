</div> <!-- end container -->

<!-- FOOTER -->
<style>
/* Enhanced footer styling without changing functionality */
.footer {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #ffffff;
    padding: 50px 20px 20px;
    margin-top: 50px;
    position: relative;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #28a745, #ffc107);
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-bottom: 30px;
}

.footer-section h3 {
    color: #ffffff;
    font-size: 18px;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
    display: inline-block;
}

.footer-section h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.footer-section ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
}

.footer-section ul li a {
    color: #ccc;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.footer-section ul li a:hover {
    color: #667eea;
    transform: translateX(5px);
}

.footer-section p {
    color: #ccc;
    margin: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-section p i {
    width: 20px;
    color: #667eea;
}

.social-links {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.social-links a {
    color: #ccc;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    background: rgba(255,255,255,0.05);
    border-radius: 25px;
}

.social-links a:hover {
    color: #ffffff;
    background: #667eea;
    transform: translateY(-3px);
}

.footer-divider {
    margin: 25px 0;
    border: none;
    height: 1px;
    background: linear-gradient(90deg, transparent, #555, transparent);
}

.copyright {
    text-align: center;
    color: #888;
    font-size: 14px;
    padding-top: 15px;
}

.copyright a {
    color: #667eea;
    text-decoration: none;
}

.copyright a:hover {
    text-decoration: underline;
}

.back-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #667eea;
    color: white;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.back-to-top.show {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background: #5a67d8;
    transform: translateY(-5px);
}

@media (max-width: 768px) {
    .footer {
        padding: 40px 15px 15px;
    }
    
    .footer-grid {
        gap: 30px;
    }
    
    .footer-section {
        text-align: center;
    }
    
    .footer-section h3::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .footer-section p {
        justify-content: center;
    }
    
    .social-links {
        justify-content: center;
    }
}
</style>

<footer class="footer">
    <div class="footer-container">
        
        <div class="footer-grid">
            
            <!-- 📌 QUICK LINKS -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="/kekim_ecommerce/index.php">🏠 Home</a></li>
                    <li><a href="/kekim_ecommerce/about.php">ℹ️ About</a></li>
                    <li><a href="/kekim_ecommerce/contact.php">📞 Contact</a></li>
                    <li><a href="/kekim_ecommerce/customer/shop.php">🛍️ Shop</a></li>
                    <li><a href="/kekim_ecommerce/usermanual.php">📖 User Manual</a></li>
                    <li><a href="/kekim_ecommerce/faq.php">❓ FAQ</a></li>
                </ul>
            </div>

            <!-- 📞 CONTACT -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><span>✉️</span> <a href="mailto:jkimundi2001@gmail.com" style="color:#ccc; text-decoration:none;">jkimundi2001@gmail.com</a></p>
                <p><span>📞</span> <a href="tel:+254740226915" style="color:#ccc; text-decoration:none;">+254 740 226 915</a></p>
                <p><span>📍</span> Nairobi, Kenya</p>
                <p><span>⏰</span> Mon - Sat: 9:00 AM - 6:00 PM</p>
            </div>

            <!-- 🌐 SOCIAL LINKS -->
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="https://facebook.com/" target="_blank">📘 Facebook</a>
                    <a href="https://www.instagram.com/" target="_blank">📷 Instagram</a>
                    <a href="https://x.com/" target="_blank">🐦 Twitter</a>
                    <a href="https://wa.me/254740226915" target="_blank">💬 WhatsApp</a>
                </div>
            </div>

            <!-- NEWSLETTER / SUPPORT -->
            <div class="footer-section">
                <h3>Support</h3>
                <ul>
                    <li><a href="/kekim_ecommerce/contact.php">💬 Customer Support</a></li>
                    <li><a href="/kekim_ecommerce/returns.php">🔄 Returns Policy</a></li>
                    <li><a href="/kekim_ecommerce/privacy.php">🔒 Privacy Policy</a></li>
                    <li><a href="/kekim_ecommerce/terms.php">📜 Terms & Conditions</a></li>
                </ul>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="copyright">
            <p>&copy; <?php echo date("Y"); ?> Kekim Sales. All rights reserved. | Designed with ❤️ for local businesses</p>
            <p style="margin-top: 5px; font-size: 12px;">
                <a href="/kekim_ecommerce/index.php">Home</a> | 
                <a href="/kekim_ecommerce/privacy.php">Privacy</a> | 
                <a href="/kekim_ecommerce/terms.php">Terms</a>
            </p>
        </div>

    </div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
    ↑
</div>

<script>
// Back to top button visibility
window.addEventListener('scroll', function() {
    const backToTop = document.querySelector('.back-to-top');
    if (window.scrollY > 300) {
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});
</script>

</body>
</html>