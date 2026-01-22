<?php
    include"connection.php";

    session_start();

    if(!isset($_SESSION['lgn']))
    {
        header("Location:alogin.php");
        exit();
    }
    
        if(isset($_POST['add']))
        {
            if($_SERVER['REQUEST_METHOD'] == "POST")
            {
                $p_img = $_POST['product_image'];
                $p_name = $_POST['product_name'];
                $p_desc = $_POST['product_description'];
                $p_price = $_POST['product_price'];

                $i = "insert into product(product_name,product_price,product_description,product_img) values('$p_name','$p_price','$p_desc','$p_img')";

                $ei = mysqli_query($con,$i);

                if(isset($ei))
                {
                 $_SESSION['msg1'] = 'product_add';
                 header("Location:addproduct.php");
                 exit();
                }
                else
                {
                 $_SESSION['msg2'] = 'error';
                 header("Location:addproduct.php");
                 exit();
                }

            }
        }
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
    <?php

        if(isset($_SESSION['msg1']) && $_SESSION['msg1'] == 'product_add')
        {
            echo "<script>alert('Product Add Successfully');
            window.location.href = 'adeshboard.php';
            </script>";
            unset($_SESSION['msg1']);
        }

        if(isset($_SESSION['msg2']) && $_SESSION['msg2'] == 'error')
        {
            echo "<script>alert('Error');
            window.location.href = 'adeshboard.php';
            </script>";
            unset($_SESSION['msg1']);
        }

    ?>
    <div class="addicontainer">
        <div class="anav">
            <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
        </div>
    <form action="" method="POST">
        <div class="alladd">
            <div class="addim addi">
                <label for="itemimg">Product Image Path :</label>
                <input type="text" name="product_image" id="itemimg" required>
            </div>
            <div class="addname addi">
                    <label for="itemname">Product Name :</label>
                    <input type="text" name="product_name" id="itemname" required>
            </div>
            <div class="adddes addi">
                    <label for="itemdes">Product Description :</label>
                    <input type="text" name="product_description" id="itemndes" required>
            </div>
            <div class="addprice addi">
                    <label for="itemprice">Product Price :</label>
                    <input type="text" name="product_price" id="itemprice" required>
            </div>
            <div class="addi" id="add">
                <!-- <button type="submit" name="add">Add</button> -->
                 <button type="submit" name="add">Add</button>
    </form>
            </div>
        </div>
    </div>
</body>
</html>