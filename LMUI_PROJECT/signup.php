<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($fullName) || empty($phone) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        try {
            // Check if phone already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$phone]);
            if ($stmt->fetch()) {
                $error = "This phone number is already registered. Please login.";
            } else {
                // Create User
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
                $stmt->execute([$phone, $hashedPassword]);
                $userId = $pdo->lastInsertId();

                // Auto Login
                $_SESSION['user_id'] = $userId;
                
                // Redirect to Dashboard
                header("Location: dashboard.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMUI - Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card shadow-lg border-0" style="max-width: 450px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-lmui-blue">Create Account</h4>
                <p class="text-muted small">Join the Landmark Metropolitan University family.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger small py-2"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="full_name" class="form-label fw-bold text-muted small text-uppercase">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" required placeholder="e.g. John Doe">
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-bold text-muted small text-uppercase">Phone Number (WhatsApp)</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required placeholder="e.g. 6XXXXXXXX">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold text-muted small text-uppercase">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label fw-bold text-muted small text-uppercase">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-lmui-blue py-2 fw-bold shadow-sm">Sign Up</button>
                </div>
            </form>

            <div class="text-center">
                <span class="text-muted small">Already have an account? </span>
                <a href="login.php" class="text-decoration-none fw-bold text-lmui-blue">Login here</a>
            </div>
            
             <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
            </div>
        </div>
    </div>

</body>
</html>
