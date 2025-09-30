<?php
class Review {
    private string $fullName;
    private string $bookTitle;
    private string $reviewText;
    private int $rating;

    public function __construct(string $fullName, string $bookTitle, string $reviewText, int $rating) {
        $this->fullName = $fullName;
        $this->bookTitle = $bookTitle;
        $this->reviewText = $reviewText;
        $this->rating = $rating;
    }
    

    // Метод для получения полного имени (например, для вставки в БД)
    public function getFullName(): string {
        return $this->fullName;
    }

    // Метод для получения названия книги
    public function getBookTitle(): string {
        return $this->bookTitle;
    }

    // Метод для получения текста отзыва
    public function getReviewText(): string {
        return $this->reviewText;
    }

    // Метод для получения рейтинга
    public function getRating(): int {
        return $this->rating;
    }
}
