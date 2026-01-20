<?php
// Admin Setup Script - Run this once to create a secure admin account
require_once 'includes/config.php';
require_once 'includes/database.php';

// Check if already has admin accounts
$db = Database::getInstance();
$stmt = $db->getConnection()->query("SELECT COUNT(*) as count FROM admins");
$adminCount = $stmt->fetch()['count'];

if ($adminCount > 0) {
    echo "Admin accounts already exist. Skipping setup.";
    exit;
}

// Create default admin with secure password
$defaultUsername = 'admin';
$defaultPassword = 'admin123'; // Change this immediately after setup!
$passwordHash = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt = $db->getConnection()->prepare("
    INSERT INTO admins (username, password_hash, email, created_at) 
    VALUES (?, ?, ?, NOW())
");

$result = $stmt->execute([
    $defaultUsername,
    $passwordHash,
    'admin@crimemonitor.com'
]);

if ($result) {
    echo "Admin account created successfully!\n";
    echo "Username: $defaultUsername\n";
    echo "Password: $defaultPassword\n";
    echo "\nIMPORTANT: Change this password immediately after first login!\n";
    echo "Delete this setup_admin.php file after use for security.\n";
} else {
    echo "Failed to create admin account.";
}
?>