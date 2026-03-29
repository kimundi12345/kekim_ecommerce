<?php
include("../includes/header.php");
include("../config/db.php");

require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// GET MESSAGE ID
if (!isset($_GET['id'])) {
    echo "<p style='text-align:center; color:red;'>Invalid request</p>";
    exit();
}

$id = $_GET['id'];

// FETCH MESSAGE
$result = $conn->query("SELECT * FROM messages WHERE id=$id");
$message = $result->fetch_assoc();

if (!$message) {
    echo "<p style='text-align:center; color:red;'>Message not found</p>";
    exit();
}

// SEND REPLY
if (isset($_POST['send'])) {

    $mail = new PHPMailer(true);

    try {
        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jkimundi2001@gmail.com'; // your Gmail
        $mail->Password = 'ksvdvvepwfizazsu'; // App password (NO spaces)
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // EMAIL DETAILS
        $mail->setFrom('jkimundi2001@gmail.com', 'Kekim Sales');
        $mail->addAddress($message['email']); // recipient

        // CONTENT
        $mail->isHTML(true);
        $mail->Subject = $_POST['subject'];
        $mail->Body = nl2br($_POST['message']);

        $mail->send();

        echo "<p style='color:green; text-align:center;'>✅ Reply sent successfully!</p>";

    } catch (Exception $e) {
        echo "<p style='color:red; text-align:center;'>❌ Mailer Error: {$mail->ErrorInfo}</p>";
    }
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<h2 style="text-align:center;">✉ Reply to Customer</h2>

<div style="max-width:600px; margin:auto; background:#f8f9fa; padding:20px; border-radius:10px;">

    <p><strong>Customer Email:</strong> <?php echo $message['email']; ?></p>

    <p><strong>Original Message:</strong></p>
    <p style="background:#eee; padding:10px; border-radius:5px;">
        <?php echo $message['message']; ?>
    </p>

    <form method="POST">
        <input type="text" name="subject" placeholder="Subject" required 
               style="width:100%; padding:10px; margin-bottom:10px;">

        <textarea name="message" rows="6" placeholder="Write your reply..." required
                  style="width:100%; padding:10px;"></textarea>

        <button type="submit" name="send" class="btn" style="margin-top:10px;">
            📤 Send Reply
        </button>
    </form>

</div>

<?php include("../includes/footer.php"); ?>