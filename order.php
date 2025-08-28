<?php
include('db.php');

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $customer_name = $_POST['name'];
        $customer_email = $_POST['email'];
        $quantity = $_POST['quantity'];

        $query = "INSERT INTO orders (product_id, quantity, customer_name, customer_email)
                  VALUES ('$product_id', '$quantity', '$customer_name', '$customer_email')";

        if (mysqli_query($conn, $query)) {
            echo "<p>Ваше замовлення було успішно прийнято!</p>";
        } else {
            echo "<p>Помилка при оформленні замовлення.</p>";
        }
    }

    $query = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформлення замовлення</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Оформлення замовлення</h1>
    </header>

    <section id="order-form">
        <h2>Замовити товар: <?php echo $product['name']; ?></h2>
        <form action="" method="POST">
            <label for="name">Ваше ім'я:</label>
            <input type="text" id="name" name="name" required><br><br>

            <label for="email">Ваш email:</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="quantity">Кількість:</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" required><br><br>

            <button type="submit" class="btn">Оформити замовлення</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Інтернет аптека тактичних засобів</p>
    </footer>
</body>
</html>
