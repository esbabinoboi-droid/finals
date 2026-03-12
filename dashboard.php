<?php
    include 'conn.php';
    session_start();

    $e=$_SESSION['email'];

    $getname=mysqli_query($conn,"SELECT * FROM users WHERE email='$e'");
    while($row=mysqli_fetch_object($getname)){

        $name=$row ->name;
    }

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?></title>
</head>
<body>
    <a href="dashboard.php">Dashboard</a>
    <a href=" ">New sale</a>
    <a href="products.php ">Product & stock</a>
    <a href=" ">Sales History</a>
    <a href="    ">Expenses</a>
    <a href="update_profile.php">Profile</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="index.php"> LOGOUT </a>

</body>
</html>