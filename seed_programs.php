<?php
$pdo = new PDO('mysql:host=localhost;dbname=ccsi', 'root', '');

try {
    $pdo->beginTransaction();

    $programs = [
        [
            'name' => 'Education & Literacy',
            'slug' => 'education-literacy',
            'description' => 'Breaking the cycle of poverty through quality education and learning materials.',
            'goal' => 'Reach 5,000 children by 2027.',
            'budget' => 25000000
        ],
        [
            'name' => 'Child Health & Nutrition',
            'slug' => 'health-nutrition',
            'description' => 'Ensuring every child in Rivers State has access to balanced meals and medical care.',
            'goal' => 'Eradicate malnutrition in selected local hubs.',
            'budget' => 15000000
        ],
        [
            'name' => 'Advocacy & Legal Aid',
            'slug' => 'advocacy-legal',
            'description' => 'Protecting children from abuse and representing their rights in legal matters.',
            'goal' => 'Provide legal support to 200+ cases annually.',
            'budget' => 10000000
        ]
    ];

    foreach ($programs as $prog) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO programs (tenant_id, name, slug, description, goal_description, budget, status, created_at, updated_at) 
                               VALUES (1, :name, :slug, :desc, :goal, :budget, 'active', NOW(), NOW())");
        $stmt->execute([
            ':name' => $prog['name'],
            ':slug' => $prog['slug'],
            ':desc' => $prog['description'],
            ':goal' => $prog['goal'],
            ':budget' => $prog['budget']
        ]);
    }

    $pdo->commit();
    echo "Programs seeded successfully!" . PHP_EOL;

} catch (Exception $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    echo "Seeding failed: " . $e->getMessage() . PHP_EOL;
}
