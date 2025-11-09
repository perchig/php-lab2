<?php
require 'config.php';

if (!isset($_GET['id'])) {
    echo "Параметр id не задан";
    exit;
}

$id = $_GET['id'];
if (!ctype_digit($id)) {
    echo "Неверный id";
    exit;
}

try {
    $pdo = new PDO($PDO_DSN, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    exit;
}

$stmt = $pdo->prepare("DELETE FROM log_taking WHERE id = :id LIMIT 1");
$stmt->execute([':id' => (int)$id]);

if ($stmt->rowCount() > 0) {
    echo "Удалено";
} else {
    echo "Запись не найдена или не удалена";
}
