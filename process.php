<?php
    include 'conn.php';
    session_start();

    //registration code
    if(isset($_POST['reg'])){
        
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $phone_number = $_POST['phone_number'];

        $insert=mysqli_query($conn,"INSERT INTO  users  VALUES('0','$name','$email','$password','$phone_number')");

    if($insert== true){
        ?>
            <script>
                alert("Login successful");
                window.location.href="index.php";
            </script>
            <?php
    }else{
        ?>
            <script>
                alert("Login successful");
                window.location.href="reg.php";
            </script>
            <?php
        }
    } //closing of registration if statement


    //login code
    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        $select=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");
        $num=mysqli_num_rows($select);

        if($num >=1){
            $_SESSION['email']=$email;
            ?>
            <script>
                alert("Login successful");
                window.location.href="dashboard.php";
            </script>
            <?php
            echo "Login successful";

    }else{
        ?>
            <script>
                alert("Login failed");
                window.location.href="index.php";
            </script>
            <?php
        echo "Login failed";
        }
    } //closing of login if statement


    //update users/account
    if(isset($_POST['Update_account'])){

        $id=$_GET['id'];

        $name = $_POST['up_name'];
        $email = $_POST['up_email'];
        $password = $_POST['up_password'];
        $phone_number = $_POST['up_phone_number'];

        $updateaccount =mysqli_query($conn,"UPDATE users SET name='$name', email='$email', password='$password', phone_number='$phone_number' WHERE id='$id'");


        if($updateaccount==true){
            ?>
            <script>
                alert("Profile updated successfully");
                window.location.href="dashboard.php";
            </script>
            <?php

        }else{
            ?>
            <script>
                alert("Profile update failed");
                window.location.href="update_profile.php";
            </script>
            <?php
        }
    }
?>