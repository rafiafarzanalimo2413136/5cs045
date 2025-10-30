<?php
// db.sample.php - DO NOT put real credentials here when pushing to Git
$mysqli = new mysqli("localhost", "2413136", "REPLACE_WITH_PASSWORD", "db2413136");
if ($mysqli->connect_errno) {
    echo "Connection failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
    exit();
}
?>
