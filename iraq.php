<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "university";

$connect = mysqli_connect($host, $user, $password, $database);

if (!$connect) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");

?>