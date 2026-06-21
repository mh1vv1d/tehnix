<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "tehnix");
if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    if ($name && $email && $message) {
        $stmt = $mysqli->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        if ($stmt->execute()) {
            $_SESSION['form_message'] = "Сообщение отправлено успешно!";
            $_SESSION['form_message_color'] = "lightgreen";
        } else {
            $_SESSION['form_message'] = "Ошибка при отправке сообщения.";
            $_SESSION['form_message_color'] = "red";
        }
        $stmt->close();
    } else {
        $_SESSION['form_message'] = "⚠️ Заполните все поля!";
        $_SESSION['form_message_color'] = "red";
    }
}
header("Location: index.php");
exit;