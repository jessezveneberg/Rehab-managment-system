 
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ваш кошик</title>
    <style>
        /* Загальні стилі для сторінки кошика */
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

        /* Секція кошика */
        #cart {
            padding: 20px;
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            font-size: 32px;
            color: #ff6347;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Секція товарів в кошику */
        .cart-item {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .cart-item:hover {
            transform: translateY(-5px); /* Легке підняття картки при наведенні */
        }

        .cart-item h3 {
            font-size: 22px;
            color: #ff6347;
            margin-bottom: 10px;
        }

        .cart-item p {
            font-size: 18px;
            color: #555;
        }

        .cart-item p strong {
            color: #333;
        }

        /* Кнопка оформлення замовлення */
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background-color: #ff6347;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
            text-align: center;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: #ff4500; /* Темніший червоний при наведенні */
        }

        /* Футер */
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
                <li><a href="cart_view.php">Корзина</a></li>
                <li><a href="logout.php">Вийти</a></li>
            </ul>
        </nav>
    </header>

    <section id="cart">
        <?php
        session_start();
        include('db.php');

        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "Ваш кошик порожній.";
        } else {
            echo "<h2>Ваш кошик</h2>";
            $total = 0;
            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $query = "SELECT * FROM products WHERE id = $product_id";
                $result = mysqli_query($conn, $query);
                $product = mysqli_fetch_assoc($result);
                $total += $product['price'] * $quantity;

                echo "<div class='cart-item'>
                        <h3>" . $product['name'] . "</h3>
                        <p>Кількість: $quantity</p>
                        <p>Ціна: " . $product['price'] . " грн</p>
                      </div>";
            }

            echo "<p>Загальна сума: $total грн</p>";
            echo "<a href='checkout.php' class='btn'>Оформити замовлення</a>";
        }
        ?>
    </section>

    <footer>
        <p>&copy; 2025 Інтернет аптека тактичних засобів</p>
    </footer>
</body>
</html>
