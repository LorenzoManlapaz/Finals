<?php
include 'config.php';

$sql = $conn->query(

"SELECT clients.client_name,
trainers.trainer_name

FROM clients

JOIN trainers

ON clients.trainer_id =
trainers.trainer_id"

);

while($row = $sql->fetch()){

echo $row['client_name']
." - ".
$row['trainer_name'];

echo "<br>";

}
?>