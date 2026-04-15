<?php
require_once "../vendor/autoload.php"; // Composer autoload
include("../config/db.php");

// ✅ CORRECT WAY - Use the Factory pattern
use OpenAI\Factory;

// Your OpenAI API Key (store securely - consider using environment variable)
$apiKey = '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'; // Replace with your new API key

try {
    // ✅ Correct initialization
    $factory = new Factory();
    $openai = $factory->withApiKey($apiKey)->make();
    
    $cart_items = $_SESSION['cart'] ?? [];
    $recommendations = [];

    if (!empty($cart_items)) {
        // Get names of products in cart
        $ids = implode(",", array_keys($cart_items));
        $res = $conn->query("SELECT name FROM products WHERE id IN ($ids)");
        
        $cart_names = [];
        while($row = $res->fetch_assoc()){
            $cart_names[] = $row['name'];
        }

        // Create a prompt for GPT
        $prompt = "I have the following products in my cart: " . implode(", ", $cart_names) . 
                  ". Suggest 5 related products from an e-commerce store. Return ONLY product names, one per line, without any other text.";

        // Call OpenAI API - ✅ Correct way
        $response = $openai->chat()->create([
            'model' => 'gpt-3.5-turbo', // Using gpt-3.5-turbo (more stable)
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful e-commerce recommendation assistant. Return only product names, one per line.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'max_tokens' => 150,
            'temperature' => 0.7
        ]);

        // ✅ Correct way to access response
        $text = $response['choices'][0]['message']['content'];
        
        // Parse GPT output
        $lines = explode("\n", trim($text));
        foreach($lines as $line){
            $product_name = trim($line);
            if(!empty($product_name)){
                // Find matching products in database
                $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? LIMIT 1");
                $like = "%$product_name%";
                $stmt->bind_param("s", $like);
                $stmt->execute();
                $res2 = $stmt->get_result();
                if($product = $res2->fetch_assoc()){
                    $recommendations[] = $product;
                }
            }
        }
    }
    
    // If no AI recommendations or cart empty, show popular products
    if (empty($recommendations)) {
        $popular = $conn->query("
            SELECT p.*, COALESCE(SUM(oi.quantity), 0) as sold
            FROM products p
            LEFT JOIN order_items oi ON p.id = oi.product_id
            GROUP BY p.id
            ORDER BY sold DESC
            LIMIT 4
        ");
        while($row = $popular->fetch_assoc()) {
            $recommendations[] = $row;
        }
    }

} catch (Exception $e) {
    // Fallback if AI fails
    error_log("OpenAI API Error: " . $e->getMessage());
    $recommendations = [];
    $fallback = $conn->query("SELECT * FROM products ORDER BY RAND() LIMIT 4");
    while($row = $fallback->fetch_assoc()) {
        $recommendations[] = $row;
    }
}

// Display recommendations
if(!empty($recommendations)){
    ?>
    <style>
    .ai-recommendations {
        margin-top: 30px;
        padding: 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
    }
    .ai-recommendations h3 {
        margin-bottom: 20px;
        color: #333;
    }
    .ai-recommendations h3::before {
        content: "🤖 ";
    }
    .rec-grid {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .rec-card {
        background: white;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 8px;
        width: 180px;
        text-align: center;
        transition: transform 0.3s;
    }
    .rec-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .rec-card img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 5px;
    }
    .rec-card strong {
        display: block;
        margin: 10px 0 5px;
    }
    .rec-card .price {
        color: #28a745;
        font-weight: bold;
        margin: 5px 0;
    }
    .rec-card .btn-add {
        background: #28a745;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
        display: inline-block;
    }
    .rec-card .btn-add:hover {
        background: #218838;
    }
    </style>
    
    <div class="ai-recommendations">
        <h3>Recommended for You</h3>
        <div class="rec-grid">
            <?php foreach($recommendations as $r): ?>
            <div class="rec-card">
                <?php if($r['image'] && file_exists("../assets/images/".$r['image'])): ?>
                    <img src="../assets/images/<?php echo $r['image']; ?>" alt="<?php echo htmlspecialchars($r['name']); ?>">
                <?php else: ?>
                    <div style="width: 100px; height: 100px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; margin: 0 auto; border-radius: 5px;">📦</div>
                <?php endif; ?>
                <strong><?php echo htmlspecialchars($r['name']); ?></strong>
                <div class="price">KES <?php echo number_format($r['price'], 2); ?></div>
                <a href="cart.php?add=<?php echo $r['id']; ?>" class="btn-add">➕ Add to Cart</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
?>