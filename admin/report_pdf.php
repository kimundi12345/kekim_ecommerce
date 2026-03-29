<?php
require '../vendor/autoload.php';

use Dompdf\Dompdf;

include("../config/db.php");

// Fetch data
$total_sales = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE status='success'")
                    ->fetch_assoc()['total'] ?? 0;

$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")
                     ->fetch_assoc()['total'];

$total_vendors = $conn->query("SELECT COUNT(*) as total FROM vendors")
                      ->fetch_assoc()['total'];

$total_products = $conn->query("SELECT COUNT(*) as total FROM products")
                       ->fetch_assoc()['total'];

$total_transactions = $conn->query("SELECT COUNT(*) as total FROM transactions")
                           ->fetch_assoc()['total'];

// HTML for PDF
$html = "
<h1 style='text-align:center;'>Kekim Sales Report</h1>
<hr>

<h3>Total Sales: KES $total_sales</h3>
<h3>Total Orders: $total_orders</h3>
<h3>Total Vendors: $total_vendors</h3>
<h3>Total Products: $total_products</h3>
<h3>Total Transactions: $total_transactions</h3>

<br><br>
<p>Generated on: ".date("Y-m-d H:i:s")."</p>
";

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output
$dompdf->stream("Kekim_Report.pdf", ["Attachment" => true]);