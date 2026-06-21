<?php
session_start();
require "db.php";

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель TEHNIX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/admin.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

        
</head>

<body class="min-h-screen text-gray-200">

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

    <div class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-4xl font-bold mb-2">Админ-панель</h1>
        <p class="text-gray-400 mb-10">Управление и аналитика магазина</p>

        <div class="flex border-b border-zinc-700 mb-8">
            <button onclick="showTab(0)" class="tab-button active px-8 py-4 text-lg" id="tab0">
                <i class="fas  mr-2"></i>Аналитика
            </button>
            <button onclick="showTab(1)" class="tab-button px-8 py-4 text-lg" id="tab1">
                <i class="fas  mr-2"></i>Заказы
            </button>
            <button onclick="showTab(2)" class="tab-button px-8 py-4 text-lg" id="tab2">
                <i class="fas  mr-2"></i>Обратная связь
            </button>
        </div>

        <div id="content-0">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <?php
                $totalOrders = $mysqli->query("SELECT COUNT(*) FROM orders")->fetch_row()[0] ?? 0;

                $revenueResult = $mysqli->query("SELECT products FROM orders");
                $totalRevenue = 0;
                if ($revenueResult) {
                    while ($row = $revenueResult->fetch_assoc()) {
                        $products = json_decode($row['products'], true);
                        if (is_array($products)) {
                            foreach ($products as $p) {
                                $totalRevenue += (float) ($p['price'] ?? 0);
                            }
                        }
                    }
                }

                $avgOrder = $totalOrders ? round($totalRevenue / $totalOrders) : 0;
                $thisMonthOrders = $mysqli->query("SELECT COUNT(*) FROM orders
WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
AND YEAR(created_at) = YEAR(CURRENT_DATE())")->fetch_row()[0] ?? 0;
                ?>
                <div class="card p-6">
                    <p class="text-gray-400">Общая выручка</p>
                    <p class="text-4xl font-bold text-emerald-400"><?= number_format($totalRevenue, 0, ',', ' ') ?> ₽
                    </p>
                </div>
                <div class="card p-6">
                    <p class="text-gray-400">Всего заказов</p>
                    <p class="text-4xl font-bold"><?= $totalOrders ?></p>
                </div>
                <div class="card p-6">
                    <p class="text-gray-400">Средний чек</p>
                    <p class="text-4xl font-bold"><?= number_format($avgOrder, 0, ',', ' ') ?> ₽</p>
                </div>
                <div class="card p-6">
                    <p class="text-gray-400">Заказов в этом месяце</p>
                    <p class="text-4xl font-bold"><?= $thisMonthOrders ?></p>
                </div>
            </div>

            <div class="card p-6 mb-10">
                <h2 class="text-2xl font-semibold mb-6">Динамика заказов за 30 дней</h2>
                <canvas id="ordersChart" height="110"></canvas>
            </div>
        </div>

        <div id="content-1" class="hidden">
            <div class="card overflow-hidden">
                <div class="p-6 border-b border-zinc-700 flex justify-between items-center">
                    <h2 class="text-2xl font-semibold">Заказы пользователей</h2>
                    <input type="text" id="searchOrders" placeholder="Поиск по ID заказа (например: 10)"
                        class="bg-zinc-800 border border-zinc-600 rounded-xl px-4 py-2 w-80 focus:outline-none focus:border-emerald-500">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-sm uppercase tracking-wider bg-zinc-900">
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Пользователь</th>
                                <th class="px-6 py-4">Товары</th>
                                <th class="px-6 py-4 text-right">Дата</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTable" class="divide-y divide-zinc-800">
                            <?php
                            $result = $mysqli->query("SELECT * FROM orders ORDER BY id DESC");
                            while ($row = $result->fetch_assoc()):
                                $products = json_decode($row['products'], true);
                                ?>
                                <tr class="hover:bg-zinc-800/50 transition">
                                    <td class="px-6 py-5 font-mono">#<?= $row['id'] ?></td>
                                    <td class="px-6 py-5">ID: <?= $row['user_id'] ?></td>
                                    <td class="px-6 py-5">
                                        <div class="space-y-2 max-h-60 overflow-y-auto pr-2">
                                            <?php foreach ($products as $p): ?>
                                                <div class="product-item flex justify-between text-sm">
                                                    <span class="font-medium"><?= htmlspecialchars($p['title'] ?? '—') ?></span>
                                                    <span class="text-emerald-400 font-medium">
                                                        <?= number_format($p['price'] ?? 0, 0, ',', ' ') ?> ₽
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-right text-gray-400 text-sm">
                                        <?= date('d.m.Y H:i', strtotime($row['created_at'] ?? 'now')) ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="content-2" class="hidden">
            <div class="card overflow-hidden">
                <div class="p-6 border-b border-zinc-700">
                    <h2 class="text-2xl font-semibold">Сообщения с формы обратной связи</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-zinc-900">
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Имя</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Сообщение</th>
                                <th class="px-6 py-4 text-right">Дата</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800">
                            <?php
                            $result = $mysqli->query("SELECT * FROM messages ORDER BY id DESC");
                            if ($result && $result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                                    ?>
                                    <tr class="hover:bg-zinc-800/50">
                                        <td class="px-6 py-5"><?= $row['id'] ?></td>
                                        <td class="px-6 py-5"><?= htmlspecialchars($row['name']) ?></td>
                                        <td class="px-6 py-5 text-emerald-400"><?= htmlspecialchars($row['email']) ?></td>
                                        <td class="px-6 py-5">
                                            <div
                                                class="bg-zinc-900 border border-zinc-700 rounded-2xl p-4 text-sm leading-relaxed">
                                                <?= nl2br(htmlspecialchars($row['message'])) ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-right text-gray-400 text-sm">
                                            <?= date('d.m.Y H:i', strtotime($row['created_at'] ?? 'now')) ?>
                                        </td>
                                    </tr>
                                <?php endwhile; else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-20 text-gray-400">
                                        Сообщений пока нет
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            function showTab(n) {
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));

                const activeTab = document.getElementById('tab' + n);
                if (activeTab) activeTab.classList.add('active');

                document.getElementById('content-0').classList.toggle('hidden', n !== 0);
                document.getElementById('content-1').classList.toggle('hidden', n !== 1);
                document.getElementById('content-2').classList.toggle('hidden', n !== 2);
            }

            document.getElementById('searchOrders').addEventListener('input', function () {
                const term = this.value.trim();
                const rows = document.querySelectorAll('#ordersTable tr');

                rows.forEach(row => {
                    const idCell = row.cells[0];
                    if (!idCell) return;
                    const orderId = idCell.textContent.replace('#', '').trim();
                    row.style.display = (term === '' || orderId.includes(term)) ? '' : 'none';
                });
            });

            window.onload = function () {
                console.log("✅ Админ-панель загружена");
                showTab(2);
            };
        </script>
</body>

</html>