<?php

include("db.php");

$email = $_POST['email'];

$sql = "INSERT INTO emails(email)
VALUES('$email')";

mysqli_query($conn, $sql);

header("location:index.php");

?>