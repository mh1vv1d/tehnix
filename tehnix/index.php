<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';

if (isset($_SESSION['form_message'])): ?>
  <p id="formMessage" style="color: <?= $_SESSION['form_message_color'] ?>; font-weight:bold; margin:10px 0;">
    <?= htmlspecialchars($_SESSION['form_message']) ?>
  </p>
  <?php
  unset($_SESSION['form_message'], $_SESSION['form_message_color']);
endif;
?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const msg = document.getElementById('formMessage');
    if (msg) {
      setTimeout(() => {
        msg.style.transition = "opacity 0.5s";
        msg.style.opacity = 0;
        setTimeout(() => msg.remove(), 500);
      }, 2000);
    }
  });
</script>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Магазин бытовых товаров</title>
  <link rel="stylesheet" href="css/style.css"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="script/script.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
  <header class="header">
    <div class="header-left">
      <span class="store-name" onclick="window.location.href='index.php'">TEHNIX</span>
    </div>
    <nav class="header-center">
      <a href="shops.php" class="nav-link">Магазины</a>
      <a href="catalog.php" class="nav-link">Каталог</a>
      <a href="#request-form" class="nav-link">Обратная связь</a>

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



  



  <section class="slider">
    <div class="slides-container">
      <div class="slide active">
        <img src="img/slider-vacuum-one.jpg" alt="Samsung TV" class="slide-media">
        <div class="slide-text one">
          <h1>SAMSUNG </h1>
          <h2>Технологии для вашего <br> комфорта</h2>
          <p>Робот-пылесос с интеллектуальным управлением</p>
          <button class="more-btn" onclick="window.location.href='catalog.php'">Подробнее</button>
        </div>
      </div>
      <div class="slide">
        <video class="slide-media" muted autoplay loop>
          <source src="img/slider-kolonka-two.mp4" type="video/mp4">
        </video>
        <div class="slide-text two">
          <h1>DALI</h1>
          <h2>Звук без границ</h2>
          <p>Идеальный выбор для каждого дня</p>
          <button class="more-btn" onclick="window.location.href='catalog.php'">Подробнее</button>
        </div>
      </div>
      <div class="slide">
        <img src="img/slider-laptop-three.jpg" alt="Gift Card" class="slide-media">
        <div class="slide-text three">
          <h1 class="th">ASUS</h1>
          <h2 class="th">Работа и досуг</h2>
          <p class="th">Производительный и стильный ноутбук <br> для любых задач</p>
          <button class="more-btn" onclick="window.location.href='catalog.php'">Подробнее</button>
        </div>
      </div>
    </div>
    <div class="dots">
      <span class="dot active-dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>
  </section>



  <div class="shop-container">
    <div class="header-title">Лучшие товары</div>

    <div class="slider-viewport">
      <div class="items-wrapper">
        <div class="item-card">
          <div class="image-holder"><img src="img/tv-one-card.png" alt=""></div>
          <div class="item-title">Samsung QLED</div>
          <div class="item-specs">55" • 4K UHD • Smart TV</div>
          <div class="item-price">54 990 ₽</div>
        </div>
        <div class="item-card">
          <div class="image-holder"><img src="img/wash-one-card.png" alt=""></div>
          <div class="item-title">LG F2J3NS0W</div>
          <div class="item-specs">8 кг • Тихий мотор</div>
          <div class="item-price">32 490 ₽</div>
        </div>
        <div class="item-card">
          <div class="image-holder"><img src="img/vacuum-one-card.png" alt=""></div>
          <div class="item-title">Xiaomi G10</div>
          <div class="item-specs">400 Вт • Пылесборник 1.2 л</div>
          <div class="item-price">12 990 ₽</div>
        </div>
        <div class="item-card">
          <div class="image-holder"><img src="img/iphone15-card.png" alt=""></div>
          <div class="item-title">Apple iPhone 15</div>
          <div class="item-specs">128GB • XDR OLED • Black</div>
          <div class="item-price">51 990 ₽</div>
        </div>

        <div class="item-card">
          <div class="image-holder"><img src="img/tv-two-card.png" alt=""></div>
          <div class="item-title">Sony Bravia</div>
          <div class="item-specs">45" • 8K UHD • DVB-T</div>
          <div class="item-price">64 990 ₽</div>
        </div>
        <div class="item-card">
          <div class="image-holder"><img src="img/wash-two-card.png" alt=""></div>
          <div class="item-title">Samsung WW60</div>
          <div class="item-specs">5 кг • Water Balance Plus</div>
          <div class="item-price">39 190 ₽</div>
        </div>
        <div class="item-card">
          <div class="image-holder"><img src="img/vacuum-two-card.png" alt=""></div>
          <div class="item-title">Samsung Jet 60</div>
          <div class="item-specs">600 Вт • Камера • ИК-датчики</div>
          <div class="item-price">22 590 ₽</div>
        </div>
        <div class="item-card">
          <div class="image-holder"><img src="img/iphone16-card.png" alt=""></div>
          <div class="item-title">Apple iPhone 16</div>
          <div class="item-specs">128GB • OLED • A15 Bionic</div>
          <div class="item-price">64 990 ₽</div>
        </div>
      </div>
    </div>
    <a href="catalog.php" class="load-more" style="text-decoration: none;">Смотреть еще</a>
  </div>



  <section class="advantages">
    <div class="advantages__container">
      <div class="advantage">
        <div class="advantage__icon"><i class="fas fa-truck"></i></div>
        <h3 class="advantage__title">Быстрая доставка</h3>
        <p class="advantage__description">Доставляем заказы в самые короткие сроки по вашему городу или региону.</p>
      </div>
      <div class="advantage">
        <div class="advantage__icon"><i class="fas fa-shield-alt"></i></div>
        <h3 class="advantage__title">Гарантия и сервис</h3>
        <p class="advantage__description">Все товары проходят проверку и имеют гарантию. Поможем с выбором и после
          продажи.</p>
      </div>
      <div class="advantage">
        <div class="advantage__icon"><i class="fas fa-tag"></i></div>
        <h3 class="advantage__title">Лучшие цены</h3>
        <p class="advantage__description">Постоянные акции и предложения позволяют покупать по выгодным ценам.</p>
      </div>
      <div class="advantage">
        <div class="advantage__icon"><i class="fas fa-credit-card"></i></div>
        <h3 class="advantage__title">Удобная оплата</h3>
        <p class="advantage__description">Гибкие способы оплаты: оплата картой, онлайн или в рассрочку.</p>
      </div>
    </div>
  </section>



  <div class="categories-section py-10 bg-[#0f172a]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/phone-categoriessection-one.png" alt="Телефоны"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Телефоны
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/tv-categoriessection-one.png" alt="Телевизоры"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Телевизоры
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/wash-categoriessection-one.png" alt="Стиральные машины"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Стиральные машины
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/vacuum-categoriessection-one.png" alt="Пылесосы"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Пылесосы
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/laptop-categoriessection-one.png" alt="Ноутбуки"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Ноутбуки
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/kofemashina-categoriessection-one.png" alt="Кофеварки"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Кофеварки
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/kolonka-categoriessection-one.png" alt="Колонки"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Колонки
            </div>
          </div>
        </a>

        <a href="catalog.php" class="group">
          <div class="bg-gradient-to-br from-[#1e2937] via-[#334155] to-[#0f4c8a]
