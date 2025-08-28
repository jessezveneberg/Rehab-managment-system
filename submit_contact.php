<?php
// Підключення до бази даних
include('db.php');

// Перевірка, чи дані надійшли через POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Отримання даних з форми
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Перевірка, чи всі поля заповнені
    if (empty($name) || empty($email) || empty($message)) {
        echo "Будь ласка, заповніть всі поля!";
        exit();
    }

    // Перевірка на правильність формату email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Невірний формат електронної пошти!";
        exit();
    }

    // Підготовка SQL-запиту для вставки даних у базу даних
    $query = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
    
    // Підготовка запиту
    if ($stmt = mysqli_prepare($conn, $query)) {
        // Прив'язуємо параметри до запиту
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

        // Виконуємо запит
        if (mysqli_stmt_execute($stmt)) {
            echo "Ваше повідомлення успішно надіслано!";
        } else {
            echo "Сталася помилка при збереженні повідомлення в базі даних.";
        }

        // Закриваємо запит
        mysqli_stmt_close($stmt);
    } else {
        echo "Помилка при підготовці запиту.";
    }

    // Закриваємо з'єднання з базою даних
    mysqli_close($conn);
}
?>
