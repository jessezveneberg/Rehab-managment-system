<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Перевірка email користувача
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Створення сесії для авторизованого користувача
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; // Збереження ролі

        // Перенаправлення на головну сторінку або на профіль користувача
        if ($user['role'] == 'admin') {
            header("Location: admin.php"); // Якщо адміністратор
        } else {
            header("Location: profile.php"); // Якщо звичайний користувач
        }
        exit();
    } else {
        echo "Невірний email або пароль.";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизація</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Загальні стилі для сайту */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Секція авторизації */
        #login {
            max-width: 400px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        #login h2 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 20px;
            color: #ff6347; /* Яскравий червоний */
        }

        #login form {
            display: flex;
            flex-direction: column;
        }

        #login input {
            padding: 12px;
            font-size: 16px;
            margin-bottom: 10px;
            border: 2px solid #ff6347;
            border-radius: 8px;
            transition: border-color 0.3s;
        }

        #login input:focus {
            border-color: #ff4500; /* Трохи темніше при фокусі */
            outline: none;
        }

        #login button {
            padding: 12px;
            font-size: 16px;
            background-color: #ff6347;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #login button:hover {
            background-color: #ff4500;
        }

        #login p {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        #login p a {
            color: #ff6347;
            text-decoration: none;
        }

        #login p a:hover {
            text-decoration: underline;
        }

        /* Стилі для перемикача ролей */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            border-radius: 50%;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
        }

        input:checked + .slider {
            background-color: #ff6347;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        /* Стилі для тексту під перемикачем */
        .role-text {
            font-size: 16px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <section id="login">
        <h2>Авторизація</h2>
        <form method="POST" action="login.php">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Пароль" required><br>

            <!-- Перемикач для вибору ролі -->
            <label class="role-text">Роль:</label>
            <label class="switch">
                <input type="checkbox" name="role" value="admin">
                <span class="slider"></span>
            </label>
            <span class="role-text">Адміністратор</span><br>

            <button type="submit">Увійти</button>
        </form>
        <p>Немає акаунта? <a href="register.php">Зареєструватися</a></p>
    </section>
</body>
</html>
