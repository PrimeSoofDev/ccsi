<?php
$pdo = new PDO('mysql:host=localhost;dbname=ccsi', 'root', '');

try {
    $pdo->beginTransaction();

    // 1. Create a default tenant
    $pdo->exec("INSERT IGNORE INTO tenants (id, name, domain, created_at, updated_at) VALUES (1, 'CCSI Main', 'localhost', NOW(), NOW())");

    // 2. Create an Admin User
    $pdo->exec("INSERT IGNORE INTO users (id, tenant_id, first_name, last_name, email, password_hash, is_active, created_at, updated_at) 
                VALUES (1, 1, 'Admin', 'CCSI', 'admin@ccsi.org', '" . password_hash('password', PASSWORD_DEFAULT) . "', 1, NOW(), NOW())");

    // 3. Populate blog_posts (Stories)
    $stories = [
        [
            'title' => 'Amara\'s New Beginning',
            'slug' => 'amara-new-beginning',
            'excerpt' => 'How community support transformed the life of a 7-year-old girl in Port Harcourt.',
            'content' => 'Full content about Amara...',
            'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'title' => 'Back to School Drive 2026',
            'slug' => 'back-to-school-rivers',
            'excerpt' => 'Our latest education drive has successfully enrolled 50 children back into public schools.',
            'content' => 'Full content about school drive...',
            'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80'
        ]
    ];

    foreach ($stories as $story) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO blog_posts (tenant_id, author_id, title, slug, excerpt, content, featured_image_url, status, created_at, published_at, updated_at) 
                               VALUES (1, 1, :title, :slug, :excerpt, :content, :image, 'published', NOW(), NOW(), NOW())");
        $stmt->execute([
            ':title' => $story['title'],
            ':slug' => $story['slug'],
            ':excerpt' => $story['excerpt'],
            ':content' => $story['content'],
            ':image' => $story['image']
        ]);
    }

    // 4. Populate children
    $children = [
        ['f' => 'Amara', 'l' => 'N.', 'r' => 'CCSI-2026-001'],
        ['f' => 'Tunde', 'l' => 'A.', 'r' => 'CCSI-2026-002'],
        ['f' => 'Blessing', 'l' => 'E.', 'r' => 'CCSI-2026-003'],
    ];

    foreach ($children as $child) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO children (tenant_id, first_name, last_name, registration_number, status, created_at, updated_at) 
                               VALUES (1, :f, :l, :r, 'active', NOW(), NOW())");
        $stmt->execute([':f' => $child['f'], ':l' => $child['l'], ':r' => $child['r']]);
    }

    // 5. Populate donations
    for ($i = 0; $i < 20; $i++) {
        $amount = rand(5000, 100000);
        $pdo->exec("INSERT INTO donations (tenant_id, amount, currency, status, donation_type, payment_method, created_at, updated_at) 
                    VALUES (1, $amount, 'NGN', 'completed', 'one-time', 'Paystack', NOW(), NOW())");
    }

    // 6. Populate events
    $pdo->exec("INSERT IGNORE INTO events (tenant_id, name, slug, description, location, start_date, end_date, event_type, status, created_at, updated_at) 
                VALUES (1, 'Youth Advocacy Summit', 'youth-advocacy-summit', 'Empowering the next generation.', 'Port Harcourt City Hall', '2026-06-15 10:00:00', '2026-06-15 16:00:00', 'Workshop', 'published', NOW(), NOW())");

    $pdo->commit();
    echo "Database seeded successfully!" . PHP_EOL;

} catch (Exception $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    echo "Seeding failed: " . $e->getMessage() . PHP_EOL;
}
