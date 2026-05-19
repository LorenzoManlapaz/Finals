<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Records</title>
</head>
<body>

<h2>Search Clients or Trainers</h2>

<form method="POST">

<input type="text"
name="keyword"
placeholder="Search here">

<input type="submit"
name="search"
value="Search">

</form>

<?php

if(isset($_POST['search'])){

$keyword=$_POST['keyword'];

$sql=$conn->prepare(
"SELECT clients.client_name,
trainers.trainer_name

FROM clients

JOIN trainers

ON clients.trainer_id=
trainers.trainer_id

WHERE client_name LIKE ?
OR trainer_name LIKE ?"
);

$sql->execute([
"%$keyword%",
"%$keyword%"
]);

while($row=$sql->fetch()){

echo "<br>";

echo $row['client_name'];

echo " - ";

echo $row['trainer_name'];

}

}
?>

</body>
</html>