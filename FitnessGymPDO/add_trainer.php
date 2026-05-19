<?php
include 'config.php';

if(isset($_POST['submit'])){

    $name = $_POST['trainer_name'];
    $spec = $_POST['specialization'];

    $sql = $conn->prepare(
    "INSERT INTO trainers
    (trainer_name, specialization)
    VALUES (?,?)"
    );

    $sql->execute([$name,$spec]);

    $username="admin";

    $log=$conn->prepare(
    "INSERT INTO activity_logs
    (username,action)
    VALUES(?,?)"
    );

    $log->execute([
    $username,
    "Added trainer ".$name
    ]);

    echo "Trainer added!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Trainer</title>
</head>
<body>

<h2>Add Trainer</h2>

<form method="POST">

<label>Trainer Name:</label>
<input type="text" name="trainer_name"><br><br>

<label>Specialization:</label>
<input type="text" name="specialization"><br><br>

<input type="submit" name="submit" value="Save">

</form>

</body>
</html>