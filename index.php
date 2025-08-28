<?php
session_start();
include('db.php');

// Обробка пошуку
$search_query = '';
if (isset($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
}

// Отримання товарів (з фільтром за пошуком)
$query = "SELECT * FROM products WHERE name LIKE '%$search_query%' OR description LIKE '%$search_query%'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Інтернет аптека</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Основні стилі для сторінки */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
    color: #333;
}

header {
    background-color: #ff6347; /* Яскравий червоний */
    color: white;
    padding: 20px 0;
    text-align: center;
    font-size: 26px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

header nav ul {
    list-style: none;
    padding: 0;
    margin-top: 10px;
}

header nav ul li {
    display: inline;
    margin-right: 20px;
}

header nav ul li a {
    color: white;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
}

header nav ul li a:hover {
    color: #ffeb3b; /* Жовтий колір при наведенні */
}

/* Секція пошуку */
#search {
    text-align: center;
    margin: 30px 0;
}

#search input {
    padding: 12px;
    font-size: 18px;
    width: 300px;
    margin-right: 10px;
    border: 2px solid #ff6347;
    border-radius: 8px;
}

#search button {
    padding: 12px 20px;
    font-size: 18px;
    background-color: #ff6347;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

#search button:hover {
    background-color: #ff4500; /* Інтенсивніший червоний при наведенні */
}

/* Секція продуктів */
#products {
    padding: 20px;
    text-align: center;
}

#products h2 {
    font-size: 30px;
    color: #ff6347;
}

.product-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
}

.product {
    background-color: white;
    border: 1px solid #ddd;
    padding: 15px;
    width: 250px;
    text-align: center;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.product:hover {
    transform: translateY(-10px); /* Легке підняття картки при наведенні */
}

.product img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}

.product h3 {
    font-size: 20px;
    color: #ff6347;
    margin-top: 15px;
}

.product p {
    font-size: 16px;
    color: #555;
    margin: 10px 0;
}

.product .btn {
    padding: 10px 20px;
    background-color: #ff6347;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.product .btn:hover {
    background-color: #ff4500; /* При наведенні темніший червоний */
}

/* Секція футера */
footer {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 10px;
    font-size: 14px;
    position: fixed;
    width: 100%;
    bottom: 0;
}

footer p {
    margin: 0;
}

        </style>
</head>
<body>
    <header>
        <h1>Інтернет аптека тактичних засобів</h1>
        <nav>
            <ul>
                <li><a href="index.php">Головна</a></li>
                <li><a href="contact.html">Контакти</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="cart_view.php">Корзина</a></li>
                    <li><a href="logout.php">Вийти</a></li>
                <?php else: ?>
                    <li><a href="login.php">Увійти</a></li>
                    <li><a href="register.php">Реєстрація</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section id="search">
        <form action="index.php" method="GET">
            <input type="text" name="search" placeholder="Пошук товарів" value="<?php echo $search_query; ?>" required>
            <button type="submit">Шукати</button>
        </form>
    </section>

    <section id="products">
        <h2>Наші товари</h2>
        <div class="product-container">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='product'>
                            <img src='" . $row['image'] . "' alt='" . $row['name'] . "'>
                            <h3>" . $row['name'] . "</h3>
                            <p>" . $row['description'] . "</p>
                            <p>Ціна: " . $row['price'] . " грн</p>
                            <a href='cart.php?product_id=" . $row['id'] . "' class='btn'>Додати в кошик</a>
                          </div>";
                }
            } else {
                echo "<p>Товари не знайдені.</p>";
            }
            ?>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Інтернет аптека тактичних засобів</p>
    </footer>
</body>
</html>
