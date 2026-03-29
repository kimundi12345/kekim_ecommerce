<?php include("includes/header.php"); ?>
<?php


if(isset($_SESSION['success'])){
    echo "<p style='color:green; text-align:center;'>".$_SESSION['success']."</p>";
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])){
    echo "<p style='color:red; text-align:center;'>".$_SESSION['error']."</p>";
    unset($_SESSION['error']);
}
?>

<link rel="stylesheet" href="assets/css/style.css">

<div style="max-width:600px; margin:auto; padding:20px;">

    <h2 style="text-align:center;">📞 Contact Us</h2>

    <form method="POST" action="contact_submit.php" style="display:flex; flex-direction:column; gap:15px;">

        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>

        <button type="submit" class="btn">Send Message</button>

    </form>

    <div style="margin-top:30px;">
        <h3> Contact Information</h3>
        <p><strong>Email:</strong> jkimundi2001@gmail.com</p>
        <p><strong>Phone:</strong> +254740226915</p>
        <p><strong>Location:</strong> Nairobi, Kenya</p>
    </div>

</div>

<?php include("includes/footer.php"); ?>