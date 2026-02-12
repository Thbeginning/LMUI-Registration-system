<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$student = null;

try {
    // Fetch Student & Application Data
    $stmt = $pdo->prepare("
        SELECT s.*, a.status as app_status, a.progress_percent, a.payment_verified, p.status as payment_status, p.admin_note 
        FROM students s 
        JOIN applications a ON s.id = a.student_id 
        LEFT JOIN payments p ON s.id = p.student_id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$userId]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $_SESSION['student_id'] = $student['id'];
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
// Helper for status badge
function getStatusBadge($status) {
    switch($status) {
        case 'draft': return '<span class="badge bg-secondary">Draft</span>';
        case 'submitted': return '<span class="badge bg-info text-dark">Submitted</span>';
        case 'registered': return '<span class="badge bg-success">Admitted</span>';
        default: return '<span class="badge bg-light text-dark">Unknown</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - LMUI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-lmui-blue shadow-sm">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold">LMUI Student Portal</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container py-5">
        <?php if (!$student): ?>
            <!-- New User View -->
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="card border-0 shadow-lg p-5">
                        <div class="mb-4">
                            <div class="bg-lmui-gold text-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-pencil-fill fs-1"></i>
                            </div>
                        </div>
                        <h2 class="fw-bold mb-3">Start Your Application</h2>
                        <p class="text-muted mb-4 lead">Welcome! You haven't started your application yet. Click the button below to begin your journey with Landmark Metropolitan University.</p>
                        <a href="apply.php" class="btn btn-lmui-blue btn-lg px-5 py-3 fw-bold shadow">
                            Start Application <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Existing Student View -->
            <div class="row">
                <!-- Sidebar / Profile Summary -->
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body text-center p-4">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="bi bi-person-fill display-4 text-secondary"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($student['full_name']); ?></h5>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($student['phone']); ?></p>
                            <?php echo getStatusBadge($student['app_status']); ?>
                        </div>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item d-flex justify-content-between px-4">
                                <span class="text-muted">Program</span>
                                <span class="fw-bold"><?php echo htmlspecialchars($student['program_type']); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-4">
                                <span class="text-muted">Faculty</span>
                                <span class="fw-bold"><?php echo htmlspecialchars($student['faculty'] ?? 'Not Selected'); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

            <!-- Main Content -->
            <div class="col-lg-8">
                
                <?php if ($student['app_status'] == 'registered'): ?>
                    <!-- STUDENT PORTAL VIEW (For Admitted Students) -->
                    
                    <!-- Digital ID Card -->
                    <div class="card bg-lmui-blue text-white border-0 shadow-lg mb-4 overflow-hidden position-relative">
                        <div class="position-absolute top-0 end-0 p-3 opacity-25">
                            <i class="bi bi-mortarboard-fill" style="font-size: 10rem; transform: rotate(-15deg);"></i>
                        </div>
                        <div class="card-body p-4 position-relative">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="text-uppercase letter-spacing-1 opacity-75 mb-1">Student Identity Card</h6>
                                    <h3 class="fw-bold mb-0"><?php echo htmlspecialchars($student['full_name']); ?></h3>
                                    <p class="mb-3 badge bg-lmui-gold text-dark mt-2">MATRICULE: LMUI/2026/<?php echo str_pad($student['id'], 4, '0', STR_PAD_LEFT); ?></p>
                                    
                                    <div class="row g-3 mt-2 font-monospace small">
                                        <div class="col-auto">
                                            <span class="d-block opacity-75">Program</span>
                                            <span class="fw-bold"><?php echo htmlspecialchars($student['program_type']); ?></span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="d-block opacity-75">Faculty</span>
                                            <span class="fw-bold"><?php echo htmlspecialchars($student['faculty']); ?></span>
                                        </div>
                                        <div class="col-auto">
                                            <span class="d-block opacity-75">Valid Until</span>
                                            <span class="fw-bold">July 2027</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white p-1 rounded">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=LMUI-<?php echo $student['id']; ?>" alt="Student QR" width="80">
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-black bg-opacity-25 border-0 p-3 d-flex justify-content-between align-items-center">
                            <small class="opacity-75">Landmark Metropolitan University</small>
                            <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Active Student</span>
                        </div>
                    </div>

                    <!-- Quick Actions Grid -->
                    <h5 class="fw-bold text-lmui-blue mb-3">Quick Actions</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 hover-scale">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle p-3 me-3">
                                        <i class="bi bi-file-earmark-pdf-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Admission Letter</h6>
                                        <a href="#" class="stretched-link text-decoration-none text-muted small">Download PDF</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 hover-scale opacity-75">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-success rounded-circle p-3 me-3">
                                        <i class="bi bi-calendar-week-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Course Registration</h6>
                                        <span class="small text-muted">Opens Sept 15th</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 hover-scale opacity-75">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-warning rounded-circle p-3 me-3">
                                        <i class="bi bi-clock-history fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">My Timetable</h6>
                                        <span class="small text-muted">Available Soon</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-3 hover-scale">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-danger rounded-circle p-3 me-3">
                                        <i class="bi bi-wallet2 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Fee Status</h6>
                                        <span class="small text-success fw-bold">Paid: 20,000 FCFA</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- APPLICANT VIEW (For Pending/Draft Students) -->

                    <!-- Application Progress -->
                    <?php if ($student['app_status'] == 'draft'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-lmui-blue mb-3">Application In Progress</h5>
                            <p class="text-muted">You have completed <strong><?php echo $student['progress_percent']; ?>%</strong> of your application.</p>
                            <div class="progress mb-3" style="height: 10px;">
                                <div class="progress-bar bg-lmui-gold" role="progressbar" style="width: <?php echo $student['progress_percent']; ?>%;"></div>
                            </div>
                            <a href="apply.php" class="btn btn-lmui-blue">Resume Application <i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Payment Status -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-credit-card-fill me-2 text-warning"></i> Payment Status</h6>
                        </div>
                        <div class="card-body p-4">
                            <?php if ($student['payment_status'] == 'verified'): ?>
                                <div class="alert alert-success border-0 mb-0">
                                    <i class="bi bi-check-circle-fill me-2"></i> Payment Verified. Registration Complete.
                                </div>
                            <?php elseif ($student['payment_status'] == 'pending'): ?>
                                <div class="alert alert-warning border-0 mb-0">
                                    <i class="bi bi-hourglass-split me-2"></i> Payment is under review. Please wait for confirmation.
                                </div>
                            <?php elseif ($student['payment_status'] == 'rejected'): ?>
                                <div class="alert alert-danger border-0 mb-3">
                                    <i class="bi bi-x-circle-fill me-2"></i> Payment Rejected.
                                    <?php if($student['admin_note']): ?>
                                        <br><strong>Reason:</strong> <?php echo htmlspecialchars($student['admin_note']); ?>
                                    <?php endif; ?>
                                </div>
                                <a href="payment.php" class="btn btn-outline-danger">Re-upload Payment Receipt</a>
                            <?php else: ?>
                                <p class="text-muted mb-3">No payment record found yet.</p>
                                <?php if($student['app_status'] != 'registered'): ?>
                                <a href="payment.php" class="btn btn-lmui-gold text-dark fw-bold">Make Payment</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Pending Admission Message -->
                    <?php if ($student['app_status'] == 'submitted'): ?>
                     <div class="card border-0 shadow-sm bg-light-yellow">
                        <div class="card-body p-5 text-center">
                            <i class="bi bi-hourglass-split text-warning fs-1 mb-3"></i>
                            <h4 class="fw-bold text-dark">Verification Pending...</h4>
                            <p class="text-muted mb-0 lead">Your application is currently being verified by the administration.</p>
                            <p class="small text-muted mt-2">Once approved, your Student Portal (with ID card and course details) will be activated here.</p>
                        </div>
                    </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
