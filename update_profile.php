<?php
    include 'conn.php';
    session_start();

    $e=$_SESSION['email'];

    $getname=mysqli_query($conn,"SELECT * FROM users WHERE email='$e'");
    while($row=mysqli_fetch_object($getname)){
        
        $id=$row ->id;
        $name=$row ->name;
        $email=$row ->email;
        $password=$row ->password;
        $phone_number=$row ->phone_number;
    }

    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name;?></title>
</head>
<body>
    <a href="dashboard.php">Dashboard</a>
    <a href=" ">New sale</a>
    <a href=" ">Product & stock</a>
    <a href=" ">Sales History</a>
    <a href="    ">Expenses</a>
    <a href="update_profile.php">Profile</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="index.php"> LOGOUT </a>


    <center>
        <h1>UPDATE PROFILE</h1>

        <form action="process.php?id=<?php echo $id; ?>" method="POST">

            <label>Name</label><br>
            <input type="text" name="up_name" value="<?php echo $name;?>" required></p>

            <label>Email</label><br>
            <input type="email" name="up_email" value="<?php echo $email;?>" required></p>

            <label>Password</label><br>
            <input type="password" name="up_password" value="<?php echo $password;?>" required></p>

            <label>Phone Number</label><br>
            <input type="text" name="up_phone_number" value="<?php echo $phone_number;?>" required></p>

            <input type="submit" value="Update" name="Update_account">

            





        </form>

    </center>

</body>

</html>