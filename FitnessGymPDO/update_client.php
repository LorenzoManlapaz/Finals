<?php
include 'config.php';

if(isset($_POST['submit'])){

    $id = $_POST['client_id'];
    $name = $_POST['client_name'];

    $sql = $conn->prepare(
    "UPDATE clients
    SET client_name=?
    WHERE client_id=?"
    );

    $sql->execute([$name,$id]);

    echo "Record Updated!";
    $username="admin";

    $log=$conn->prepare(
    "INSERT INTO activity_logs
    (username,action)
    VALUES(?,?)"
    );

    $log->execute([
    $username,
    "Updated client ".$name
    ]);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Client</title>
</head>
<body>

<h2>Update Client</h2>

<form method="POST">

Client ID:
<input type="number"
name="client_id"><br><br>

New Client Name:
<input type="text"
name="client_name"><br><br>

<input type="submit"
name="submit"
value="Update">

</form>

</body>
</html>