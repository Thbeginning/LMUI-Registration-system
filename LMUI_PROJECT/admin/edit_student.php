<?php
// admin/edit_student.php
session_start();
require_once '../db.php';

// Check Admin
// if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') { die("Access Denied"); }

$id = $_GET['id'] ?? null;
if (!$id) { die("Invalid ID"); }

// Handle Update
if (isset($_POST['update_student'])) {
    try {
        $sql = "UPDATE students SET 
                full_name = ?, phone = ?, dob = ?, sex = ?, 
                address = ?, region_origin = ?, division_origin = ?,
                program_type = ?, faculty = ?, specialty_first = ?, specialty_second = ?,
                father_name = ?, mother_name = ?
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['full_name'], $_POST['phone'], $_POST['dob'], $_POST['sex'],
            $_POST['address'], $_POST['region_origin'], $_POST['division_origin'],
            $_POST['program_type'], $_POST['faculty'], $_POST['specialty_first'], $_POST['specialty_second'],
            $_POST['father_name'], $_POST['mother_name'],
            $id
        ]);
        
        header("Location: dashboard.php?success=Student updated successfully");
        exit();
    } catch (PDOException $e) {
        $error = "Error updating: " . $e->getMessage();
    }
}

// Fetch Student
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) { die("Student not found"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student - LMUI Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Student Record: <?php echo htmlspecialchars($student['full_name']); ?></h5>
                    <a href="dashboard.php" class="btn btn-light btn-sm text-primary fw-bold">Back to Dashboard</a>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <!-- Helper: Hidden ID -->
                            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

                            <div class="col-12"><h6 class="text-muted border-bottom pb-2">Identity & Base Info</h6></div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone (WhatsApp)</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" value="<?php echo $student['dob']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sex</label>
                                <select class="form-select" name="sex">
                                    <option value="Male" <?php echo $student['sex'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $student['sex'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>

                            <div class="col-12"><h6 class="text-muted border-bottom pb-2 mt-3">Location Origin</h6></div>
                            <div class="col-md-4">
                                <label class="form-label">Region</label>
                                <input type="text" class="form-control" name="region_origin" value="<?php echo htmlspecialchars($student['region_origin']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Division</label>
                                <input type="text" class="form-control" name="division_origin" value="<?php echo htmlspecialchars($student['division_origin']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($student['address']); ?>">
                            </div>

                            <div class="col-12"><h6 class="text-muted border-bottom pb-2 mt-3">Academic Choices</h6></div>
                            <div class="col-md-4">
                                <label class="form-label">Program</label>
                                <select class="form-select" name="program_type">
                                    <option value="HND" <?php echo $student['program_type'] == 'HND' ? 'selected' : ''; ?>>HND</option>
                                    <option value="Degree" <?php echo $student['program_type'] == 'Degree' ? 'selected' : ''; ?>>Degree</option>
                                    <option value="TopUp" <?php echo $student['program_type'] == 'TopUp' ? 'selected' : ''; ?>>TopUp</option>
                                    <option value="Master" <?php echo $student['program_type'] == 'Master' ? 'selected' : ''; ?>>Master</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Faculty</label>
                                <input type="text" class="form-control" name="faculty" value="<?php echo htmlspecialchars($student['faculty']); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Specialty 1</label>
                                <input type="text" class="form-control" name="specialty_first" value="<?php echo htmlspecialchars($student['specialty_first']); ?>">
                            </div>
                             <div class="col-md-4">
                                <label class="form-label">Specialty 2</label>
                                <input type="text" class="form-control" name="specialty_second" value="<?php echo htmlspecialchars($student['specialty_second']); ?>">
                            </div>

                            <div class="col-12"><h6 class="text-muted border-bottom pb-2 mt-3">Family</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Father's Name</label>
                                <input type="text" class="form-control" name="father_name" value="<?php echo htmlspecialchars($student['father_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mother's Name</label>
                                <input type="text" class="form-control" name="mother_name" value="<?php echo htmlspecialchars($student['mother_name']); ?>">
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" name="update_student" class="btn btn-primary px-5 btn-lg">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
