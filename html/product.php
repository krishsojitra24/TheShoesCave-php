<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
<?php include"header.php"; ?>
       <div class="womenban"  style="width:100%;height:400px;">
            <img src="../Shoescave/wban.jpg" alt="" style="    width: 100%;height: 400px; margin-top:100px">
            <!-- <img src="../Shoescave/1752061753574.png" alt=""> -->
        </div>
<div class="product-container">
<?php
    include"connection.php";

    $s = "select * from product";
    $es = mysqli_query($con,$s);

    while($r = mysqli_fetch_assoc($es))
    {
       echo '
       <div class="product-1" style="border:none;">
        <div class="top">
            <img src="'.$r['product_img'].'" alt="" style="width:240px;height:320px" onclick="window.location.href=\'orderPage.php?p_id='.$r['product_id'].'\'">
        </div>
        <div class="btn" style="position: relative">
            <div class="btn-text">
                <h4 style="font-family: sans-serif;color: #484848;display:flex;justify-content: start;padding:2px;">'.$r['product_name'].'</h4>
                <hr>
                <h4 style="font-family: sans-serif;color: #484848;display:flex;justify-content: start;padding:2px;font-weight:40">'.$r['product_description'].'</h4>
            </div>
            <h4 style="font-family: sans-serif;color: #484848;display:flex;justify-content: start;padding:2px;font-weight:40">'.$r['product_price'].'</h4>
        </div>
        </div>';
    }
?>
</div>
<?php include"footer.php"; ?>


