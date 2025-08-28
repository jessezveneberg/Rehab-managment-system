<?php
session_start();
include('db.php');

// Перевірка, чи є користувач авторизованим
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Якщо не авторизований, перенаправляємо на сторінку входу
    exit();
}

$user_id = $_SESSION['user_id'];

// Отримуємо дані користувача з бази даних
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профіль користувача</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Загальні стилі для тіла сторінки */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f7fb; /* Світлий фон */
    color: #333; /* Темний текст для кращої контрастності */
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Заголовки */
h1, h2, h3 {
    color: #4A90E2; /* Яскравий синій для заголовків */
}

/* Стилі для хедеру */
header {
    background-color: #4A90E2; /* Синій фон для хедеру */
    color: #fff;
    padding: 20px;
    text-align: center;
}

nav ul {
    list-style: none;
    padding: 0;
}

nav ul li {
    display: inline;
    margin-right: 20px;
}

nav ul li a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    font-size: 18px;
}

nav ul li a:hover {
    color: #F5A623; /* Оранжевий колір при наведенні */
}

/* Стилі для секції профілю */
#profile {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

#profile h2 {
    font-size: 24px;
    border-bottom: 2px solid #4A90E2;
    padding-bottom: 10px;
}

#profile p {
    font-size: 18px;
    line-height: 1.6;
}

form input[type="text"], form input[type="email"], form input[type="password"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    background-color: #f9f9f9;
}

form button {
    background-color: #4A90E2;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
}

form button:hover {
    background-color: #F5A623; /* Оранжевий колір при наведенні */
}

footer {
    text-align: center;
    background-color: #4A90E2;
    color: white;
    padding: 20px;
    position: fixed;
    width: 100%;
    bottom: 0;
}

/* Стилі для адаптивного дизайну */
@media (max-width: 768px) {
    #profile {
        padding: 15px;
    }

    nav ul {
        text-align: center;
    }

    nav ul li {
        display: block;
        margin-right: 0;
        margin-bottom: 10px;
    }

    form input[type="text"], form input[type="email"], form input[type="password"] {
        width: 100%;
        font-size: 14px;
    }

    form button {
        font-size: 14px;
    }
}

        </style>
</head>
<body>
    <header>
        <h1>Профіль користувача</h1>
        <nav>
            <ul>
                <li><a href="index.php">Головна</a></li>
                <li><a href="cart_view.php">Корзина</a></li>
                <li><a href="logout.php">Вийти</a></li>
            </ul>
        </nav>
    </header>

    <section id="profile">
        <h2>Інформація про користувача</h2>
        <p>Ім'я: <?php echo $user['username']; ?></p>
        <p>Email: <?php echo $user['email']; ?></p>
        <p>Роль: <?php echo $user['role']; ?></p>
        <p>Дата реєстрації: <?php echo $user['created_at']; ?></p>
        
        <!-- Форма для редагування профілю -->
        <h3>Редагувати профіль</h3>
        <form action="update_profile.php" method="POST">
            <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br><br>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
            <input type="password" name="password" placeholder="Новий пароль"><br><br>
            <button type="submit">Зберегти зміни</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Інтернет аптека тактичних засобів</p>
    </footer>
</body>
</html>
