<?php
/**
 * Test path untuk memverifikasi lokasi file
 */

echo "Current working directory: " . getcwd() . "\n";
echo "Script directory: " . __DIR__ . "\n";
echo "Bootstrap path: " . __DIR__ . '/../bootstrap.php' . "\n";
echo "Bootstrap exists: " . (file_exists(__DIR__ . '/../bootstrap.php') ? 'YES' : 'NO') . "\n";

// Test include
try {
    require_once '../bootstrap.php';
    echo "Bootstrap loaded successfully\n";
} catch (Exception $e) {
    echo "Error loading bootstrap: " . $e->getMessage() . "\n";
} catch (Error $e) {
    echo "Fatal error loading bootstrap: " . $e->getMessage() . "\n";
}
?>
