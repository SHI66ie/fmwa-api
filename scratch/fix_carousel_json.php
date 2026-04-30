<?php
/**
 * TEMPORARY DIAGNOSTIC & FIX SCRIPT
 * Run this once via browser on the live server, then delete it.
 * URL: https://womenaffairs.gov.ng/scratch/fix_carousel_json.php
 */

// Show all errors to diagnose the problem
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

echo '<h2>Carousel Fix Script</h2>';
echo '<pre>';

// 1. Check what is currently stored
$raw = get_setting('hero_carousel_images');
echo "Raw hero_carousel_images value:\n";
var_dump($raw);

// 2. Decode and clean
$imgs = [];
if ($raw) {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $imgs = array_values(array_filter($decoded, function($v) {
            return is_string($v) && !empty(trim($v));
        }));
    }
}

echo "\nCleaned images array:\n";
var_dump($imgs);

// 3. Save the clean version back
$clean_json = json_encode($imgs);
$stmt = $pdo->prepare("
    INSERT INTO settings (setting_key, setting_value, setting_type) 
    VALUES ('hero_carousel_images', ?, 'json')
    ON DUPLICATE KEY UPDATE 
    setting_value = VALUES(setting_value),
    updated_at = CURRENT_TIMESTAMP
");
$stmt->execute([$clean_json]);

echo "\nSaved clean JSON: " . $clean_json;

// 4. Also check old carousel_image_1/2/3 fallbacks
for ($i = 1; $i <= 3; $i++) {
    $val = get_setting('carousel_image_' . $i);
    echo "\ncarousel_image_$i = " . var_export($val, true);
}

// 5. Check maintenance mode
$maintenance = get_setting('maintenance_mode');
echo "\n\nmaintenance_mode = " . var_export($maintenance, true);

echo '</pre>';
echo '<p style="color:green;font-weight:bold;">✅ Done! Reload the homepage now. Then delete this file.</p>';
echo '<p><a href="../">→ Go to Homepage</a></p>';
?>
