<?php
session_start();
include('db.php');

// Якщо кошик порожній або не є масивом, перенаправляємо на головну
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Отримання даних форми
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    // Перевірка чи правильно передаються дані
    if (empty($name) || empty($email) || empty($address) || empty($phone)) {
        echo "<h2>Будь ласка, заповніть всі поля!</h2>";
        exit();
    }

    // Додавання замовлення до таблиці orders
    $query = "INSERT INTO orders (customer_name, customer_email, customer_address, customer_phone, total_price) 
              VALUES ('$name', '$email', '$address', '$phone', '$_SESSION[total_price]')";
    
    if (mysqli_query($conn, $query)) {
        $order_id = mysqli_insert_id($conn); // Отримуємо ID нового замовлення

        // Додавання товарів у замовлення
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $query = "SELECT price FROM products WHERE id = $product_id";
            $result = mysqli_query($conn, $query);
            
            if (!$result) {
                echo "<h2>Помилка з отриманням ціни товару: " . mysqli_error($conn) . "</h2>";
                exit();
            }

            $product = mysqli_fetch_assoc($result);
            $total_price = $product['price'] * $quantity;

            $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                      VALUES ($order_id, $product_id, $quantity, $total_price)";

            if (!mysqli_query($conn, $query)) {
                echo "<h2>Помилка при додаванні товарів до замовлення: " . mysqli_error($conn) . "</h2>";
                exit();
            }
        }

        // Очищення кошика після оформлення замовлення
        unset($_SESSION['cart']);
        $_SESSION['total_price'] = 0; // Оновлюємо загальну суму

        echo "<h2>Ваше замовлення успішно оформлено!</h2>";
        echo "<p>Очікуйте на підтвердження на вашому email.</p>";
        echo "<a href='index.php' class='btn'>Повернутися на головну</a>";
    } else {
        echo "<h2>Сталася помилка при оформленні замовлення: " . mysqli_error($conn) . "</h2>";
    }
} else {
    // Обчислення загальної суми кошика
    $total = 0;
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $query = "SELECT price FROM products WHERE id = $product_id";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            echo "<h2>Помилка з отриманням ціни товару: " . mysqli_error($conn) . "</h2>";
            exit();
        }

        $product = mysqli_fetch_assoc($result);
        $total += $product['price'] * $quantity;
    }
    $_SESSION['total_price'] = $total; // Збереження загальної суми для замовлення
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформлення замовлення</title>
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

/* Секція оформлення замовлення */
#checkout {
    padding: 30px;
    max-width: 800px;
    margin: 0 auto;
    background-color: white;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

#checkout h2 {
    font-size: 32px;
    color: #ff6347;
    text-align: center;
    margin-bottom: 20px;
}

#checkout form {
    text-align: left;
}

#checkout label {
    font-size: 18px;
    margin-bottom: 10px;
}

#checkout input {
    padding: 12px;
    font-size: 18px;
    width: 100%;
    margin-bottom: 15px;
    border: 2px solid #ff6347;
    border-radius: 8px;
}

#checkout button {
    padding: 12px 20px;
    font-size: 18px;
    background-color: #ff6347;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

#checkout button:hover {
    background-color: #ff4500;
}

/* Секція товарів у замовленні */
.cart-items {
    margin-top: 30px;
}

.cart-item {
    background-color: #fff;
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.cart-item h4 {
    font-size: 20px;
    color: #ff6347;
    margin-bottom: 10px;
}

.cart-item p {
    font-size: 16px;
    color: #555;
}

.cart-item p strong {
    color: #333;
}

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
        <h1>Оформлення замовлення</h1>
        <nav>
            <ul>
                <li><a href="index.php">Головна</a></li>
                <li><a href="cart_view.php">Корзина</a></li>
                <li><a href="logout.php">Вийти</a></li>
            </ul>
        </nav>
    </header>

    <section id="checkout">
        <h2>Дані для оформлення</h2>
        <form action="checkout.php" method="POST">
            <label for="name">Ваше ім'я:</label>
            <input type="text" id="name" name="name" required><br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="address">Адреса доставки:</label>
            <input type="text" id="address" name="address" required><br><br>

            <label for="phone">Номер телефону:</label>
            <input type="text" id="phone" name="phone" required><br><br>

            <button type="submit" class="btn">Оформити замовлення</button>
        </form>

        <h3>Ваше замовлення:</h3>
        <div class="cart-items">
            <?php
            // Перевіряємо, чи кошик не порожній
            if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $product_id => $quantity) {
                    $query = "SELECT * FROM products WHERE id = $product_id";
                    $result = mysqli_query($conn, $query);
                    $product = mysqli_fetch_assoc($result);
                    echo "<div class='cart-item'>
                            <h4>" . $product['name'] . "</h4>
                            <p>Кількість: $quantity</p>
                            <p>Ціна: " . $product['price'] . " грн</p>
                          </div>";
                }
            } else {
                echo "<p>Ваш кошик порожній.</p>";
            }
            ?>
        </div>
        <p><strong>Загальна сума: <?php echo $_SESSION['total_price']; ?> грн</strong></p>
    </section>

    <footer>
        <p>&copy; 2025 Інтернет аптека тактичних засобів</p>
    </footer>
</body>
</html>
