<?php include("includes/header.php"); ?>

<style>
.returns-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.returns-header {
    text-align: center;
    margin-bottom: 40px;
}

.returns-header h1 {
    font-size: 36px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
}

.returns-header p {
    color: #666;
    font-size: 16px;
}

.returns-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.returns-card h2 {
    color: #333;
    font-size: 24px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #667eea;
    display: inline-block;
}

.returns-card h3 {
    color: #667eea;
    font-size: 18px;
    margin: 20px 0 10px;
}

.returns-card p {
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}

.returns-card ul {
    margin: 15px 0;
    padding-left: 20px;
}

.returns-card li {
    color: #555;
    line-height: 1.6;
    margin-bottom: 8px;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 25px 0;
}

.step-item {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: transform 0.3s;
}

.step-item:hover {
    transform: translateY(-5px);
}

.step-number {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-weight: bold;
    font-size: 20px;
}

.step-item h4 {
    margin-bottom: 10px;
    color: #333;
}

.step-item p {
    font-size: 13px;
    margin: 0;
}

.info-box {
    background: #e8f5e9;
    border-left: 4px solid #28a745;
    padding: 15px 20px;
    border-radius: 10px;
    margin: 20px 0;
}

.info-box p {
    margin: 0;
    color: #2e7d32;
}

.warning-box {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px 20px;
    border-radius: 10px;
    margin: 20px 0;
}

.warning-box p {
    margin: 0;
    color: #856404;
}

