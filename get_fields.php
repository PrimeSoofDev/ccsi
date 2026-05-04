<?php
$pdo = new PDO('mysql:host=localhost;dbname=ccsi', 'root', '');
$tables = ['users', 'blog_posts', 'events', 'children', 'donations', 'programs'];
$output = "";
foreach ($tables as $t) {
    $output .= "--- $t ---\n";
    $stmt = $pdo->query("DESCRIBE $t");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $output .= "{$row['Field']}\n";
    }
    $output .= "\n";
}
file_put_contents('table_fields.txt', $output);
echo "Fields written to table_fields.txt";
