<?php
require_once 'db.php';

try {
    echo "Starting database reset...\n";

    // Disable foreign key checks to allow deleting in any order (though we will try to be orderly)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    // Trucate or Delete tables
    $pdo->exec("TRUNCATE TABLE applications");
    echo "- Cleared `applications` table.\n";

    $pdo->exec("TRUNCATE TABLE payments");
    echo "- Cleared `payments` table.\n";

    $pdo->exec("TRUNCATE TABLE students");
    echo "- Cleared `students` table.\n";

    // Delete users where role is student (Keep admins)
    $stmt = $pdo->prepare("DELETE FROM users WHERE role = 'student'");
    $stmt->execute();
    echo "- Deleted all student accounts from `users` table.\n";

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "Database reset complete. All student data has been wiped.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
