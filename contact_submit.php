<?php
session_start();
include("config/db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if($stmt->execute()){
        $_SESSION['success'] = "✅ Message sent successfully!";
    } else {
        $_SESSION['error'] = "❌ Failed to send message.";
    }

    $stmt->close();
    $conn->close();

    // REDIRECT BACK TO CONTACT PAGE
    header("Location: contact.php");
    exit();
}
?>