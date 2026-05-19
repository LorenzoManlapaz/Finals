<?php
include 'config.php';

if(isset($_POST['submit'])){

$id=$_POST['trainer_id'];
$name=$_POST['trainer_name'];

$sql=$conn->prepare(
"UPDATE trainers
SET trainer_name=?
WHERE trainer_id=?"
);

$sql->execute([$name,$id]);

$username="admin";

$log=$conn->prepare(
"INSERT INTO activity_logs
(username,action)
VALUES(?,?)"
);

$log->execute([
$username,
"Updated trainer ".$name
]);

echo "Trainer Updated!";
}
?>

<form method="POST">

Trainer ID:
<input type="number"
name="trainer_id"><br><br>

New Trainer Name:
<input type="text"
name="trainer_name"><br><br>

<input type="submit"
name="submit"
value="Update">

</form>