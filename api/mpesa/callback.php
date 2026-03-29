<?php
include("../../config/db.php");

// Get raw JSON
$data = file_get_contents('php://input');

// Save raw response (for debugging)
file_put_contents("mpesa_log.txt", $data . PHP_EOL, FILE_APPEND);

// Decode JSON
$response = json_decode($data, true);

// Check if callback exists
if (isset($response['Body']['stkCallback'])) {

    $callback = $response['Body']['stkCallback'];

    $resultCode = $callback['ResultCode'];
    $resultDesc = $callback['ResultDesc'];
    $merchantRequestID = $callback['MerchantRequestID'];
    $checkoutRequestID = $callback['CheckoutRequestID'];

    // If payment successful
    if ($resultCode == 0) {

        $metadata = $callback['CallbackMetadata']['Item'];

        $amount = $metadata[0]['Value'];
        $mpesa_code = $metadata[1]['Value'];
        $phone = $metadata[4]['Value'];

        // 🔹 Extract order ID from AccountReference
        $accountReference = "";
        foreach ($metadata as $item) {
            if ($item['Name'] == 'AccountReference') {
                $accountReference = $item['Value'];
            }
        }

        // Example: "Order5" → extract 5
        $order_id = intval(str_replace("Order", "", $accountReference));

        // Save transaction
        $conn->query("
            INSERT INTO transactions (order_id, mpesa_code, amount, phone, status)
            VALUES ('$order_id','$mpesa_code','$amount','$phone','success')
        ");

        // Update order status
        $conn->query("
            UPDATE orders SET status='Paid' WHERE id='$order_id'
        ");

    } else {
        // Payment failed
        $conn->query("
            INSERT INTO transactions (status)
            VALUES ('failed')
        ");
    }
}
?>