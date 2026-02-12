<?php
// update_schema.php
require_once 'db.php';

try {
    $commands = [
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS place_of_birth VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS whatsapp_phone VARCHAR(20)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS email VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS religion_other VARCHAR(50)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS academic_level VARCHAR(20)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS academic_year VARCHAR(10)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS specialty_first VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS specialty_second VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS father_name VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS father_phone VARCHAR(20)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS father_nationality VARCHAR(50)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS father_address TEXT",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS mother_name VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS mother_phone VARCHAR(20)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS mother_nationality VARCHAR(50)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS mother_address TEXT",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS sponsor_name VARCHAR(100)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS sponsor_phone VARCHAR(20)",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS special_circumstances TEXT",
        "ALTER TABLE students ADD COLUMN IF NOT EXISTS referral_details VARCHAR(100)"
    ];

    foreach ($commands as $sql) {
        $pdo->exec($sql);
    }
    
    echo "Schema updated successfully.";

} catch (PDOException $e) {
    echo "Error updating schema: " . $e->getMessage();
}
?>
