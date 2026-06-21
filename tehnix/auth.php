<?php
session_start();
require "db.php";

$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "Пароли не совпадают!";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=?");
        if (!$stmt)
            die("Ошибка подготовки запроса: " . $mysqli->error);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Пользователь с таким логином уже существует!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; 
            $stmt2 = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if (!$stmt2)
                die("Ошибка подготовки запроса: " . $mysqli->error);
            $stmt2->bind_param("sss", $username, $hash, $role);
            $stmt2->execute();

            $_SESSION['user_id'] = $stmt2->insert_id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            header("Location: catalog.php");
            exit;
        }
        $stmt->close();
    }
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, role FROM users WHERE username=?");
    if (!$stmt)
        die("Ошибка подготовки запроса: " . $mysqli->error);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hash, $role);
        $stmt->fetch();

        if (password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // Редирект по роли
            if ($role === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: catalog.php");
            }
            exit;
        } else {
            $message = "Неверный пароль!";
        }
    } else {
        $message = "Пользователь не найден!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация TEHNIX</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

    <div class="container">
  <?php if ($message) echo "<div class='message'>$message</div>"; ?>

  <!-- Вход -->
  <form id="loginForm" method="POST">
    <h2>Вход</h2>
    <input type="text" name="username" placeholder="Логин" required>
    <input type="password" name="password" placeholder="Пароль" required>
    
    <!-- Добавляем согласие с политикой -->
    <div class="privacy-policy-checkbox">
      <label><br>
        <input type="checkbox" id="loginPolicy" required>
        Я согласен с <a href="policy.php">Политикой конфиденциальности</a>
      </label>
    </div>

    <button type="submit" name="login">Войти</button>
    <div class="toggle" onclick="toggleForms()">Нет аккаунта? Регистрация</div>
    <a href="index.php" class="btn back-btn">На главную</a>
  </form>

  <!-- Регистрация -->
  <form id="registerForm" method="POST" style="display:none;">
    <h2>Регистрация</h2>
    <input type="text" name="username" placeholder="Логин" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <input type="password" name="confirm" placeholder="Подтвердите пароль" required>
    
    <!-- Добавляем согласие с политикой -->
    <div class="privacy-policy-checkbox">
      <label><br>
        <input type="checkbox" id="registerPolicy" required>
        <span class="checkmark"></span>
        Я согласен с <a href="policy.php">Политикой конфиденциальности</a>
      </label>
    </div>

    <button type="submit" name="register">Зарегистрироваться</button>
    <div class="toggle" onclick="toggleForms()">Уже есть аккаунт? Вход</div>
    <a href="index.php" class="btn back-btn">На главную</a>
  </form>
</div>
    <script>
        function toggleForms() {
            const login = document.getElementById('loginForm');
            const register = document.getElementById('registerForm');
            login.style.display = login.style.display === 'none' ? 'flex' : 'none';
            register.style.display = register.style.display === 'none' ? 'flex' : 'none';
        }
    </script>
</body>
</html>