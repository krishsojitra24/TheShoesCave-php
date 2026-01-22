<?php
session_start();

include "connection.php";

if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}
if(isset($_POST['porder']))
{
    $user_id = $_SESSION['user_id'];
    $p_nm = $_GET['p_nm'];
    $p_price = $_GET['p_price'];
    $contact = $_POST['ocontact'];
    $address = $_POST['oaddress'];
    $city = $_POST['ocity'];

    $i = "insert into p_order(user_id,product_nm,price,contact_no,address,city) values('$user_id','$p_nm','$p_price','$contact','$address','$city')";
    $ei = mysqli_query($con,$i);

    if($ei)
    {
        echo "<script>alert('Order placed successfully!');
            window.location.href = 'home.php';
            </script>";
    }
    else
    {
        echo "<script>alert('Failed to place order. Please try again.');
            window.location.href = 'home.php';
            </script>";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style1.css">
</head>
<body>
    
    <div class="ordercontainer">
            <div class="orderbox">
                <div class="orderimg">
                <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
                </div>
                <form id="order" class="orderform" action="" method="POST">
                    <input type="text" name="oname" class="orderinput" placeholder="Full Name" required>
                    <input type="text" name="ocontact" class="orderinput" placeholder="Contact Number" required>
                    <input type="text" name="oaddress" class="orderinput" placeholder="Address" required>
                    <input type="text" name="ocity" class="orderinput" placeholder="City" required>
                    <button type="submit" name="porder" class="placeorder">Place Order</button>
                </form>
            </div>  
    </div>

</body>
</html>