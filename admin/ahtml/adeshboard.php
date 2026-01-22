<?php

session_start();
 if(!isset($_SESSION['lgn']))
    {
        header("Location:alogin.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../acss/astyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="anav">
        <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
        </div>
    </div>
    <div class="alldetails">
        <div class="adddesh">
            <i class="fa-solid fa-plus" style="color: #ff0000;"></i>
            <a href="addproduct.php">
                Add Product
            </a>
        </div>
        <div class="adddesh">
            <i class="fa-brands fa-product-hunt" style="color: #ff0000;"></i>
            <!-- <i class="fa-solid fa-eye" style="color: #ff0000;"></i> -->
            <a href="viewproduct.php">
                View Product
            </a>
        </div>
        <div class="adddesh">
            <i class="fa-solid fa-truck" style="color: #ff0000;"></i>
            <a href="vieworder.php">
                View Order Deatails
            </a>
        </div>
        <div class="adddesh">
            <i class="fa-regular fa-circle-user" style="color: #ff0000;"></i>
            <a href="userdetails.php">
                user deatils
            </a>
        </div>
    </div>
</body>
</html>