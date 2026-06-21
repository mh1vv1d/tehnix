<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: cart.php");
    exit;
}

if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit;
}

$message = "";
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user_id'];
    $products_json = json_encode($_SESSION['cart']);
    $stmt = $mysqli->prepare("INSERT INTO orders (user_id, products) VALUES (?, ?)");
    if (!$stmt) {
        die("Ошибка подготовки запроса: " . $mysqli->error);
    }
    $stmt->bind_param("is", $user_id, $products_json);
    if ($stmt->execute()) {
        $_SESSION['cart'] = [];
        $message = "Заказ успешно оформлен!";
    } else {
        $message = "Ошибка оформления заказа: " . $stmt->error;
    }
    $stmt->close();
}
$total = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина TEHNIX</title>
    <link rel="stylesheet" href="css/cart.css">
</head>
<body>
    <div class="container">
        <a href="catalog.php" class="back-btn btn">← Вернуться в каталог</a>
        <h1>Корзина</h1>
        <?php if ($message)
            echo "<div class='message'>$message</div>"; ?>

        <?php if (empty($_SESSION['cart'])): ?>
            <p>В корзине пока нет товаров.</p>
        <?php else: ?>
            <form method="POST">
                <table>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Действие</th>
                    </tr>
                    <?php foreach ($_SESSION['cart'] as $i => $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['title']) ?></td>
                            <td class="price"><?= number_format($item['price'], 0, ',', ' ') ?> ₽</td>
                            <td><a href="?remove=<?= $i ?>" class="btn">Удалить</a></td>
                        </tr>
                        <?php $total += $item['price']; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td><strong>Итого:</strong></td>
                        <td class="price"><strong><?= number_format($total, 0, ',', ' ') ?> ₽</strong></td>
                        <td></td>
                    </tr>
                </table>
                <button type="submit" name="checkout" class="btn">Оформить заказ</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>