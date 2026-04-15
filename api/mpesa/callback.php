<?php
include("../../config/db.php");

// Get raw JSON
$data = file_get_contents('php://input');

// Save raw response (debug)
file_put_contents("mpesa_log.txt", $data . PHP_EOL, FILE_APPEND);

// Decode JSON
$response = json_decode($data, true);

// Ensure callback exists
if (isset($response['Body']['stkCallback'])) {

    $callback = $response['Body']['stkCallback'];

    $resultCode = $callback['ResultCode'];
    $resultDesc = $callback['ResultDesc'];

    // If payment successful
    if ($resultCode == 0) {

        $metadata = $callback['CallbackMetadata']['Item'];

        // Default values
        $amount = 0;
        $mpesa_code = "";
        $phone = "";
        $accountReference = "";
        $order_id = 0;

        // Extract values safely
        foreach ($metadata as $item) {

            if ($item['Name'] == 'Amount') {
                $amount = $item['Value'];
            }

            if ($item['Name'] == 'MpesaReceiptNumber') {
                $mpesa_code = $item['Value'];
            }

            if ($item['Name'] == 'PhoneNumber') {
                $phone = $item['Value'];
            }

            if ($item['Name'] == 'AccountReference') {
                $accountReference = $item['Value'];
            }
        }

        // Extract order ID safely
        if (!empty($accountReference)) {
            $order_id = intval(str_replace("Order", "", $accountReference));
        }

        // Prevent duplicate insertion (important!)
        $check = $conn->query("SELECT id FROM transactions WHERE mpesa_code='$mpesa_code'");

        if ($check->num_rows == 0) {

            // Insert transaction
            $conn->query("
                INSERT INTO transactions (order_id, mpesa_code, amount, phone, status, created_at)
                VALUES ('$order_id','$mpesa_code','$amount','$phone','success', NOW())
            ");

            // Update order only if order exists
            if ($order_id > 0) {
                $conn->query("
                    UPDATE orders 
                    SET status='Paid' 
                    WHERE id='$order_id'
                ");
            }
        }

    } else {

        // Payment failed
        $conn->query("
            INSERT INTO transactions (order_id, mpesa_code, amount, phone, status, created_at)
            VALUES (NULL, NULL, 0, NULL, 'failed', NOW())
        ");
    }
}
?>