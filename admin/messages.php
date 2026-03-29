<?php
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// DELETE MESSAGE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM messages WHERE id=$id");
    header("Location: messages.php");
    exit();
}

// FETCH MESSAGES
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>

<link rel="stylesheet" href="../assets/css/style.css">

<h2 style="text-align:center;"><b> Customer Messages</b></h2>

<div style="max-width:900px; margin:auto;">

<?php while($row = $result->fetch_assoc()): ?>

    <div class="card" style="margin-bottom:15px;">
        <p><strong>Name:</strong> <?php echo $row['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
        <p><strong>Message:</strong> <?php echo $row['message']; ?></p>
        <p><strong>Date:</strong> <?php echo $row['created_at']; ?></p>

        <a href="?delete=<?php echo $row['id']; ?>" 
           onclick="return confirm('Delete this message?');"
           style="color:red;">
           🗑 Delete
        </a>
        <a href="reply.php?id=<?php echo $row['id']; ?>" 
   style="color:blue; margin-left:10px;">
   ✉ Reply
</a>
    </div>

<?php endwhile; ?>

</div>

<?php include("../includes/footer.php"); ?>