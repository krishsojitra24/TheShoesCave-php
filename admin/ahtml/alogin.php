<?php
    include 'connection.php';
    session_start();

// check login validation
if(isset($_POST['login']))
{
    if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $name = $_POST['aname'];
        $password = $_POST['apassword'];

        $ls = "select * from admin where name = '$name' AND password = '$password'";
        $els = mysqli_query($con,$ls);
        
        if(mysqli_num_rows(($els)) > 0)
        {
            $_SESSION['lgnmsg'] = 'lgn_complete';
            $_SESSION['lgn'] = $name;
            header("Location:alogin.php");
            exit();
        }
        else
        {
            $_SESSION['lgnerrmsg'] = 'lgn_error';
            header("Location:alogin.php");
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
    <link rel="stylesheet" href="../acss/alogin.css">
    <title>Document</title>
</head>
<body>
     <?php 
        //alert validation message
        if (isset($_SESSION['lgnmsg']) AND $_SESSION['lgnmsg'] == 'lgn_complete')
        {
            echo "<script>alert('Login Successful. Welcome back!');
            window.location.href = 'adeshboard.php';
            </script>";
            unset($_SESSION['lgnmsg']);
        }

        elseif (isset($_SESSION['lgnerrmsg']) AND $_SESSION['lgnerrmsg'] == 'lgn_error') 
        {
            echo "<script>alert('Login Error')</script>";                                                                   
            unset($_SESSION['lgnerrmsg']);
        }
?>
    <div class="logincontainer">
            <div class="loginbox">
                <div class="loginimg">
                <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
                </div>
                <form id="login" class="loginform" action="alogin.php" method="POST">
                    <input type="text" name="aname" class="loginput" placeholder="Admin Name" required>
                    <input type="text" name="apassword" class="loginput" placeholder="Enter Password" required>
                    <button type="submit" name="login" class="logsubmit">Log In</button>
                </form>
            </div>  
    </div>
</body>
</html>