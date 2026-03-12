<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>

    <h1>REGISTRATION FORM</h1>

    <form action="process.php" method="POST">
        <label >Name:</label><br>
        <input type="text" name="name" placeholder="Name" required><br><br>

        <label >Email:</label><br>
        <input type="email" name="email" placeholder="Email" required><br><br>

        <label >Password:</label><br>
        <input type="password" name="password" placeholder="Password" required><br><br>

        <label >Phone Number:</label><br>
        <input type="text" name="phone_number" placeholder="Phone Number" required><br><br>

        <input type="submit" name="reg" value="Register">
    </form>

    
    <p><a href="index.php">Click here to login!</a></p>
</body>
</html>