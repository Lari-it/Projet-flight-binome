<?php
declare(strict_types=1);

$databasePath = __DIR__ . '/app.db';
$schemaPath = __DIR__ . '/schema.sql';
$seedPath = __DIR__ . '/seed.sql';

// Remove existing database if it exists
if (file_exists($databasePath)) {
    echo "Removing existing database...\n";
    unlink($databasePath);
}

// Create database from schema
echo "Creating database from schema...\n";
$schema = file_get_contents($schemaPath);
$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
echo "Schema imported successfully.\n";

// Import seed data
echo "Importing seed data...\n";
$seed = file_get_contents($seedPath);
$pdo->exec($seed);
echo "Seed data imported successfully.\n";

echo "\nDatabase installation completed successfully!\n";
echo "Database location: $databasePath\n";
