<?php
include 'config.php';

if(isset($_POST['submit'])){

$username=$_POST['username'];
$password=$_POST['password'];

$sql=$conn->prepare(
"INSERT INTO users
(username,password)
VALUES(?,?)"
);

$sql->execute([
$username,
$password
]);

echo "Registration Successful!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">

Username:
<input type="text"
name="username"><br><br>

Password:
<input type="password"
name="password"><br><br>

<input type="submit"
name="submit"
value="Register">

</form>

</body>
</html>