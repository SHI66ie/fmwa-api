<?php
require_once __DIR__ . '/../config.php';

try {
    $pdo->exec("ALTER TABLE posts ADD COLUMN IF NOT EXISTS video_url TEXT NULL");
    $pdo->exec("ALTER TABLE posts ADD COLUMN IF NOT EXISTS video_type VARCHAR(20) NULL");
    echo "Successfully updated posts table schema.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
