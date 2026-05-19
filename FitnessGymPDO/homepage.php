<?php
session_start();

echo "Welcome "
.$_SESSION['username'];

echo "<br><br>";

echo "<a href='add_trainer.php'>
Add Trainer</a>";

echo "<br>";

echo "<a href='add_client.php'>
Add Client</a>";

echo "<br>";

echo "<a href='search.php'>
Search</a>";

echo "<br>";

echo "<a href='activity_logs.php'>
Activity Logs</a>";
?>