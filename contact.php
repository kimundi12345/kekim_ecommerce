<?php include("includes/header.php"); ?>
<?php

if(isset($_SESSION['success'])){
    echo "<p style='color:green; text-align:center;'>".$_SESSION['success']."</p>";
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])){
    echo "<p style='color:red; text-align:center;'>".$_SESSION['error']."</p>";
    unset($_SESSION['error']);
}
?>

<link rel="stylesheet" href="assets/css/style.css">

<style>
/* Enhanced styling without changing functionality */
.contact-wrapper {
    max-width: 700px;
    margin: 40px auto;
    padding: 0 20px;
}

.contact-header {
    text-align: center;
    margin-bottom: 30px;
}

.contact-header h2 {
    font-size: 28px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
}

.contact-header h2 b {
    background: none;
    -webkit-text-fill-color: initial;
    color: #667eea;
}

.contact-header p {
    color: #666;
    margin-top: 10px;
}

.contact-form-container {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.3s;
    box-sizing: border-box;
    font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.thank-you-note {
    text-align: center;
    padding: 10px;
    background: #e8f5e9;
    border-radius: 10px;
    color: #2e7d32;
    font-weight: bold;
    margin: 10px 0;
}

.btn-send {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-send:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40,167,69,0.3);
}

.contact-info {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    padding: 25px;
    text-align: center;
}

.contact-info h3 {
    margin-bottom: 20px;
    color: #333;
    font-size: 20px;
}

.contact-info h3::before {
    content: "📍 ";
}

.info-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin: 15px 0;
    padding: 10px;
    background: white;
    border-radius: 12px;
    transition: transform 0.3s;
}

.info-item:hover {
    transform: translateX(5px);
}

.info-icon {
    font-size: 24px;
}

.info-text {
    font-size: 16px;
    color: #555;
}

.info-text a {
    color: #667eea;
    text-decoration: none;
}

.info-text a:hover {
    text-decoration: underline;
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
}

.social-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: white;
    border-radius: 25px;
    text-decoration: none;
    color: #555;
    transition: all 0.3s;
}

.social-link:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .contact-wrapper {
        margin: 20px auto;
    }
    
    .contact-form-container {
        padding: 25px;
    }
    
    .info-item {
        flex-direction: column;
        text-align: center;
    }
    
    .social-links {
        flex-direction: column;
        align-items: center;
    }
    
    .social-link {
        width: 80%;
        justify-content: center;
    }
}
</style>

<div class="contact-wrapper">

    <div class="contact-header">
        <h2><b>📞 Contact Us</b></h2>
        <p>Share with us your complaints, thoughts, and ideas here</p>
    </div>

    <div class="contact-form-container">
        <form method="POST" action="contact_submit.php" style="display:flex; flex-direction:column; gap:15px;">
            <div class="form-group">
                <input type="text" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            </div>
            <div class="thank-you-note">
                <strong>✨ Thank you for reaching out! We'll get back to you soon.</strong>
            </div>
            <button type="submit" class="btn-send">📧 Send Message</button>
        </form>
    </div>

    <div class="contact-info">
        <h3>Contact Information</h3>
        
        <div class="info-item">
            <div class="info-icon">📧</div>
            <div class="info-text">
                <strong>Email:</strong> <a href="mailto:jkimundi2001@gmail.com">jkimundi2001@gmail.com</a>
            </div>
        </div>
        
        <div class="info-item">
            <div class="info-icon">📞</div>
            <div class="info-text">
                <strong>Phone:</strong> <a href="tel:+254740226915">+254 740 226 915</a>
            </div>
        </div>
        
        <div class="info-item">
            <div class="info-icon">📍</div>
            <div class="info-text">
                <strong>Location:</strong> Nairobi, Kenya
            </div>
        </div>
        
        <div class="social-links">
            <a href="https://wa.me/254740226915" target="_blank" class="social-link">
                <span>💬</span> WhatsApp
            </a>
            <a href="mailto:jkimundi2001@gmail.com" class="social-link">
                <span>✉️</span> Email Us
            </a>
            <a href="tel:+254740226915" class="social-link">
                <span>📞</span> Call Us
            </a>
        </div>
    </div>

</div>

<?php include("includes/footer.php"); ?>