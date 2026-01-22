<?php
    include "connection.php";

    session_start();
     if(!isset($_SESSION['lgn']))
    {
        header("Location:alogin.php");
        exit();
    }
    $s = "select * from product";
    $es = mysqli_query($con,$s);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../acss/astyle.css">
</head>
<body>
    <div class="container">
        <div class="anav">
        <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
        </div>
    </div>
    <table class=viewtable>
        <thead>
            <tr>
                <th>Product Id</th>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>Product Description</th>
                <th>Product Price</th>
            </tr>
        </thead>
        <tbody>
             <?php while($r = mysqli_fetch_assoc($es))
            { ?>
            <tr>
                <?php
                echo "<td>".$r['product_id']."</td><br>";
                echo "<td><img src='".$r['product_img']."' width='150' height='150'> </td><br>";
                echo "<td>".$r['product_name']."</td><br>";
                echo "<td>".$r['product_description']."</td><br>";
                echo "<td>".$r['product_price']."</td><br>";
                ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>