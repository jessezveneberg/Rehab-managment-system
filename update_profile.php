<?php
session_start();
include('db.php');

// Перевірка, чи користувач авторизований
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Якщо не авторизований, перенаправляємо на сторінку входу
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Хешуємо новий пароль, якщо він був введений
    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET username = '$username', email = '$email', password = '$password' WHERE id = $user_id";
    } else {
        $query = "UPDATE users SET username = '$username', email = '$email' WHERE id = $user_id";
    }

    if (mysqli_query($conn, $query)) {
        echo "Профіль успішно оновлено!";
        header("Location: profile.php"); // Перенаправлення назад на профіль
        exit();
    } else {
        echo "Помилка при оновленні профілю: " . mysqli_error($conn);
    }
}
?>
