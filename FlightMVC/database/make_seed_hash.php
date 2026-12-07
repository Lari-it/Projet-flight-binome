<?php
declare(strict_types=1);

// Generate password hashes for seed data
$passwords = [
    'admin@demo.mg' => 'Admin#2026',
    'gestion@demo.mg' => 'Gestion#2026',
    'agent@demo.mg' => 'Agent#2026',
    'agent2@demo.mg' => 'Agent2#2026',
];

foreach ($passwords as $email => $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "-- $email: $hash\n";
}
