<?php
require_once __DIR__ . '/../config.php';

try {
    // Check if columns exist first to avoid duplicate column errors
    $stmt = $pdo->query("SHOW COLUMNS FROM posts LIKE 'video_url'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE posts ADD COLUMN video_url TEXT NULL");
    }
    
    $stmt = $pdo->query("SHOW COLUMNS FROM posts LIKE 'video_type'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE posts ADD COLUMN video_type VARCHAR(20) NULL");
    }
    echo "Successfully updated posts table schema.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
