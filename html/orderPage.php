<?php
session_start();
include 'connection.php';

// Check if product ID exists in URL
if (isset($_GET['p_id'])) 
{
  
    $p = $_GET['p_id'];

    $sql = "SELECT * FROM product WHERE product_id = '$p'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) 
    {
        $product = mysqli_fetch_assoc($result);
    } 
    else 
    {
        echo "<h2 style='text-align:center; color:red;'>Product not found!</h2>";
        exit;
    }
} 
else 
{
    echo "<h2 style='text-align:center; color:red;'>No product ID provided!</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['product_name']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .product {
            width: 500px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.2);
        }
        .product img {
            width: 250px;
            height: auto;
            margin-top: 10px;
            margin-bottom: 5px;
        }
        .product h2 {
            margin: 10px 0;
            color: #333;
        }
        .product p {
            color: #555;
        }
        .product h3 {
            margin: 15px 0;
            color: green;
        }
        button {
            padding: 10px 20px;
            background: red;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: darkred;
        }
    </style>
</head>
<body>
    <div class="product">
        <h2><?php echo $product['product_name']; ?></h2>
        <img src="<?php echo $product['product_img']; ?>" alt="<?php echo $product['product_name']; ?>">
        <p><?php echo $product['product_description']; ?></p>
        <h3>₹<?php echo $product['product_price']; ?></h3>

        <!-- Buy button -->
        <form action="orderDetails.php" method="get">
            <input type="hidden" name="p_nm" value="<?php echo $product['product_name']; ?>">
            <input type="hidden" name="p_price" value="<?php echo $product['product_price']; ?>">
            <button type="submit">Buy Now</button>
        </form>
    </div>
</body>
</html>
