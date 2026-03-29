<?php
require_once "../vendor/autoload.php"; // Composer autoload
include("../config/db.php");


use OpenAI\Client;

// Initialize OpenAI client
$openai = new Client('YOUR_OPENAI_API_KEY');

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
              ". Suggest 5 related products from an e-commerce store, including product names and categories.";

    // Call OpenAI API
    $response = $openai->chat()->create([
        'model' => 'gpt-4o-mini',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful e-commerce recommendation assistant.'],
            ['role' => 'user', 'content' => $prompt]
        ],
        'max_tokens' => 300
    ]);

    $text = $response->choices[0]->message->content;

    // Parse GPT output (simple parsing: assume "Product Name - Category" per line)
    $lines = explode("\n", $text);
    foreach($lines as $line){
        if(strpos($line, "-") !== false){
            list($name, $category) = array_map('trim', explode("-", $line));
            // Find matching products in database
            $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? LIMIT 1");
            $like = "%$name%";
            $stmt->bind_param("s", $like);
            $stmt->execute();
            $res2 = $stmt->get_result();
            if($product = $res2->fetch_assoc()){
                $recommendations[] = $product;
            }
        }
    }
}

// Display recommendations
if(!empty($recommendations)){
    echo "<h3>AI-Based Recommendations</h3><div style='display:flex; gap:15px; flex-wrap:wrap;'>";
    foreach($recommendations as $r){
        echo "<div style='border:1px solid #ccc; padding:10px; border-radius:8px; width:180px; text-align:center;'>";
        echo "<img src='../assets/images/".$r['image']."' style='width:100%; height:auto;'><br>";
        echo "<strong>".$r['name']."</strong><br>";
        echo "KES ".$r['price']."<br>";
        echo "<a href='cart.php?add=".$r['id']."' style='background:#28a745;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;'>Add to Cart</a>";
        echo "</div>";
    }
    echo "</div>";
}
?>