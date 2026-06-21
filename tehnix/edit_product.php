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
if (!isset($_GET['id']))
    die("Товар не выбран");
$id = (int) $_GET['id'];
$result = $mysqli->query("SELECT * FROM products WHERE id=$id");
if ($result->num_rows === 0)
    die("Товар не найден");
$product = $result->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $mysqli->real_escape_string($_POST['title']);
    $price = (int) $_POST['price'];
    $category = $mysqli->real_escape_string($_POST['category']);
    $image = $mysqli->real_escape_string($_POST['image']);
    $mysqli->query("UPDATE products SET title='$title', price=$price, category='$category', image='$image' WHERE id=$id");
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
    <title>Редактирование товара</title>
    <link rel="stylesheet" href="css/edit_product.css">
</head>
<body>
    <h1>Редактирование товара: <?= htmlspecialchars($product['title']) ?></h1>

    <form method="post">
        <label>Название</label>
        <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>" required>

        <label>Цена (₽)</label>
        <input type="number" name="price" value="<?= $product['price'] ?>" required>

        <label>Категория</label>
        <select class="ca" name="category" required>
            <?php foreach ($categories as $key => $name): ?>
                <option value="<?= $key ?>" <?= $product['category'] === $key ? 'selected' : '' ?>><?= $name ?></option>
            <?php endforeach; ?>
        </select>

        <label>Ссылка на изображение</label>
        <input type="text" name="image" value="<?= htmlspecialchars($product['image']) ?>" required>

        <button type="submit">Сохранить изменения</button>
    </form>

    <a href="catalog.php">← Вернуться в каталог</a>
</body>

</html>