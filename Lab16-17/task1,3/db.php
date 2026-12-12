<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "garden_center";
$db = mysqli_connect($servername, $username, $password, $database);
if (!$db) {
    die("Помилка підключення до БД: " . mysqli_connect_error());
}
mysqli_set_charset($db, "utf8mb4");
?>