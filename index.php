<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="reg_login.css">
    <link href="favicon.ico" rel="icon" type="image/x-icon">
    <title>Login page</title>
</head>
<body>
<div class="container">
    <div class="forms-box Login">
        
        <h2>Login</h2>
        <form action="process.php" method="POST"></form>

        <div class="input-box">
            <label >Username:</label><br>
            <input type="text" name="Username" placeholder="Enter username" required>
            <i class='bx bxs-user'></i>
        </div>
        <div class="input-box">
            <label >Password:</label><br>
            <input type="password" name="password" placeholder="Enter password" required>
            <i class='bx bxs-lock-alt'></i>
        </div>
        <div class="input-box">
            <input type="submit" name="login" value="Login">
        </div>
        <div class="register-link">
            <p>Don't have an account? <a href="reg.php">Register</a></p>
        </div>
    </form>

    <p><a href="reg.php">Click here to register!</a></p>
</body>
</html>