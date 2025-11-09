<?php
require 'config.php';

try {
    $pdo = new PDO($PDO_DSN, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    exit(1);
}

$reader = $pdo->query("SELECT id FROM readers ORDER BY RAND() LIMIT 1")->fetch();
$book   = $pdo->query("SELECT id FROM books ORDER BY RAND() LIMIT 1")->fetch();

if (!$reader || !$book) {
    echo "Нет читателей или книг в базе.";
    exit(1);
}

$taken_at = (new DateTime())->format('Y-m-d H:i:s');
$returned_at = (rand(0,1) ? (new DateTime('+7 days'))->format('Y-m-d H:i:s') : null);

$sql = "INSERT INTO log_taking (reader_id, book_id, taken_at, returned_at) VALUES (:rid, :bid, :taken, :returned)";
$stmt = $pdo->prepare($sql);
try {
    $stmt->execute([
        ':rid' => $reader['id'],
        ':bid' => $book['id'],
        ':taken' => $taken_at,
        ':returned' => $returned_at
    ]);
    echo $pdo->lastInsertId();
} catch (PDOException $e) {
    echo "Ошибка вставки: " . $e->getMessage();
}
