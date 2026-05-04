<?php
$pdo = new PDO('mysql:host=localhost;dbname=ccsi', 'root', '');
$tables = ['blog_posts', 'donations', 'events', 'children'];
foreach ($tables as $table) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
    $count = $stmt->fetchColumn();
    echo "$table: $count" . PHP_EOL;
}
