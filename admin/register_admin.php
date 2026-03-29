<?php
include("../includes/header.php");
include("../config/db.php");

// Ensure only logged-in admins can register another admin
if (!isset($_SESSION['admin_id'])) {
   header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $check = $conn->query("SELECT * FROM admin WHERE email='$email'");
    if ($check->num_rows > 0) {
        $message = "Admin with this email already exists!";
    } else {
        $conn->query("INSERT INTO admin (name, email, password) VALUES ('$name','$email','$password')");
        $message = "New admin registered successfully!";
    }
}
?>

<h2>Register New Admin</h2>

<?php
if ($message != "") {
    echo "<div class='card' style='text-align:center;'>$message</div>";
}
?>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="register">Register Admin</button>
</form>

<?php include("../includes/footer.php"); ?>