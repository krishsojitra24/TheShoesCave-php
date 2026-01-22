<?php
session_start();

include"connection.php";

 if(!isset($_SESSION['lgn']))
    {
        header("Location:alogin.php");
        exit();
    }

    $s = "select user_id,product_nm,contact_no,address,city from p_order";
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
    <table class=viewordertable>
        <thead>
            <tr>
                <th>User Id</th>
                <th>Product Name</th>
                <th>Mobile Number</th>
                <th>Address</th>
                <th>City</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if(mysqli_num_rows($es) > 0)
                {
                    while($r = mysqli_fetch_assoc($es))
                    {
                        echo '
                        <center>
                        <tr>
                            <td>'.$r['user_id'].'</td>
                            <td>'.$r['product_nm'].'</td>
                            <td>'.$r['contact_no'].'</td>
                            <td>'.$r['address'].'</td>
                            <td>'.$r['city'].'</td>
                        </tr>
                        </center>';
                    }
                }
                else
                {
                    echo "<h2 style='text-align:center; color:red;'>No orders found!</h2>";
                }
            ?>


        </tbody>
    </table>
</body>
</html>