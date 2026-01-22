<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style1.css">
</head>
</html>

<?php
session_start();
include"connection.php";
include "header.php";
?>

<div class="product-container">
<?php

    if (!isset($_SESSION['user_id'])) 
    {
        header("Location: login.php");
        exit();
    }


    $user_id = $_SESSION['user_id'];

   $s = "
    SELECT p_order.order_id, p_order.product_nm, p_order.price, product.product_img
    ,product.product_description
    FROM p_order
    JOIN product ON p_order.product_nm = product.product_name
    WHERE p_order.user_id = '$user_id'";

    $es = mysqli_query($con,$s);

    if(mysqli_num_rows($es) > 0)
    {
         while($r = mysqli_fetch_assoc($es))
            {
            echo '
            <div class="product-1" style="border:none;">
                <div class="top">
                    <img src="'.$r['product_img'].'" alt="" style="width:240px;height:320px">
                </div>
                <div class="btn" style="position: relative">
                    <div class="btn-text">
                        <h4 style="font-family: sans-serif;color: #484848;display:flex;justify-content: start;padding:2px;">'.$r['product_nm'].'</h4>
                        <hr>
                        <h4 style="font-family: sans-serif;color: #484848;display:flex;justify-content: start;padding:2px;font-weight:40">'.$r['product_description'].'</h4>
                    </div>
                    <h4 style="font-family: sans-serif;color: #484848;display:flex;justify-content: start;padding:2px;font-weight:40">'.$r['price'].'</h4>
                </div>
                </div>';
            }
    }
    else
    {
        echo '<div class="no-order-container">
      <div class="no-order">
        <i>🛒</i>
        <h2>No Orders Found</h2>
        <p>You haven’t ordered anything yet.</p>
        <a href="product.php" class="shop-btn">Shop Now</a>
      </div>
    </div>';
    }


?>
</div>

<?php
include "footer.php";
?>