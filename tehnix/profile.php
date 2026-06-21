<?php
session_start();
require "db.php";


$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';


if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$stmt = $mysqli->prepare("SELECT id, username, role FROM users WHERE id = ?");
if (!$stmt) {
    die("Ошибка: " . $mysqli->error);
}
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: logout.php");
    exit;
}

if ($user['role'] === 'admin') {
    header("Location: admin.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    if (!empty($new_username)) {
        $update = $mysqli->prepare("UPDATE users SET username = ? WHERE id = ?");
        $update->bind_param("si", $new_username, $_SESSION['user_id']);
        if ($update->execute()) {
            $message = "✅ Имя пользователя успешно обновлено!";
            $user['username'] = $new_username;
        } else {
            $message = "❌ Ошибка обновления.";
        }
        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — TEHNIX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body class="min-h-screen text-gray-100">

    <header class="header">
        <div class="header-left">
            <span class="store-name" onclick="window.location.href='index.php'">TEHNIX</span>
        </div>
        <nav class="header-center">
            <a href="shops.php" class="nav-link">Магазины</a>
            <a href="catalog.php" class="nav-link">Каталог</a>
            <a href="index.php#request-form" class="nav-link">Обратная связь</a>

            <?php if ($isLoggedIn): ?>
                <?php if ($userRole === 'admin'): ?>
                    <a href="admin.php" class="nav-link">Админ-панель</a>
                <?php else: ?>
                    <a href="profile.php" class="nav-link">Личный кабинет</a>
                <?php endif; ?>
                <a href="logout.php" class="nav-link">Выйти</a>
            <?php else: ?>
                <a href="auth.php" class="nav-link">Войти</a>
            <?php endif; ?>
        </nav>
        <div class="header-right">
            <span class="phone">+7 (999) 999-99-99</span>
        </div>
    </header>

    <div class="max-w-5xl mx-auto px-6 py-16">
        <h1 class="text-5xl font-bold mb-2">Личный кабинет</h1>
        <p class="text-gray-400 text-lg">Добро пожаловать, <?= htmlspecialchars($user['username']) ?>!</p>

        <?php if ($message): ?>
            <div
                class="mt-6 p-4 rounded-2xl <?= strpos($message, 'успешно') !== false ? 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400' : 'bg-red-500/10 text-red-400' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-12">

            <div class="lg:col-span-4">
                <div class="card p-10 text-center">
                    <div
                        class="w-32 h-32 mx-auto bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-3xl flex items-center justify-center text-7xl shadow-xl mb-8">

                    </div>
                    <h2 class="text-3xl font-bold"><?= htmlspecialchars($user['username']) ?></h2>
                    <p class="text-emerald-500 mt-2 font-medium">Покупатель</p>

                    <div class="mt-10 pt-8 border-t border-zinc-700 text-left space-y-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">ID аккаунта</span>
                            <span class="font-mono">#<?= $user['id'] ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-8">

                <div class="card p-10">
                    <h2 class="text-2xl font-semibold mb-8">Редактировать профиль</h2>
                    <form method="POST" class="space-y-7">
                        <div>
                            <label class="block text-gray-400 mb-2 text-sm">Имя пользователя</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>"
                                class="input-field w-full px-6 py-4 rounded-2xl text-lg focus:outline-none" required>
                        </div>
                        <button type="submit"
                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-black font-semibold py-4 rounded-2xl text-lg transition-all duration-300">
                            Сохранить изменения
                        </button>
                    </form>
                </div>

                <div class="card p-10">
                    <h2 class="text-2xl font-semibold mb-8">История заказов</h2>

                    <?php
                    $orderStmt = $mysqli->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
                    $orderStmt->bind_param("i", $_SESSION['user_id']);
                    $orderStmt->execute();
                    $ordersResult = $orderStmt->get_result();
                    ?>

                    <?php if ($ordersResult && $ordersResult->num_rows > 0): ?>
                        <div class="space-y-6">
                            <?php while ($order = $ordersResult->fetch_assoc()):
                                $products = json_decode($order['products'], true);
                                ?>
                                <div class="border border-zinc-700 hover:border-emerald-500/40 transition-all rounded-3xl p-7">
                                    <div class="flex justify-between items-center mb-5">
                                        <span class="font-mono text-xl text-emerald-400">Заказ №<?= $order['id'] ?></span>
                                        <span
                                            class="text-gray-400"><?= date('d.m.Y в H:i', strtotime($order['created_at'] ?? 'now')) ?></span>
                                    </div>
                                    <div class="space-y-4">
                                        <?php foreach ($products as $p): ?>
                                            <div class="flex justify-between items-center bg-zinc-900 rounded-2xl p-5">
                                                <span class="font-medium"><?= htmlspecialchars($p['title'] ?? 'Товар') ?></span>
                                                <span
                                                    class="text-emerald-400 font-semibold"><?= number_format($p['price'] ?? 0, 0, ',', ' ') ?>
                                                    ₽</span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-20 text-gray-400">
                            <i class="fas fa-box-open text-6xl mb-4 opacity-30"></i>
                            <p class="text-xl">У вас пока нет заказов</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

</body>

</html>