@media (max-width: 768px) {
    .returns-container {
        padding: 20px 15px;
    }
    
    .returns-card {
        padding: 25px;
    }
    
    .returns-header h1 {
        font-size: 28px;
    }
    
    .returns-card h2 {
        font-size: 20px;
    }
    
    .steps-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="returns-container">
    
    <div class="returns-header">
        <h1>🔄 Returns & Refund Policy</h1>
        <p>We want you to be completely satisfied with your purchase</p>
    </div>

    <div class="returns-card">
        <h2>📋 Returns Policy</h2>
        <p>If you're not completely satisfied with your purchase, we're here to help. Most items can be returned within <strong>7 days</strong> of delivery for a refund or exchange.</p>
        
        <h3>✅ Eligibility for Returns</h3>
        <ul>
            <li>Items must be returned within 7 days of delivery date</li>
            <li>Products must be unused, unworn, and in original condition</li>
            <li>All original tags, packaging, and accessories must be included</li>
            <li>Proof of purchase (order number) is required</li>
            <li>Items must be in resellable condition</li>
        </ul>
        
        <h3>❌ Non-Returnable Items</h3>
        <ul>
            <li><strong>Perishable goods</strong> - Food, flowers, plants</li>
            <li><strong>Personal care items</strong> - Cosmetics, toiletries, skincare</li>
            <li><strong>Intimate apparel</strong> - Underwear, swimwear, sleepwear</li>
            <li><strong>Digital products</strong> - Software, e-books, gift cards</li>
            <li><strong>Custom or personalized items</strong></li>
            <li><strong>Items on clearance or final sale</strong></li>
            <li><strong>Hazardous materials</strong></li>
        </ul>
        
        <div class="info-box">
            <p>💡 <strong>Tip:</strong> If you're unsure whether your item is returnable, contact the vendor before purchasing.</p>
        </div>
    </div>

    <div class="returns-card">
        <h2>📝 How to Return an Item</h2>
        
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-number">1</div>
                <h4>Contact Vendor</h4>
                <p>Reach out to the vendor through your order details page</p>
            </div>
            <div class="step-item">
                <div class="step-number">2</div>
                <h4>Explain Issue</h4>
                <p>Provide your order number and reason for return</p>
            </div>
            <div class="step-item">
                <div class="step-number">3</div>
                <h4>Get Approval</h4>
                <p>Vendor will review and approve/deny the return</p>
            </div>
            <div class="step-item">
                <div class="step-number">4</div>
                <h4>Ship Back</h4>
                <p>Pack item securely and ship as instructed by vendor</p>
            </div>
        </div>
    </div>

    <div class="returns-card">
        <h2>💰 Refund Process</h2>
        
        <h3>Refund Timeline</h3>
        <ul>
            <li><strong>Return received:</strong> Vendor inspects the returned item</li>
            <li><strong>Approval:</strong> 1-2 business days after inspection</li>
            <li><strong>Processing:</strong> 3-5 business days via M-Pesa</li>
            <li><strong>Notification:</strong> Email confirmation sent upon refund completion</li>
        </ul>
        
        <h3>Refund Amount</h3>
        <ul>
            <li>Full refund of product price for eligible returns</li>
            <li>Original shipping fees are non-refundable</li>
            <li>Return shipping costs are customer's responsibility (unless item is defective)</li>
        </ul>
        
        <div class="warning-box">
            <p>⚠️ <strong>Note:</strong> Refunds will be sent to the same M-Pesa number used for payment. Processing times may vary depending on your mobile network provider.</p>
        </div>
    </div>

    <div class="returns-card">
        <h2>📦 Damaged or Incorrect Items</h2>
        <p>If you received a damaged, defective, or incorrect item:</p>
        <ul>
            <li>Contact the vendor within <strong>48 hours</strong> of delivery</li>
            <li>Provide clear photos of the damage or incorrect item</li>
            <li>Vendor will arrange a replacement or full refund</li>
            <li>Return shipping costs will be covered by the vendor</li>
            <li>You may keep the incorrect item if the vendor approves</li>
        </ul>
        
        <div class="info-box">
            <p>📸 <strong>Tip:</strong> Always take photos of damaged items before disposing of packaging to speed up the claims process.</p>
        </div>
    </div>

    <div class="returns-card">
        <h2>🔄 Exchanges</h2>
        <p>We offer exchanges for items of equal value. To exchange an item:</p>
        <ul>
            <li>Return the original item following the return process</li>
            <li>Specify the item you want instead</li>
            <li>If price differs, you'll pay the difference or receive refund</li>
            <li>New item will ship after return is processed</li>
        </ul>
    </div>

    <div class="returns-card">
        <h2>⏰ Late Returns</h2>
        <p>Returns received after the 7-day window may be accepted at the vendor's discretion. Late returns may be subject to:</p>
        <ul>
            <li>Partial refund</li>
            <li>Store credit instead of cash refund</li>
            <li>Rejection of return</li>
        </ul>
    </div>

    <div class="returns-card">
        <h2>📞 Need Help?</h2>
        <p>If you have questions about returns or refunds, contact us:</p>
        <ul>
            <li><strong>Email:</strong> jkimundi2001@gmail.com</li>
            <li><strong>Phone:</strong> +254 740 226 915</li>
            <li><strong>Response Time:</strong> Within 24 hours</li>
        </ul>
    </div>

    <div class="returns-card">
        <h2>📜 Return Summary</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 10px;"><strong>Return Window</strong></td>
                <td style="padding: 10px;">7 days from delivery</td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 10px;"><strong>Refund Processing</strong></td>
                <td style="padding: 10px;">3-5 business days</td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 10px;"><strong>Return Shipping</strong></td>
                <td style="padding: 10px;">Customer pays (unless defective)</td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 10px;"><strong>Restocking Fee</strong></td>
                <td style="padding: 10px;">None for eligible returns</td>
            </tr>
            <tr>
                <td style="padding: 10px;"><strong>Damaged Items</strong></td>
                <td style="padding: 10px;">Free return + refund/replacement</td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; margin-top: 20px; color: #999; font-size: 14px;">
        <p>Last Updated: <?php echo date('F j, Y'); ?></p>
        <p>© <?php echo date("Y"); ?> Kekim Sales. All rights reserved.</p>
    </div>

</div>

<?php include("includes/footer.php"); ?>