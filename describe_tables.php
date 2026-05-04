<?php
$pdo = new PDO('mysql:host=localhost;dbname=ccsi', 'root', '');
$tables = ['users', 'blog_posts', 'events', 'children', 'donations'];
foreach ($tables as $t) {
    echo "--- $t ---" . PHP_EOL;
    $stmt = $pdo->query("DESCRIBE $t");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "{$row['Field']} ({$row['Type']})" . PHP_EOL;
    }
    echo PHP_EOL;
}
