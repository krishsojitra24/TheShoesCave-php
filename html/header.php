<?php 
session_start();  
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
        <div class="navbar">
            <div class="red">
                <span>Get Flat 5% Off On  Orders Above 200$ Use Code : FLATT5</span>
            </div>
            <div class="white">
                <div class="home1 mitem">
                    <i class="fa-solid fa-house" style="color: #ff0000;"></i>
                    <a href="home.php">Home</a>
                </div>
                <div class="cart mitem">
                    <i class="fa-solid fa-cart-shopping w1" style="color: #ff0000;"></i>
                    <a href="myOrder.php">My Order</a>
                </div>
                <div class="wis mitem">
                    <i class="fa-regular fa-heart" style="color: #ff0000;"></i>
                    <a href="product.php">Product</a>
                </div>
                <div class="aboutus mitem">
                    <i class="fa-solid fa-user-group" style="color: #ff0000;"></i>
                    <a href="about.php">About Us</a>
                </div>
                
                <?php  
                if(isset($_SESSION['lgnmsg']) && $_SESSION['lgnmsg'] ==='lgn_complete')
                { ?>
                        <button class="btnnav mitem">
                         <a href="logout.php">Logout</a>
                        </button>

                <?php } else { ?>
                        <button class="btnnav mitem">
                        <a href="login.php">Log in</a>
                        </button>
                <?php } ?>
            </div>
            <div class="logo">
                <div class="e1"></div>
                <div class="e2"></div>
            </div>
        </div>  
</body>
</html> 