<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'foodmarket_db';

$connect = mysqli_connect($host, $user, $password, $database);

if (!$connect) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

mysqli_set_charset($connect, 'utf8mb4');

define('SITE_PATH', '/FoodDelivery/');
?>