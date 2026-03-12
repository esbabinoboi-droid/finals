<?php
include 'conn.php';
session_start();

$getusers = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
</head>
<body>

<h1>Manage Users</h1>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Password</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($getusers)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['password']; ?></td>
<td><?php echo $row['phone_number']; ?></td>

<td>
<a href="update_profile.php?id=<?php echo $row['id']; ?>">Update</a> |
<a href="delete_user.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>



</tr>

<?php
}
?>

</table>
<a href="dashboard.php">← Back to Dashboard</a>
</body>
</html>