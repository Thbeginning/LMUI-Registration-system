<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ensure student profile exists
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->execute([$userId]);
$student = $stmt->fetch();

if ($student) {
    $studentId = $student['id'];
    $_SESSION['student_id'] = $studentId; // Ensure session is set
} else {
    // If no student profile, redirect to apply
    header("Location: apply.php");
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['receipt'])) {
    $amount = $_POST['amount'] ?? 30000;
    
    // File Upload Logic
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = basename($_FILES["receipt"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    
    // Allow certain file formats
    $allowTypes = array('jpg','png','jpeg','pdf');
    if(in_array(strtolower($fileType), $allowTypes)){
        if(move_uploaded_file($_FILES["receipt"]["tmp_name"], $targetFilePath)){
            try {
                // Insert payment record
                $stmt = $pdo->prepare("INSERT INTO payments (student_id, amount, receipt_image, status) VALUES (?, ?, ?, 'pending')");
                $stmt->execute([$studentId, $amount, $targetFilePath]);
                
                // Update application status
                $stmt = $pdo->prepare("UPDATE applications SET status = 'submitted', progress_percent = 60 WHERE student_id = ?");
                $stmt->execute([$studentId]);
                
                header("Location: dashboard.php");
                exit;
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    } else {
        $error = 'Sorry, only JPG, JPEG, PNG, & PDF files are allowed.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - LMUI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .step-indicator {
            font-size: 0.8rem;
            font-weight: bold;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .bg-light-yellow {
            background-color: #fff9e6; /* Light yellow for amount box */
            border: 1px solid #ffeeba;
        }
        .payment-card {
            border: 2px solid #ffc107; /* Yellow border */
            border-radius: 10px;
            overflow: hidden;
        }
        .payment-header {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        .code-box {
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            font-family: monospace;
            font-size: 1.2rem;
            text-align: center;
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                
                <!-- Progress Header -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                             <span class="step-indicator">STEP 2 OF 3</span>
                             <span class="step-indicator text-lmui-blue">60% COMPLETED</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 60%;"></div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-lg border-0">
                    <div class="card-body p-4 p-md-5 text-center">
                        
                        <h2 class="fw-bold text-lmui-blue mb-4">Registration Fee Payment</h2>
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <!-- Amount Box -->
                        <div class="bg-light-yellow rounded-3 p-4 mb-4">
                            <h6 class="fw-bold text-muted mb-2">Amount Due:</h6>
                            <h1 class="display-4 fw-bold text-dark mb-1">30,000 XAF</h1>
                            <p class="text-muted small mb-0">Non-refundable Registration Fee</p>
                        </div>

                        <!-- MTN Method -->
                        <div class="payment-card mb-4 text-start">
                            <div class="payment-header">RANKED #1 PAYMENT METHOD</div>
                            <div class="p-4 text-center">
                                <h4 class="fw-bold text-primary mb-2">MTN Mobile Money</h4>
                                <p class="text-muted mb-3">Dial the code below to pay instantly:</p>
                                
                                <div class="code-box mb-3 text-dark">
                                    *126*14*672500037*30000#
                                </div>
                                <a href="tel:*126*14*672500037*30000#" class="btn btn-light border btn-sm w-100 fw-bold">Tap to Dial Code</a>

                                <div class="mt-3">
                                    <span class="badge bg-success">Name: Landmark Group 3</span>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Form -->
                         <div class="text-start mt-4 pt-4 border-top">
                             <h6 class="fw-bold mb-3">Upload Payment Proof</h6>
                             <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="amount" value="30000">
                                
                                <div class="mb-3">
                                    <label for="receipt" class="form-label text-muted small">Upload Screenshot / Receipt</label>
                                    <input type="file" class="form-control" id="receipt" name="receipt" required>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-lmui-blue btn-lg shadow-sm">
                                        Confirm Payment <i class="bi bi-check-circle-fill ms-2"></i>
                                    </button>
                                    <a href="dashboard.php" class="btn btn-link text-muted text-decoration-none">Skip for now</a>
                                </div>
                             </form>
                         </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
