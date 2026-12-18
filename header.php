<?php
include 'includes/connect.php';
include 'includes/functions.php';
define('RECAPTCHA_SECRET_KEY', '6Lf3XXMsAAAAABCHIn4CUMzk_OfoaHQdaMrR3kbH');
session_start();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArigoHub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="assets/css/style1.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<style>
    a{
        text-decoration: none;
        color: grey;
    }
</style>
<body>
    
    <nav class="navbar navbar-expand-lg fixed-top px-4" style="background: black; padding: 20px 5px;">
        <div class="container">
            <a class="navbar-brand" href="/">
                <a href="/" class="logo">ArigoHub</a>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="color: white; background: grey;">
                <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                            <?php
                            $cat_query = "SELECT * FROM categories WHERE parent_id IS NULL";
                            $cat_result = mysqli_query($conn, $cat_query);
                            while($cat = mysqli_fetch_assoc($cat_result)) {
                                echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                                ?><li><a class="dropdown-item" href="products?category=<?php echo $cat['id'] ?>" ><?php echo $cat['name'] ?></a></li><?php
                            }
                            ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products">Shop</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])){ ?>
                    <li class="nav-item">
                        <a class="nav-link" href="users/dashboard">Dashboard</a>
                    </li>
                    <?php }else{ ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login">Login</a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>