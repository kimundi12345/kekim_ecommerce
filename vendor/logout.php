<?php
session_start();
session_destroy();
header("Location: /kekim_ecommerce/index.php");
?>