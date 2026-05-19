<?php
include 'config.php';

if(isset($_POST['submit'])){

    $id = $_POST['client_id'];

    $sql = $conn->prepare(
    "DELETE FROM clients
    WHERE client_id=?"
    );

    $sql->execute([$id]);

    echo "Record Deleted!";
    
    $username="admin";

    $log=$conn->prepare(
    "INSERT INTO activity_logs
    (username,action)
    VALUES(?,?)"
    );

    $log->execute([
    $username,
    "Deleted client ID ".$id
    ]);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Client</title>
</head>
<body>

<h2>Delete Client</h2>

<form method="POST">

Client ID:
<input type="number"
name="client_id"><br><br>

<input type="submit"
name="submit"
value="Delete">

</form>

</body>
</html>