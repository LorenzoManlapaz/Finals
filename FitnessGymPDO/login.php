<?php
session_start();

include 'config.php';

if(isset($_POST['submit'])){

$username=$_POST['username'];
$password=$_POST['password'];

$sql=$conn->prepare(
"SELECT *
FROM users
WHERE username=?
AND password=?"
);

$sql->execute([
$username,
$password
]);

$user=$sql->fetch();

if($user){

$_SESSION['username']=$username;

header(
"Location:homepage.php"
);

}else{

echo "Invalid Login";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>User Login</h2>

<form method="POST">

Username:
<input type="text"
name="username"><br><br>

Password:
<input type="password"
name="password"><br><br>

<input type="submit"
name="submit"
value="Login">

</form>

</body>
</html>