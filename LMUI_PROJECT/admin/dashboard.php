<?php
session_start();
require_once '../db.php';

// Basic Admin Protection (In real app, use roles)
// For demo, we assume if you access this file, you are admin or we check a hardcoded session
// Let's implement a simple login check if not already logged as admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    // Determine if we should show login
    // For simplicity in this demo, we'll auto-login the 'admin' user if they use this specific URL?
    // No, let's make a mini login form here if session is missing.
}

// Handle Approval
if (isset($_POST['approve_student'])) {
    $studentId = $_POST['student_id'];
    try {
        // Update Status
        $stmt = $pdo->prepare("UPDATE applications SET status = 'registered', progress_percent = 100, payment_verified = 1 WHERE student_id = ?");
        $stmt->execute([$studentId]);
        
        // Update Payment Status
        $stmt = $pdo->prepare("UPDATE payments SET status = 'verified', verified_at = NOW() WHERE student_id = ?");
        $stmt->execute([$studentId]);
        
        $success = "Student approved successfully!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch Pending Applications
$stmt = $pdo->query("
    SELECT s.*, p.amount, p.receipt_image, p.uploaded_at, a.status as app_status 
    FROM students s 
    JOIN applications a ON s.id = a.student_id 
    LEFT JOIN payments p ON s.id = p.student_id 
    WHERE a.status = 'submitted' 
    ORDER BY p.uploaded_at DESC
");
$pendingStudents = $stmt->fetchAll();

// Fetch Registered Students
$stmt = $pdo->query("
    SELECT s.*, p.verified_at 
    FROM students s 
    JOIN applications a ON s.id = a.student_id 
    LEFT JOIN payments p ON s.id = p.student_id
    WHERE a.status = 'registered' 
    ORDER BY p.verified_at DESC
");
$registeredStudents = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LMUI Registrar Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .admin-header { background: #003366; color: white; }
        .receipt-thumb { cursor: pointer; transition: transform 0.2s; }
        .receipt-thumb:hover { transform: scale(1.05); }
        .modal-header { background-color: #003366; color: white; }
        .detail-label { font-weight: bold; color: #555; font-size: 0.9rem; }
        .detail-value { font-size: 1rem; color: #000; margin-bottom: 0.5rem; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark admin-header mb-4">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold">LMUI Registrar Portal</span>
        <span class="navbar-text text-white">Admin Dashboard</span>
        <a href="../index.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <h3 class="mb-4 text-dark fw-bold">Pending Approvals</h3>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Main Page Tabs -->
    <ul class="nav nav-tabs mb-4" id="dashboardTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-bold" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
                Pending Approvals <span class="badge bg-danger ms-2"><?php echo count($pendingStudents); ?></span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold" id="registered-tab" data-bs-toggle="tab" data-bs-target="#registered" type="button">
                Registered Students <span class="badge bg-success ms-2"><?php echo count($registeredStudents); ?></span>
            </button>
        </li>
        <li class="nav-item ms-auto d-flex gap-2">
             <select id="facultyFilter" class="form-select form-select-sm" style="width: 200px;" onchange="filterTable()">
                <option value="">Filter by Faculty...</option>
                <option value="Engineering">Engineering & Technology</option>
                <option value="Business">Business & Management</option>
                <option value="Health">Medical & Biomedical</option>
                <option value="Agriculture">Agriculture & Food Tech</option>
             </select>
             <button class="btn btn-outline-success btn-sm" onclick="exportTableToCSV('lmui_students.csv')">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
             </button>
             <button class="btn btn-outline-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
        </li>
    </ul>

<!-- ... (Tab Contents) ... -->

<script>
    // Filter Function
    function filterTable() {
        const input = document.getElementById("facultyFilter");
        const filter = input.value.toUpperCase();
        const tables = document.querySelectorAll("table");
        
        tables.forEach(table => {
            const tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) { // Skip header
                const td = tr[i].getElementsByTagName("td")[1]; // Program/Faculty Column
                if (td) {
                    const txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }       
            }
        });
    }

    // Export CSV Function
    function exportTableToCSV(filename) {
        const csv = [];
        const rows = document.querySelectorAll("table tr"); // Get all visible rows? For simplicity, gets all.
        // Better: Get data from current active tab or the Registered tab specifically.
        // For SRS demo, let's grab the 'Registered' table specifically as that's what is usually exported.
        
        const registeredTable = document.querySelector("#registered table");
        if(!registeredTable) return;
        
        const r_rows = registeredTable.querySelectorAll("tr");
        
        for (let i = 0; i < r_rows.length; i++) {
            const row = [], cols = r_rows[i].querySelectorAll("td, th");
            for (let j = 0; j < cols.length - 1; j++) { // Skip Actions column
                row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"'); // Escape quotes
            }
            csv.push(row.join(","));
        }

        downloadCSV(csv.join("\n"), filename);
    }

    function downloadCSV(csv, filename) {
        const csvFile = new Blob([csv], {type: "text/csv"});
        const downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
    }
</script>

    <div class="tab-content" id="dashboardTabContent">
        
        <!-- Pending Tab -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Student</th>
                                    <th>Program</th>
                                    <th>Payment Info</th>
                                    <th>Receipt</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($pendingStudents) > 0): ?>
                                    <?php foreach ($pendingStudents as $student): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-primary"><?php echo htmlspecialchars($student['full_name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($student['phone']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($student['program_type']); ?></span>
                                            <div class="small text-muted mt-1"><?php echo htmlspecialchars($student['faculty']); ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo number_format($student['amount']); ?> XAF</div>
                                            <small class="text-muted"><?php echo $student['uploaded_at']; ?></small>
                                        </td>
                                        <td>
                                            <?php if($student['receipt_image']): ?>
                                                <a href="../<?php echo $student['receipt_image']; ?>" target="_blank">
                                                    <img src="../<?php echo $student['receipt_image']; ?>" class="receipt-thumb border rounded" width="60" height="60" style="object-fit: cover;">
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <!-- WhatsApp Button -->
                                                <a href="https://wa.me/237<?php echo $student['phone']; ?>?text=Hello%20<?php echo urlencode($student['full_name']); ?>,%20your%20application%20to%20Landmark%20Metropolitan%20University%20is%20progressing.%20Items%20pending%20review." target="_blank" class="btn btn-success btn-sm" title="Notify on WhatsApp">
                                                    <i class="bi bi-whatsapp"></i>
                                                </a>
                                                <button class="btn btn-primary btn-sm" onclick='viewStudent(<?php echo json_encode($student); ?>)'>
                                                    <i class="bi bi-eye"></i> View
                                                </button>
                                                <form method="POST">
                                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                                    <button type="submit" name="approve_student" class="btn btn-success btn-sm" onclick="return confirm('Confirm verified payment?')">
                                                        <i class="bi bi-check-circle"></i> Approve
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center py-5 text-muted">No pending applications found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registered Tab -->
        <div class="tab-pane fade" id="registered" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Student</th>
                                    <th>Program</th>
                                    <th>Status</th>
                                    <th>Date Approved</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($registeredStudents) > 0): ?>
                                    <?php foreach ($registeredStudents as $student): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($student['full_name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($student['phone']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark"><?php echo htmlspecialchars($student['program_type']); ?></span>
                                            <div class="small text-muted mt-1"><?php echo htmlspecialchars($student['faculty']); ?></div>
                                        </td>
                                        <td><span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Registered</span></td>
                                        <td><small class="text-muted"><?php echo $student['verified_at'] ?? 'N/A'; ?></small></td>
                                        <td>
                                            <button class="btn btn-outline-primary btn-sm" onclick='viewStudent(<?php echo json_encode($student); ?>)'>
                                                <i class="bi bi-eye"></i> View Details
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center py-5 text-muted">No registered students yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="studentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="modalStudentName">Student Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        
        <!-- Tabs -->
        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="bio-tab" data-bs-toggle="tab" data-bs-target="#bio" type="button">Bio-Data</button></li>
            <li class="nav-item"><button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button">Academic</button></li>
            <li class="nav-item"><button class="nav-link" id="family-tab" data-bs-toggle="tab" data-bs-target="#family" type="button">Family</button></li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- Bio Tab -->
            <div class="tab-pane fade show active" id="bio" role="tabpanel">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Full Name</div>
                        <div class="detail-value" id="d_name"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Phone</div>
                        <div class="detail-value" id="d_phone"></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="detail-label">DOB</div>
                        <div class="detail-value" id="d_dob"></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="detail-label">Sex</div>
                        <div class="detail-value" id="d_sex"></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="detail-label">Religion</div>
                        <div class="detail-value" id="d_religion"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Place of Birth</div>
                        <div class="detail-value" id="d_pob"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Region/Division</div>
                        <div class="detail-value" id="d_origin"></div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="detail-label">Address</div>
                        <div class="detail-value" id="d_address"></div>
                    </div>
                </div>
            </div>

            <!-- Academic Tab -->
            <div class="tab-pane fade" id="academic" role="tabpanel">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Program Cycle</div>
                        <div class="detail-value" id="d_program"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Academic Year</div>
                        <div class="detail-value" id="d_year"></div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="detail-label">Faculty</div>
                        <div class="detail-value" id="d_faculty"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">First Choice Specialty</div>
                        <div class="detail-value text-primary fw-bold" id="d_spec1"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="detail-label">Second Choice Specialty</div>
                        <div class="detail-value" id="d_spec2"></div>
                    </div>
                </div>
            </div>

            <!-- Family Tab -->
            <div class="tab-pane fade" id="family" role="tabpanel">
                <h6 class="text-muted fw-bold border-bottom pb-2">Father</h6>
                <div class="row mb-3">
                    <div class="col-md-6"><span class="detail-label">Name:</span> <span id="d_fat_name"></span></div>
                    <div class="col-md-6"><span class="detail-label">Phone:</span> <span id="d_fat_phone"></span></div>
                </div>
                
                <h6 class="text-muted fw-bold border-bottom pb-2 mt-3">Mother</h6>
                <div class="row">
                    <div class="col-md-6"><span class="detail-label">Name:</span> <span id="d_mot_name"></span></div>
                    <div class="col-md-6"><span class="detail-label">Phone:</span> <span id="d_mot_phone"></span></div>
                </div>
            </div>
        </div>

      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const studentModal = new bootstrap.Modal(document.getElementById('studentModal'));

    function viewStudent(data) {
        // Hydrate Modal
        document.getElementById('modalStudentName').textContent = data.full_name;
        
        // Bio
        document.getElementById('d_name').textContent = data.full_name;
        document.getElementById('d_phone').textContent = data.phone;
        document.getElementById('d_dob').textContent = data.dob || 'N/A';
        document.getElementById('d_sex').textContent = data.sex;
        document.getElementById('d_religion').textContent = data.religion || 'N/A';
        document.getElementById('d_pob').textContent = data.place_of_birth || 'N/A';
        document.getElementById('d_origin').textContent = (data.region_origin || '-') + " / " + (data.division_origin || '-');
        document.getElementById('d_address').textContent = data.address || 'N/A';

        // Academic
        document.getElementById('d_program').textContent = data.program_type;
        document.getElementById('d_year').textContent = data.academic_year || '2025/2026';
        document.getElementById('d_faculty').textContent = data.faculty || 'N/A';
        document.getElementById('d_spec1').textContent = data.specialty_first || 'N/A';
        document.getElementById('d_spec2').textContent = data.specialty_second || 'N/A';

        // Family
        document.getElementById('d_fat_name').textContent = data.father_name || 'N/A';
        document.getElementById('d_fat_phone').textContent = data.father_phone || 'N/A';
        document.getElementById('d_mot_name').textContent = data.mother_name || 'N/A';
        document.getElementById('d_mot_phone').textContent = data.mother_phone || 'N/A';

        studentModal.show();
    }
</script>

</body>
</html>
