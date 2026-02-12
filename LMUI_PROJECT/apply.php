<?php
// index.php - The Official Digital Application Form
session_start();
require_once 'db.php';

// Access Control
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle Traditional Post (Backup)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_continue'])) {
    // In a real app, we might do final validation here.
    // Since we use Auto-Save, we just acknowledge and redirect.
    header("Location: payment.php");
    exit();
}

$student = [];
if (isset($_SESSION['student_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMUI - Official Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <!-- Official Header -->
    <header class="bg-white border-bottom py-3 mb-4 shadow-sm">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <!-- Logo Placeholder -->
                <div class="bg-lmui-blue text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; font-weight: bold;">LMUI</div>
                <div>
                    <h5 class="m-0 text-lmui-blue fw-bold">LANDMARK METROPOLITAN UNIVERSITY</h5>
                    <small class="text-muted text-uppercase letter-spacing-1">Office of the Registrar</small>
                </div>
            </div>
            <div class="text-end d-none d-md-block">
                <span class="badge bg-lmui-gold text-dark">ADMISSION 2026/2027</span>
            </div>
        </div>
    </header>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <!-- Progress Indicator -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                             <span class="fw-bold text-lmui-blue">SECTION A: STUDENT BIODATA</span>
                             <span id="save-status" class="small fw-bold text-muted transition-opacity" style="opacity: 0;">Saving...</span>
                        </div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-lmui-blue" role="progressbar" style="width: 30%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Main Form -->
                <form id="appForm" method="POST" action="">
                    
                    <!-- 1. Identity -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-person-lines-fill me-2"></i> I. Identity & Demographics
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="row g-3 mb-3 pb-3 border-bottom">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">WhatsApp Number (Login ID) <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control fw-bold bg-light" id="phone" name="phone" placeholder="e.g. 6XXXXXXXX" required value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
                                    <div class="form-text">Your application progress is linked to this number.</div>
                                </div>
                                <div class="col-md-6">
                                     <label for="email" class="form-label">Email Address</label>
                                     <input type="email" class="form-control" id="email" name="email" placeholder="student@example.com" value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-12">
                                    <label for="full_name" class="form-label">Name of Student (CAPITAL LETTERS)</label>
                                    <input type="text" class="form-control text-uppercase" id="full_name" name="full_name" placeholder="SURNAME FIRSTNAME OTHER NAMES" value="<?php echo htmlspecialchars($student['full_name'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($student['dob'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="place_of_birth" class="form-label">Place of Birth</label>
                                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" value="<?php echo htmlspecialchars($student['place_of_birth'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="sex" class="form-label">Sex</label>
                                    <select class="form-select" id="sex" name="sex">
                                        <option value="" disabled <?php echo empty($student['sex']) ? 'selected' : ''; ?>>Select...</option>
                                        <option value="Male" <?php echo ($student['sex'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo ($student['sex'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label d-block">Religion</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="religion" id="rel_christian" value="Christian">
                                        <label class="form-check-label" for="rel_christian">Christian</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="religion" id="rel_muslim" value="Muslim">
                                        <label class="form-check-label" for="rel_muslim">Muslim</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="religion" id="rel_other" value="Other">
                                        <label class="form-check-label" for="rel_other">Other</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Origin & Residence -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-geo-alt-fill me-2"></i> II. Origin & Residence
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="address" class="form-label">Residential Address</label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="Quarter, City" value="<?php echo htmlspecialchars($student['address'] ?? ''); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="region_origin" class="form-label">Region of Origin</label>
                                    <select class="form-select" id="region_origin" name="region_origin">
                                        <option value="" disabled <?php echo empty($student['region_origin']) ? 'selected' : ''; ?>>Select...</option>
                                        <option value="North West" <?php echo ($student['region_origin'] ?? '') == 'North West' ? 'selected' : ''; ?>>North West</option>
                                        <option value="South West" <?php echo ($student['region_origin'] ?? '') == 'South West' ? 'selected' : ''; ?>>South West</option>
                                        <option value="Littoral" <?php echo ($student['region_origin'] ?? '') == 'Littoral' ? 'selected' : ''; ?>>Littoral</option>
                                        <option value="Centre" <?php echo ($student['region_origin'] ?? '') == 'Centre' ? 'selected' : ''; ?>>Centre</option>
                                        <option value="West" <?php echo ($student['region_origin'] ?? '') == 'West' ? 'selected' : ''; ?>>West</option>
                                        <option value="Other" <?php echo ($student['region_origin'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="division_origin" class="form-label">Division</label>
                                    <input type="text" class="form-control" id="division_origin" name="division_origin" value="<?php echo htmlspecialchars($student['division_origin'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Academic Interest -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-mortarboard-fill me-2"></i> III. Academic Program
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3 mb-3 border-bottom pb-3">
                                <div class="col-md-4">
                                    <label for="program_type" class="form-label">Program Cycle</label>
                                    <select class="form-select" id="program_type" name="program_type">
                                        <option value="HND" <?php echo ($student['program_type'] ?? '') == 'HND' ? 'selected' : ''; ?>>HND (2 Years)</option>
                                        <option value="Degree" <?php echo ($student['program_type'] ?? '') == 'Degree' ? 'selected' : ''; ?>>Bachelor's Degree (3 Years)</option>
                                        <option value="TopUp" <?php echo ($student['program_type'] ?? '') == 'TopUp' ? 'selected' : ''; ?>>1 Year Top-Up</option>
                                        <option value="Master" <?php echo ($student['program_type'] ?? '') == 'Master' ? 'selected' : ''; ?>>Master's Degree / MBA</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="academic_year" class="form-label">Academic Year</label>
                                    <input type="text" class="form-control" id="academic_year" name="academic_year" value="2025/2026" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label for="faculty" class="form-label">School / Faculty</label>
                                    <select class="form-select" id="faculty" name="faculty">
                                        <option value="" disabled <?php echo empty($student['faculty']) ? 'selected' : ''; ?>>Select Faculty...</option>
                                        <option value="Engineering" <?php echo ($student['faculty'] ?? '') == 'Engineering' ? 'selected' : ''; ?>>Engineering & Technology</option>
                                        <option value="Business" <?php echo ($student['faculty'] ?? '') == 'Business' ? 'selected' : ''; ?>>Business & Management</option>
                                        <option value="Health" <?php echo ($student['faculty'] ?? '') == 'Health' ? 'selected' : ''; ?>>Medical & Biomedical</option>
                                        <option value="Agriculture" <?php echo ($student['faculty'] ?? '') == 'Agriculture' ? 'selected' : ''; ?>>Agriculture & Food Tech</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="specialty_first" class="form-label">First Choice Specialty</label>
                                    <input type="text" class="form-control" id="specialty_first" name="specialty_first" placeholder="e.g. Software Engineering" value="<?php echo htmlspecialchars($student['specialty_first'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="specialty_second" class="form-label">Second Choice Specialty</label>
                                    <input type="text" class="form-control" id="specialty_second" name="specialty_second" placeholder="(Optional)" value="<?php echo htmlspecialchars($student['specialty_second'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Family Background -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-people-fill me-2"></i> IV. Family / Guardian Information
                        </div>
                        <div class="card-body p-4">
                            <h6 class="text-muted fw-bold mb-3 small">FATHER'S INFORMATION</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="father_name" class="form-label">Father's Name</label>
                                    <input type="text" class="form-control" id="father_name" name="father_name" value="<?php echo htmlspecialchars($student['father_name'] ?? ''); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="father_phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="father_phone" name="father_phone" value="<?php echo htmlspecialchars($student['father_phone'] ?? ''); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="father_nationality" class="form-label">Nationality</label>
                                    <input type="text" class="form-control" id="father_nationality" name="father_nationality" value="<?php echo htmlspecialchars($student['father_nationality'] ?? ''); ?>">
                                </div>
                            </div>

                            <hr>

                            <h6 class="text-muted fw-bold mb-3 small">MOTHER'S INFORMATION</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="mother_name" class="form-label">Mother's Name</label>
                                    <input type="text" class="form-control" id="mother_name" name="mother_name" value="<?php echo htmlspecialchars($student['mother_name'] ?? ''); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="mother_phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="mother_phone" name="mother_phone" value="<?php echo htmlspecialchars($student['mother_phone'] ?? ''); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="mother_nationality" class="form-label">Nationality</label>
                                    <input type="text" class="form-control" id="mother_nationality" name="mother_nationality" value="<?php echo htmlspecialchars($student['mother_nationality'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Declaration -->
                    <div class="card mb-4 bg-light">
                        <div class="card-body p-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="declaration" required>
                                <label class="form-check-label small" for="declaration">
                                    I certify that to the best of my knowledge all documentation and information submitted is true, accurate, and complete. I agree to abide by the student code of conduct.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid justify-content-center">
                        <button type="submit" name="save_continue" class="btn btn-lmui-gold btn-lg shadow px-5 py-3">
                             PROCEED TO PAYMENT <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Floating WhatsApp Support Button -->
    <a href="https://wa.me/2376XXXXXXXX?text=Hello%20LMUI,%20I%20need%20help%20with%20registration." target="_blank" class="btn btn-success rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; z-index: 1000;" title="Get Instant Help">
        <i class="bi bi-whatsapp fs-2"></i>
    </a>

    <script src="assets/js/main.js"></script>
</body>
</html>
