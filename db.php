<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "spam_mail";

$conn = mysqli_connect($host, $user, $pass, $db);

mysqli_set_charset($conn, "utf8");

if(!$conn){
    die("資料庫連線失敗");
}

?>