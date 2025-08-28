<?php
session_start();

// Перевірка, чи є користувач адміністратором
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Вихід з системи
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Підключення до бази даних
include('db.php');

// Додавання товару
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Обробка файлу зображення
    if (!empty($_FILES['image']['name'])) {
        $image = 'images/' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    } else {
        $image = '';
    }

    $query = "INSERT INTO products (name, description, price, image) VALUES ('$name', '$description', '$price', '$image')";
    if (mysqli_query($conn, $query)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Помилка додавання товару: " . mysqli_error($conn);
    }
}

// Видалення товару
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM products WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Помилка видалення товару: " . mysqli_error($conn);
    }
}

// Отримання даних товару для редагування
$edit_product = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $edit_product = mysqli_fetch_assoc($result);
}

// Редагування товару
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    
    if (!empty($_FILES['image']['name'])) {
        $image = 'images/' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    } else {
        $image = $_POST['existing_image'];
    }

    $update_query = "UPDATE products SET name='$name', description='$description', price='$price', image='$image' WHERE id=$id";
    if (mysqli_query($conn, $update_query)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Помилка оновлення товару: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адміністрування товарів</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #ff6347;
            color: white;
        }
        .logout-btn {
            background-color: white;
            color: #ff6347;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .logout-btn:hover {
            background-color: #f0f0f0;
        }
        h1 {
            text-align: center;
            font-size: 32px;
            color: #333;
            margin-top: 20px;
        }
        h2 {
            color: #ff6347;
            margin-bottom: 20px;
        }
        .container {
            width: 80%;
            margin: 0 auto;
        }
        .product-form {
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .product-form input,
        .product-form textarea,
        .product-form button {
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        .product-form button {
            background-color: #ff6347;
            color: white;
            cursor: pointer;
        }
        .product-form button:hover {
            background-color: #ff4500;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background-color: #ff6347;
            color: white;
        }
        table td {
            background-color: white;
        }
        table a {
            color: #ff6347;
            text-decoration: none;
            margin-right: 10px;
        }
        table a:hover {
            text-decoration: underline;
        }
        .product-form input:focus,
        .product-form textarea:focus,
        .product-form button:focus {
            border-color: #ff4500;
            outline: none;
        }
        .cancel-btn {
            display: inline-block;
            margin-top: 10px;
            color: #ff6347;
            text-decoration: none;
        }
        .cancel-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>Адміністративна панель</div>
        <a href="admin.php?logout=1" class="logout-btn">Вийти</a>
    </div>

    <div class="container">
        <h1>Управління товарами</h1>

        <!-- Універсальна форма для додавання/редагування -->
        <div class="product-form">
            <h2><?php echo isset($edit_product) ? 'Редагувати товар' : 'Додати новий товар'; ?></h2>
            <form method="POST" action="admin.php" enctype="multipart/form-data">
                <?php if (isset($edit_product)): ?>
                    <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $edit_product['image']; ?>">
                    <input type="hidden" name="update_product" value="1">
                <?php endif; ?>
                
                <input type="text" name="name" placeholder="Назва товару" 
                       value="<?php echo isset($edit_product) ? htmlspecialchars($edit_product['name']) : ''; ?>" required><br>
                
                <textarea name="description" placeholder="Опис товару" required><?php 
                    echo isset($edit_product) ? htmlspecialchars($edit_product['description']) : ''; 
                ?></textarea><br>
                
                <input type="number" name="price" placeholder="Ціна" 
                       value="<?php echo isset($edit_product) ? htmlspecialchars($edit_product['price']) : ''; ?>" required><br>
                
                <input type="file" name="image" <?php echo !isset($edit_product) ? 'required' : ''; ?>>
                <?php if (isset($edit_product)): ?>
                    <p>Поточне зображення:</p>
                    <img src="<?php echo htmlspecialchars($edit_product['image']); ?>" width="100">
                <?php endif; ?>
                <br>
                
                <button type="submit">
                    <?php echo isset($edit_product) ? 'Оновити товар' : 'Додати товар'; ?>
                </button>
                
                <?php if (isset($edit_product)): ?>
                    <a href="admin.php" class="cancel-btn">Скасувати</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Список товарів -->
        <h2>Список товарів</h2>
        <table>
            <tr>
                <th>Назва</th>
                <th>Опис</th>
                <th>Ціна</th>
                <th>Зображення</th>
                <th>Дії</th>
            </tr>
            <?php
            $query = "SELECT * FROM products";
            $result = mysqli_query($conn, $query);
            while ($product = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($product['name']) . "</td>";
                echo "<td>" . htmlspecialchars($product['description']) . "</td>";
                echo "<td>" . htmlspecialchars($product['price']) . "</td>";
                echo "<td><img src='" . htmlspecialchars($product['image']) . "' width='100'></td>";
                echo "<td>
                        <a href='admin.php?edit=" . $product['id'] . "'>Редагувати</a> |
                        <a href='admin.php?delete=" . $product['id'] . "' onclick='return confirm(\"Ви впевнені?\")'>Видалити</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>