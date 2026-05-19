<?php
include 'config.php';

if(isset($_POST['submit'])){

$id=$_POST['trainer_id'];

$sql=$conn->prepare(
"DELETE FROM trainers
WHERE trainer_id=?"
);

$sql->execute([$id]);

$username="admin";

$log=$conn->prepare(
"INSERT INTO activity_logs
(username,action)
VALUES(?,?)"
);

$log->execute([
$username,
"Deleted trainer ID ".$id
]);

echo "Trainer Deleted!";
}
?>

<form method="POST">

Trainer ID:
<input type="number"
name="trainer_id">

<input type="submit"
name="submit"
value="Delete">

</form>