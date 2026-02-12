<?php
// Start Session for "Save and Continue"
session_start();
require_once 'db.php';

// Handle Form Submission (Simplified for MVP)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_student'])) {
    // Collect Data
    $fullName = $_POST['fullName'];
    $phone = $_POST['phone'];
    $sex = $_POST['sex'];
    
    try {
        // 1. Create User
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
        // Using phone as username and password for demo simplicity (In real app, hash password!)
        $stmt->execute([$phone, password_hash($phone, PASSWORD_DEFAULT)]);
        $userId = $pdo->lastInsertId();

        // 2. Create Student Profile
        $stmt = $pdo->prepare("INSERT INTO students (user_id, full_name, phone, sex, dob, program_type) VALUES (?, ?, ?, ?, '2000-01-01', 'Degree')");
        $stmt->execute([$userId, $fullName, $phone, $sex]);
        
        // 3. Initialize Application
        $studentId = $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO applications (student_id, progress_percent, status) VALUES (?, 20, 'draft')");
        $stmt->execute([$studentId]);

        $_SESSION['user_id'] = $userId;
        $_SESSION['student_id'] = $studentId;
        
        header("Location: payment.php"); // Redirect to payment step
        exit();

    } catch (PDOException $e) {
        $error = "Registration failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMUI - Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-lmui-blue mb-4">
        <div class="container">
            <span class="navbar-brand">LMUI Application Form</span>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger shadow-sm rounded-3 border-0 mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card shadow-lg border-0">
                    <div class="card-header bg-white pt-4 pb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                             <small class="text-muted fw-bold">STEP 1 OF 3</small>
                             <small class="text-lmui-blue fw-bold">20% Completed</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar progress-bar-lmui" role="progressbar" style="width: 20%;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center text-lmui-blue fw-bold mb-2">Fill Bio-Data</h3>
                        <p class="text-center text-muted mb-4">Enter your personal details to get started.</p>
                        
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label for="fullName" class="form-label fw-bold text-muted small text-uppercase">Full Name</label>
                                <input type="text" class="form-control" id="fullName" name="fullName" required placeholder="e.g. John Doe">
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="form-label fw-bold text-muted small text-uppercase">Phone Number (WhatsApp)</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required placeholder="e.g. 6XXXXXXXX">
                                <div class="form-text">This will be your Username/ID.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Sex</label>
                                <select class="form-select" name="sex" required>
                                    <option value="" selected disabled>Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                           <!-- <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase">Documents (Preview only for Step 1)</label>
                                <input type="file" class="form-control" data-feedback="doc-feedback">
                                <div id="doc-feedback"></div>
                            </div> -->

                            <div class="d-grid mt-5">
                                <button type="submit" name="register_student" class="btn btn-lmui-blue btn-lg py-3 shadow-sm">Save & Continue <i class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                            <div class="text-center mt-3">
                                 <a href="index.php" class="text-decoration-none text-muted small">Back to Home</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
