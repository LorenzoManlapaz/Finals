<?php
include 'config.php';

if(isset($_POST['submit'])){

    $name = $_POST['client_name'];
    $age = $_POST['age'];
    $trainer = $_POST['trainer_id'];

    $sql = $conn->prepare(
    "INSERT INTO clients
    (client_name, age, trainer_id)
    VALUES (?,?,?)"
    );

    $sql->execute([$name,$age,$trainer]);

    $username="admin";

    $log=$conn->prepare(
    "INSERT INTO activity_logs
    (username,action)
    VALUES(?,?)"
    );

    $log->execute([
    $username,
    "Added client ".$name
    ]);

    echo "Client added!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Client</title>
</head>
<body>

<h2>Add Client</h2>

<form method="POST">

<label>Client Name:</label>
<input type="text" name="client_name"><br><br>

<label>Age:</label>
<input type="number" name="age"><br><br>

<label>Trainer ID:</label>
<input type="number" name="trainer_id"><br><br>

<input type="submit" name="submit" value="Save">

</form>

</body>
</html>