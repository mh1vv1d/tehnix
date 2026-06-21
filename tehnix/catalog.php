<?php
session_start();

require_once 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($isAdmin && isset($_GET['delete'])) {

    $deleteId = (int) $_GET['delete'];

    $stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->close();

    header("Location: catalog.php");
    exit;
}

if (isset($_GET['add'])) {

    $addId = (int) $_GET['add'];

    $stmt = $mysqli->prepare("
        SELECT id, title, price
        FROM products
        WHERE id = ?
    ");

    $stmt->bind_param("i", $addId);
    $stmt->execute();

    $res = $stmt->get_result();

    if ($res->num_rows > 0) {

        $p = $res->fetch_assoc();

        $_SESSION['cart'][] = [
            'id' => $p['id'],
            'title' => $p['title'],
            'price' => $p['price']
        ];
    }

    $stmt->close();

    header("Location: catalog.php");
    exit;
}

$products = [];

$result = $mysqli->query("
    SELECT *
    FROM products
    ORDER BY id ASC
");

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог TEHNIX</title>
    <link rel="stylesheet" href="css/catalog.css">
</head>

<body>
    
    <header class="header">
        <div class="header-left">
            <span class="store-name" onclick="window.location.href='index.php'">TEHNIX</span>
        </div>
        <nav class="header-center">
            <a href="shops.php" class="nav-link">Магазины</a>
            <a href="catalog.php" class="nav-link">Каталог</a>
            <a href="index.php#request-form" class="nav-link">Обратная связь</a>
            <?php
            // Подсчёт количества товаров в корзине
            $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
            ?>

            <a href="cart.php" class="back-btn relative nav-link">
                <!-- Корзина --> 
                <img src="img/cart.png" alt="" width="25px">
                <?php if ($cartCount > 0): ?>
                    <span
                        class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                        <?= $cartCount ?>
                    </span>
                <?php endif; ?>
            </a>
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

<main class="main">
    <div class="search-bar">
      <button class="burger-btn" id="catalogs">☰ Каталог</button>
      <input type="text" class="search-input" placeholder="Телефоны" id="searchPlaceholder">
      <script>
        document.getElementById("catalogs").onclick = function () {
          window.location.href = "catalog.php";
        };
      </script>
    </div>
  </main>
<script>
const searchInput = document.getElementById("searchPlaceholder");

const categoryNames = {
    fridge: "холодильники",
    speaker: "колонки",
    coffee: "кофеварки",
    laptop: "ноутбуки",
    vacuum: "пылесосы",
    washer: "стиральные машины",
    tv: "телевизоры",
    phone: "телефоны"
};

searchInput.addEventListener("input", function () {

    const value = this.value.toLowerCase().trim();

    if (value === "") {
        render(products);
        return;
    }

    const filtered = products.filter(product => {

        const title = (product.title || "").toLowerCase();

        const categoryCode = (product.category || "").toLowerCase();

        const categoryName = categoryNames[categoryCode] || "";

        return (
            title.includes(value) ||
            categoryCode.includes(value) ||
            categoryName.includes(value)
        );
    });

    render(filtered);
});
</script>

    <main class="catalog-page">
        <aside class="catalog-sidebar">
            <h3>Категории</h3>
            <ul id="categoryButtons">
                <li class="active" data-category="all">Все</li>
                <li data-category="fridge">Холодильники</li>
                <li data-category="speaker">Колонки</li>
                <li data-category="coffee">Кофеварки</li>
                <li data-category="laptop">Ноутбуки</li>
                <li data-category="vacuum">Пылесосы</li>
                <li data-category="washer">Стиральные машины</li>
                <li data-category="tv">Телевизоры</li>
                <li data-category="phone">Телефоны</li>
            </ul>
        </aside>
        <section class="catalog-content">
            <h1>Каталог</h1>
            <?php if ($isAdmin): ?>
                <a href="add_product.php" class="edit-btn">+ Добавить товар</a>
            <?php endif; ?>
            <div class="catalog-list" id="catalogList"></div>
        </section>
    </main>
    <div id="modal">
        <div id="modalContent">
            <span id="closeModal">&times;</span>
            <div id="modalBody" class="modal-inner"></div>
        </div>
    </div>
    <script>
        const isAdmin = <?= json_encode($isAdmin) ?>;
        const products = <?= json_encode($products) ?>;
        const catalogList = document.getElementById("catalogList");
        const buttons = document.querySelectorAll("#categoryButtons li");
        function render(list) {
            catalogList.innerHTML = "";
            list.forEach(p => {
                const card = document.createElement("div");
                card.className = "product-card";
                let adminBtn = "";
                if (isAdmin) {
                    adminBtn = `
                        <a href="edit_product.php?id=${p.id}" class="edit-btn">Редактировать</a>
                        <a href="catalog.php?delete=${p.id}" class="edit-btn" onclick="return confirm('Удалить этот товар?')">Удалить</a>
                    `;
                }
                card.innerHTML = `
                    <div class="product-image" style="background-image:url('${p.image}')"></div>
                    <div class="product-info">
                        <h4>${p.title}</h4>
                        <p class="price">${p.price.toLocaleString()} ₽</p>
                        <a href="#" class="details-btn" data-id="${p.id}">Подробнее</a>
                        <a href="catalog.php?add=${p.id}" class="buy-btn">Купить</a>
                        ${adminBtn}
                    </div>
                `;
                catalogList.appendChild(card);
            });
            document.querySelectorAll('.details-btn').forEach(btn => {
                btn.addEventListener('click', e => {
                    e.preventDefault();
                    const id = btn.dataset.id;
                    const product = products.find(p => p.id == id);
                    if (product) {
                        document.getElementById('modalBody').innerHTML = `
                            <div class="modal-inner">
                                <div class="modal-image" style="background-image:url('${product.image}')"></div>
                                <div class="modal-info">
                                    <h3>${product.title}</h3>
                                    <p><strong>Цена:</strong> ${product.price.toLocaleString()} ₽</p>
                                    <p><strong>Характеристики:</strong> ${product.specs || 'Нет информации'}</p>
                                </div>
                            </div>
                        `;
                        document.getElementById('modal').style.display = 'flex';
                    }
                });
            });
        }
        buttons.forEach(btn => {
            btn.onclick = () => {
                buttons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                const cat = btn.dataset.category;
                render(cat === "all" ? products : products.filter(p => p.category === cat));
            };
        });
        render(products);
        document.getElementById('closeModal').onclick = () => {
            document.getElementById('modal').style.display = 'none';
        };
        document.getElementById('modal').onclick = (e) => {
            if (e.target.id === 'modal') document.getElementById('modal').style.display = 'none';
        };
    </script>
    <footer class="site-footer">
    <div class="footer-container">
      <p class="footer-text">© 2026 TEHNIX. Все права защищены.</p>
      <div class="footer-links">
        <a href="policy.php" class="footer-link">Политика конфиденциальности</a>
        <a href="policy.php" class="footer-link">Пользовательское соглашение</a>
        <a href="#" class="footer-link">Контакты</a>
      </div>
    </div>
  </footer>
</body>
</html>