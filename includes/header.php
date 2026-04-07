<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include("includes/functions.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Furniture House</title>

    <!-- CSS -->
    <link rel="stylesheet" href="/furniture-store/assets/css/style.css">
    

    <!-- Font Awesome (icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<!-- HEADER START -->
<header class="header">

    <div class="logo">
        <h2>🪑 FurnitureHouse</h2>
    </div>

    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="category.php">Shop</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="icons">
        <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>

        <?php if(isset($_SESSION['user'])) { ?>
            <a href="profile.php"><i class="fas fa-user"></i></a>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php } ?>
    </div>

</header>
<!-- HEADER END -->