hover:from-[#17212e] hover:via-[#1e2a4a] hover:to-[#0c2a5e]
rounded-3xl overflow-hidden transition-all duration-500 h-full flex flex-col border border-[#60a5fa]/20">
            <div class="h-48 md:h-56 lg:h-64 flex items-center justify-center p-6 bg-[#1e2937]">
              <img src="img/holod-categoriessection-one.png" alt="Холодильники"
                class="max-h-full max-w-full object-contain transition-transform group-hover:scale-110 duration-500">
            </div>
            <div class="text-center py-5 text-white font-medium text-lg border-t border-[#60a5fa]/10">
              Холодильники
            </div>
          </div>
        </a>

      </div>
    </div>
  </div>

  <?php if ($formMessage): ?>
    <div id="formMessage"
      style="padding:10px; background:<?= htmlspecialchars($formMessageColor) ?>; color:#000; margin-bottom:20px;">
      <?= htmlspecialchars($formMessage) ?>
    </div>
  <?php endif; ?>

  <div class="request-form" id="request-form">
    <div class="request-form__container">
      <h2 class="request-form__title">Обратная связь</h2>
      <form class="form" action="send_message.php" method="POST">
        <div class="form-group">
          <label for="name">Имя</label>
          <input type="text" id="name" name="name" placeholder="Введите ваше имя" required style="padding: 5px; border: 1px solid #1fa84d">
        </div>
        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" placeholder="Введите ваш e-mail" required style="padding: 5px; border: 1px solid #1fa84d;">
        </div>
        <div class="form-group">
          <label for="message">Сообщение</label>
          <textarea id="message" name="message" placeholder="Введите сообщение" required style="border: 1px solid #1fa84d;"></textarea>
        </div>
        <button type="submit" class="submit-button">Отправить</button>
      </form>
    </div>
  </div>



  <footer class="site-footer">
    <div class="footer-container">
      <p class="footer-text">© 2026 TEHNIX. Все права защищены.</p>
      <div class="footer-links">
        <a href="policy.php" class="footer-link">Политика конфиденциальности</a>
        <a href="#" class="footer-link">Пользовательское соглашение</a>
        <a href="#" class="footer-link">Контакты</a>
      </div>
    </div>
  </footer>

</body>
</html>