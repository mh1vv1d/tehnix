<?php
$host = 'localhost';
$user = 'root';
$password = ''; 
$db = 'tehnix';

$mysqli = new mysqli($host, $user, $password, $db);
if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>