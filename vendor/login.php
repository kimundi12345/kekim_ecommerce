<?php
session_start();
include("../config/db.php");
?>

<h2>Vendor Login
    <link rel="stylesheet" href="../assets/css/style.css">
</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="login">Login</button>
      <!-- Add link to create account -->

<a href="/kekim_ecommerce/index.php">Home</a>
</form>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM vendors WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $vendor = $result->fetch_assoc();

        if (password_verify($password, $vendor['password'])) {
            $_SESSION['vendor_id'] = $vendor['id'];
            $_SESSION['vendor_name'] = $vendor['name'];

            header("Location: dashboard.php");
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Vendor not found!";
    }
}
?>
<?php
include("../includes/footer.php");
?>