<?php

    // connection
    include 'connection.php';

    // session start
    session_start();

// check Registration validation
if (isset($_POST['register'])) 
{
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $name = $_POST['name'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];
        $email = $_POST['email'];

        $rs = "select * from user where username = '$username'";
        $res = mysqli_query($con,$rs);

        $rs1 = "select * from user where email = '$email'";
        $res1 = mysqli_query($con,$rs1);

        if(mysqli_num_rows($res) > 0)
        {
            $_SESSION['msg1'] = 'username_exists';
            header("Location:login.php");
            exit();
        }

        elseif($password != $cpassword)
        {
            $_SESSION['msg2'] = 'password_notmatch';
            header("Location:login.php");
            exit();
        }

        elseif(mysqli_num_rows($res1) > 0)
        {
            $_SESSION['msg3'] = 'email_incorrect';
            header("Location:login.php");
            exit();
        }

        else
        {
            $i = "insert into user(name,username,password,email) values('$name','$username','$password','$email')";
            $ei = mysqli_query($con,$i);

            $_SESSION['msg4'] = 'register_msg';
            header("Location:login.php");
            exit();

        }
    }
}

// check login validation
if(isset($_POST['login']))
{
    if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $lgnusername = $_POST['lgnusername'];
        $lgnpassword = $_POST['lgnpassword'];

        $ls = "SELECT * FROM user WHERE username = '$lgnusername' AND password = '$lgnpassword'";
        $els = mysqli_query($con, $ls);
        
        if(mysqli_num_rows($els) > 0)
        {
            $user = mysqli_fetch_assoc($els); // <-- Fetch user row

            $_SESSION['lgnmsg'] = 'lgn_complete';

            // Store user id and name in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name']; 
            
            // Redirect to home or original page
            if(isset($_SESSION['redirect_after_login'])){
                $redirect = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirect");
            } else {
                header("Location: login.php");
            }
            exit();
        }
        else
        {
            $_SESSION['lgnerrmsg'] = 'lgn_error';
            header("Location: login.php");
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
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <?php 
        // include header
        include "header.php";

        // alert validation message
        if (isset($_SESSION['lgnmsg']) && $_SESSION['lgnmsg'] == 'lgn_complete')
        {
            echo "<script>alert('Login Successful. Welcome back!');
            window.location.href = 'home.php';
            </script>";
            
        }

        elseif (isset($_SESSION['lgnerrmsg']) && $_SESSION['lgnerrmsg'] == 'lgn_error') 
        {
            echo "<script>alert('Login Error')</script>";                                                                   
            unset($_SESSION['lgnerrmsg']);
        }

        elseif(isset($_SESSION['msg1']))
        {
            echo "<script>alert('Username already exists')</script>";
            unset($_SESSION["msg1"]);
        }

        elseif(isset($_SESSION['msg2']))
        {
            echo "<script>alert('Password does not match to Confirm Password')</script>";
            unset($_SESSION["msg2"]);
        }

        elseif(isset($_SESSION['msg3']))
        {
            echo "<script>alert('Incorrect Email Address')</script>";
            unset($_SESSION["msg3"]);
        }

        elseif(isset($_SESSION['msg4']))
        {
            echo "<script>alert('Your registration has been successfully completed')</script>";
            unset($_SESSION["msg4"]);
        }
        
    ?>


    <div class="logincontainer">
        <div class="loginbox">
            <div class="loginimg">
                <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
            </div>
            <div class="btnbox">
                <div id="logbtn">

                </div>
                <button type="button" class="logbtn1" onclick="login()">
                    Log in
                </button>
                <button type="button" class="logbtn1" onclick="register()">
                    Register
                </button>
            </div>
            <!-- login form -->
            <form id="login" class="loginform" action="" method="post">
                <input type="text" name="lgnusername" class="loginput" placeholder="Enter User Name" required>
                <input type="password" name="lgnpassword" class="loginput" placeholder="Enter Password" required>
                <br><br>
                <button type="submit" name="login" class="logsubmit">Log In</button>
            </form>
            <!-- registration form -->
            <form id="register" class="loginform" action="" method="post">
                <input type="text" name="name" class="loginput" placeholder="Enter Your Name" required>
                <input type="text" name="username" class="loginput" placeholder="Enter Your User name" required>
                <input type="password" name="password" class="loginput" placeholder="Enter Password" required>
                <input type="password" name="cpassword" class="loginput" placeholder="Enter Confirm Password" required>
                <input type="email" name="email" class="loginput" placeholder="Email ID" required>
                <br><br>
                <button type="submit" name="register" class="logsubmit">Register</button>
            </form>
        </div>

    </div>
    <?php include "footer.php"; ?>

    
    <script>

        var x = document.getElementById("login");
        var y = document.getElementById("register");
        var z = document.getElementById("logbtn");

        function register(){
            x.style.left = "-400px"
            y.style.left = "50px"
            z.style.left = "110px"
        }
        function login(){
            x.style.left = "50px"
            y.style.left = "450px"
            z.style.left = "0px"
        }
    </script>  
 
</body>
</html>