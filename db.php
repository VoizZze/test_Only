<?php
$host = 'localhost';
$user = 'root';
$password = 'root';
$dbname = 'test_db';

$connection = mysqli_connect($host, $user, $password, $dbname);
if (!$connection) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

session_start();
?>
