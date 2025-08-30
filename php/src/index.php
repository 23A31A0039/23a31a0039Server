<?php
$dsn = 'mysql:host=db;dbname=sampledb;charset=utf8mb4';
$user = 'user';
$pass = 'userpass';

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $stmt = $pdo->query('SELECT id, name, hiragana FROM users ORDER BY id');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h1>Users</h1>";
    if (!$rows) {
        echo "No data.";
        exit;
    }
    echo "<table border='1' cellpadding='8'><tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    foreach ($rows as $r) {
        echo "<tr><td>".(int)$r['id']."</td><td>".htmlspecialchars($r['name'])."</td><td>".htmlspecialchars($r['hiragana'])."</td></tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    http_response_code(500);
    echo "DB Error: " . htmlspecialchars($e->getMessage());
}
