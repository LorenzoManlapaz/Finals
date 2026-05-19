<?php
include 'config.php';

$sql = $conn->query(
"SELECT * FROM trainers"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>View Trainers</title>
</head>
<body>

<h2>Trainer List</h2>

<?php

while($row=$sql->fetch()){

echo "ID: "
.$row['trainer_id'];

echo " | Name: "
.$row['trainer_name'];

echo " | Specialization: "
.$row['specialization'];

echo "<br><br>";

}

?>

</body>
</html>