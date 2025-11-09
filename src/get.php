<?php
require 'config.php';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    echo "Ошибка подключения: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}

$sql = "
SELECT lt.taken_at, lt.returned_at,
       r.last_name, r.first_name,
       b.name AS book_name
FROM log_taking lt
JOIN readers r ON lt.reader_id = r.id
JOIN books b ON lt.book_id = b.id
ORDER BY lt.taken_at
";

if (!$res = $mysqli->query($sql)) {
    echo "Ошибка запроса: " . $mysqli->error . PHP_EOL;
    exit(1);
}

$is_cli = php_sapi_name() === 'cli';

while ($row = $res->fetch_assoc()) {
    $taken = $row['taken_at'];
    $returned = $row['returned_at'];
    $name = $row['last_name'] . ' ' . $row['first_name'];
    if ($returned) {
        $line = "{$name} взял книгу {$row['book_name']} {$taken}, и вернул ее {$returned}";
    } else {
        $line = "{$name} взял книгу {$row['book_name']} {$taken}, и не вернул ее";
    }

    if ($is_cli) {
        echo $line . PHP_EOL;
    } else {
        echo htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "<br>\n";
    }
}

$res->free();
$mysqli->close();
