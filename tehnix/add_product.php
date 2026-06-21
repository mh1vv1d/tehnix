<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Доступ запрещен");
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "tehnix";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $mysqli->real_escape_string($_POST['title']);
    $price = (int) $_POST['price'];
    $category = $mysqli->real_escape_string($_POST['category']);
    $image = $mysqli->real_escape_string($_POST['image']);
    $mysqli->query("INSERT INTO products (title, price, category, image) VALUES ('$title', $price, '$category', '$image')");
    header("Location: catalog.php");
    exit;
}

$categories = [
    "fridge" => "Холодильники",
    "speaker" => "Колонки",
    "coffee" => "Кофеварки",
    "laptop" => "Ноутбуки",
    "vacuum" => "Пылесосы",
    "washer" => "Стиральные машины",
    "tv" => "Телевизоры",
    "phone" => "Телефоны"
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление нового товара</title>
    <link rel="stylesheet" href="css/add_product.css">
</head>
<body>
    <h1>Добавление нового товара</h1>
    <form method="post">
        <label>Название</label>
        <input type="text" name="title" required>
        <label>Цена (₽)</label>
        <input type="number" name="price" required>

        <label>Категория</label>
        <select class="ca" name="category" required>
            <?php foreach ($categories as $key => $name): ?>
                <option value="<?= $key ?>"><?= $name ?></option>
            <?php endforeach; ?>
        </select>
        <label>Ссылка на изображение</label>
        <input type="text" name="image" required>
        <button type="submit">Добавить товар</button>
    </form>
    <a href="catalog.php">← Вернуться в каталог</a>
</body>

</html>