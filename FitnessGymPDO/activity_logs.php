<?php
include 'config.php';

$sql=$conn->query(
"SELECT *
FROM activity_logs
ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Activity Logs</title>
</head>
<body>

<h2>Activity Logs</h2>

<?php

while($row=$sql->fetch()){

echo $row['username'];

echo " | ";

echo $row['action'];

echo " | ";

echo $row['created_at'];

echo "<br><br>";

}

?>

</body>
</html>