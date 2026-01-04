<?php
$host = 'localhost';
$user = 'root';
$password = 'root';

$connection = mysqli_connect($host, $user, $password);
if (!$connection) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

$dbname = 'test_db';
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (mysqli_query($connection, $sql)) {
    echo "База данных '$dbname' успешно создана или уже существует.<br>";
} else {
    die("Ошибка создания базы: " . mysqli_error($connection));
}

mysqli_select_db($connection, $dbname);

//Создаем таблицу test_Only
$sql = "
CREATE TABLE IF NOT EXISTS test_Only (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if (mysqli_query($connection, $sql)) {
    echo "Таблица 'test_Only' успешно создана или уже существует.<br>";
} else {
    die("Ошибка создания таблицы: " . mysqli_error($connection));
}

mysqli_close($connection);
?>
