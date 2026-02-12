<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($phone) && !empty($password)) {
        try {
            // Check if user exists
            $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = ?");
            $stmt->execute([$phone]);
            $user = $stmt->fetch();

            if ($user) {
                // Verify password
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    
                    // Get student ID
                    $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
                    $stmt->execute([$user['id']]);
                    $student = $stmt->fetch();
                    
                    if ($student) {
                        $_SESSION['student_id'] = $student['id'];
                    }

                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = "Invalid credentials.";
                }
            } else {
                $error = "No application found with this number.";
            }
        } catch (PDOException $e) {
            $error = "System error: " . $e->getMessage();
        }
    } else {
        $error = "Please enter your phone number.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMUI - Check Application Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card shadow-lg border-0" style="max-width: 400px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-lmui-blue text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 60px; height: 60px; font-weight: bold; font-size: 1.2rem;">LMUI</div>
                <h4 class="fw-bold text-lmui-blue">Welcome Back</h4>
                <p class="text-muted small">Enter your WhatsApp number to check your status.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger small py-2"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label for="phone" class="form-label fw-bold text-muted small text-uppercase">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-telephone-fill text-muted"></i></span>
                        <input type="tel" class="form-control border-start-0 ps-0" id="phone" name="phone" placeholder="e.g. 6XXXXXXXX" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold text-muted small text-uppercase">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" required>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-lmui-blue py-2 fw-bold shadow-sm">Login</button>
                </div>
            </form>

            <div class="text-center">
                <a href="index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
            </div>
        </div>
    </div>

</body>
</html>
