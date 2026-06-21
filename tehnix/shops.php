<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Наши магазины</title>
    <link rel="stylesheet" href="css/shops.css" />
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
    <div class="shops-container">
        <h1>Наши магазины</h1>
        <div class="city-filter">
            <select id="citySelect">
                <option value="all">Все города</option>
                <option value="Москва">Москва</option>
                <option value="Санкт-Петербург">Санкт-Петербург</option>
                <option value="Казань">Казань</option>
                <option value="Екатеринбург">Екатеринбург</option>
                <option value="Калининград">Калининград</option>
            </select>
        </div>
        <div class="shop-list">
            <div class="shop-card" data-city="Москва">
                <h3>Филиал TEHNIX №1</h3>
                <p class="shop-info"><a target="_blank" href="https://yandex.ru/maps/?text=Москва, ул. Примерная 12">г.
                        Москва, ул. Примерная 12</a></p>
                <p class="shop-info">10:00 — 22:00</p>
            </div>
            <div class="shop-card" data-city="Санкт-Петербург">
                <h3>Филиал TEHNIX №2</h3>
                <p class="shop-info"><a target="_blank"
                        href="https://yandex.ru/maps/?text=Санкт-Петербург, наб. Канала 8">г. Санкт-Петербург, наб.
                        Канала 8</a></p>
                <p class="shop-info">09:00 — 21:00</p>
            </div>
            <div class="shop-card" data-city="Казань">
                <h3>Филиал TEHNIX №3</h3>
                <p class="shop-info"><a target="_blank"
                        href="https://yandex.ru/maps/?text=Казань, пр-т Центральный 44">г. Казань, пр-т Центральный
                        44</a></p>
                <p class="shop-info">10:00 — 22:00</p>
            </div>
            <div class="shop-card" data-city="Екатеринбург">
                <h3>Филиал TEHNIX №4</h3>
                <p class="shop-info"><a target="_blank"
                        href="https://yandex.ru/maps/?text=Екатеринбург, ул. Северная 5">г. Екатеринбург, ул. Северная
                        5</a></p>
                <p class="shop-info">10:00 — 23:00</p>
            </div>
            <div class="shop-card" data-city="Калининград">
                <h3>Филиал TEHNIX №5</h3>
                <p class="shop-info"><a target="_blank"
                        href="https://yandex.ru/maps/?text=Калининград, ул. Советская 18">г. Калининград, ул. Советская
                        18</a></p>
                <p class="shop-info">10:00 — 22:00</p>
            </div>
            <div class="shop-card" data-city="Калининград">
                <h3>Филиал TEHNIX №6</h3>
                <p class="shop-info"><a target="_blank"
                        href="https://yandex.ru/maps/?text=Калининград, проспект Мира 55">г. Калининград, проспект Мира
                        55</a></p>
                <p class="shop-info">09:00 — 21:00</p>
            </div>
        </div>
    </div>
    <div style="max-width:1200px; margin:40px auto; padding:0 20px;">
        <iframe id="mapFrame" src="https://yandex.ru/map-widget/v1/?ll=37.617635%2C55.755814&z=3" width="100%"
            height="400" frameborder="0">
        </iframe>
    </div>
    <style>
        .shop-card {
            transition: opacity 0.5s ease, transform 0.5s ease;
            opacity: 1;
            transform: translateY(0);
        }

        .shop-card.hidden {
            opacity: 0;
            transform: translateY(20px);
            pointer-events: none;
            height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        #citySelect option:checked {
            font-weight: 600;
            color: #4caf50;
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const citySelect = document.getElementById('citySelect');
            const shopList = document.querySelector('.shop-list');
            const shops = Array.from(document.querySelectorAll('.shop-card'));
            const mapFrame = document.getElementById('mapFrame');
            const cityMaps = {
                "Москва": "https://yandex.ru/map-widget/v1/?ll=37.617635%2C55.755814&z=10",
                "Санкт-Петербург": "https://yandex.ru/map-widget/v1/?ll=30.314997%2C59.938784&z=10",
                "Казань": "https://yandex.ru/map-widget/v1/?ll=49.106414%2C55.796127&z=11",
                "Екатеринбург": "https://yandex.ru/map-widget/v1/?ll=60.605513%2C56.838011&z=11",
                "Калининград": "https://yandex.ru/map-widget/v1/?ll=20.510950%2C54.710426&z=11",
                "all": "https://yandex.ru/map-widget/v1/?ll=37.617635%2C55.755814&z=3"
            };
            citySelect.addEventListener("change", () => {
                const city = citySelect.value;
                shopList.innerHTML = "";
                const filtered = shops.filter(shop => city === "all" || shop.dataset.city === city);
                filtered.forEach(shop => shopList.appendChild(shop));
                if (city !== "all") {
                    const hidden = shops.filter(shop => shop.dataset.city !== city);
                    hidden.forEach(shop => shopList.appendChild(shop));
                }
                shops.forEach(shop => {
                    if (city === "all" || shop.dataset.city === city) {
                        shop.classList.remove('hidden');
                    } else {
                        shop.classList.add('hidden');
                    }
                });
                const newSrc = cityMaps[city] || cityMaps["all"];
                mapFrame.style.opacity = 0;
                setTimeout(() => {
                    mapFrame.src = newSrc;
                    mapFrame.onload = () => {
                        mapFrame.style.opacity = 1;
                    };
                }, 300);
            });
        });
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