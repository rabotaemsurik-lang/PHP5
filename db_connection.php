<?php
// Пряме підключення через PDO до MySQL всередині Docker
try {
    $pdo = new \PDO(
        "mysql:host=db;dbname=lab5;charset=utf8", // db — ім'я контейнера MySQL
        "user",                                   // користувач з docker-compose
        "password"                                // пароль користувача
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    die("Помилка підключення: " . $e->getMessage());
}