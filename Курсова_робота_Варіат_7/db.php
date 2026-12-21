<?php
// Запуск сесії та параметри підключення до бази даних
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "garden_center";
// Встановлення з'єднання з СУБД MySQL та перевірка помилок
$db = mysqli_connect($servername, $username, $password, $database);
if (!$db) {
    die("Помилка підключення до БД: " . mysqli_connect_error());
}
// Встановлення кодування UTF-8 для підтримки кирилиці
mysqli_set_charset($db, "utf8mb4");
?>