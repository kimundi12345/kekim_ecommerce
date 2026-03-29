<?php include("../config/db.php"); ?>
<!-- BACK BUTTON -->
<div style="margin-bottom:15px; width:90%; margin:auto;">
    <button onclick="goBack()" style="
        padding:8px 12px;
        background:#6c757d;
        color:white;
        border:none;
        border-radius:5px;
        cursor:pointer;
    ">
        ⬅ Back
    </button>
</div>

<script>
function goBack() {
    window.history.back();
}
</script>
<link rel="stylesheet" href="../assets/css/style.css">

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="text" name="shop_name" placeholder="Shop Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="phone" placeholder="Phone" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <!-- Hidden coordinates (auto-filled by geolocation) -->
    <input type="hidden" name="latitude">
    <input type="hidden" name="longitude">

    <button type="submit" name="register">Register</button>
</form>

<script>
navigator.geolocation.getCurrentPosition(position => {
    document.querySelector('[name="latitude"]').value = position.coords.latitude;
    document.querySelector('[name="longitude"]').value = position.coords.longitude;
});
</script>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $shop = $_POST['shop_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    $sql = "INSERT INTO vendors (name, shop_name, email, phone, password, latitude, longitude)
            VALUES ('$name','$shop','$email','$phone','$pass','$lat','$lng')";

    if ($conn->query($sql)) {
        echo "Registration successful! Redirecting to login...";
        header("refresh:2;url=/kekim_ecommerce/admin/dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<?php
include("../includes/footer.php");
?>
