<?php
require_once 'db.php';

$phone = '677253088'; // from screenshot
$password = '12345'; // Assumption

// 1. Create User
echo "Creating User...\n";
$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
    $stmt->execute([$phone, $hash]);
    echo "User created.\n";
} catch (Exception $e) {
    echo "Creation failed (might already exist): " . $e->getMessage() . "\n";
}

// 2. Verify Login
echo "Verifying Login...\n";
$stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->execute([$phone]);
$user = $stmt->fetch();

if ($user) {
    echo "User found. Hash: " . $user['password'] . "\n";
    if (password_verify($password, $user['password'])) {
        echo "SUCCESS: Password verified!\n";
    } else {
        echo "FAILURE: Password did NOT verify.\n";
    }
} else {
    echo "User not found.\n";
}
?>
