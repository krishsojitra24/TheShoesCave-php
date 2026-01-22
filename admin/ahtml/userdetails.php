<?php
    include 'connection.php';

    session_start();
     if(!isset($_SESSION['lgn']))
    {
        header("Location:alogin.php");
        exit();
    }
  
    $s = "select * from user";
    $es = mysqli_query($con,$s);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=.0">
    <title>Document</title>
    <link rel="stylesheet" href="../acss/astyle.css">
</head>
<body>
    <div class="container">
        <div class="anav">
        <img src="../ph/ChatGPT Image Jun 3, 2025, 11_34_24 AM.png" alt="">
        </div>
    </div>
    <table class=viewusertable>
        <thead>
            <tr>
                <th>User Id</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = mysqli_fetch_assoc($es))
            { ?>
            <tr>
                <td><?= $r['id']; ?></td><br>
                <td><?= $r['name']; ?></td>
                <td><?= $r['username']; ?></td>
                <td><?= $r['email']; ?></td>
                <td><?= $r['password']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>