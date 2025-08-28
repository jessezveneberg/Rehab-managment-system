<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rehab_store";

// Створення з'єднання
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Перевірка з'єднання
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
