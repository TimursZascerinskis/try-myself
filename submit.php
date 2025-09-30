<?php
require_once 'Review.php'; // Подключаем класс Review

$servername = "localhost";
$username = "book_review_user_24092025";
$password = "password";
$database = "book_review_24092025";

// Подключение к базе
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Savienojuma kļūda: " . $conn->connect_error);
}
echo '<nav>
  <a href="index.html">Pievienot atsauksmi</a> | 
  <a href="list.php">Skatīt atsauksmes</a>
</nav><hr>';

// Получение данных из формы
$firstName = $_POST['name'];
$lastName = $_POST['surname'];
$bookTitle = $_POST['title'];
$reviewText = $_POST['description'];
$rating = (int) $_POST['level'];

// Создаём полный имя
$fullName = $firstName . ' ' . $lastName;

// Создаём объект Review с данными
$review = new Review($fullName, $bookTitle, $reviewText, $rating);

// Получаем данные в переменные
$fullName = $review->getFullName();
$bookTitle = $review->getBookTitle();
$reviewText = $review->getReviewText();
$rating = $review->getRating();

// Подготовка запроса
$stmt = $conn->prepare("INSERT INTO book_review (full_name, book_title, review_text, rating) VALUES (?, ?, ?, ?)");

// Передача переменных в bind_param
$stmt->bind_param("sssi", $fullName, $bookTitle, $reviewText, $rating);

// Выполнение запроса
if ($stmt->execute()) {
    echo "Dati veiksmīgi saglabāti!";
} else {
    echo "Kļūda: " . $stmt->error;
}

// Закрытие соединения
$stmt->close();
$conn->close();
?>
