<?php
require_once '../includes/db.php';
requireAdminLogin();

// Handle CRUD operations
$message = '';
$message_type = '';

// Add Result
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $student_id = sanitize_input($_POST['student_id']);
    $subject_id = sanitize_input($_POST['subject_id']);
    $marks_obtained = sanitize_input($_POST['marks_obtained']);
    $exam_date = sanitize_input($_POST['exam_date']);
    
    // Get subject max marks
    $subject = $conn->query("SELECT max_marks FROM subjects WHERE id = $subject_id")->fetch_assoc();
    $max_marks = $subject['max_marks'];
    
    // Calculate grade and status
    $grade = calculateGrade($marks_obtained);
    $status = calculateStatus($marks_obtained);
    
    // Check if result already exists
    $check_existing = $conn->query("SELECT id FROM results WHERE student_id = $student_id AND subject_id = $subject_id");
    
    if ($check_existing->num_rows > 0) {
        $message = "Result already exists for this student and subject combination.";
        $message_type = "danger";
    } else {
        $sql = "INSERT INTO results (student_id, subject_id, marks_obtained, grade, status, exam_date) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissss", $student_id, $subject_id, $marks_obtained, $grade, $status, $exam_date);
        
        if ($stmt->execute()) {
            $message = "Result added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding result: " . $conn->error;
            $message_type = "danger";
        }
    }
}

// Edit Result
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = sanitize_input($_POST['id']);
    $student_id = sanitize_input($_POST['student_id']);
    $subject_id = sanitize_input($_POST['subject_id']);
    $marks_obtained = sanitize_input($_POST['marks_obtained']);
    $exam_date = sanitize_input($_POST['exam_date']);
    
    // Get subject max marks
    $subject = $conn->query("SELECT max_marks FROM subjects WHERE id = $subject_id")->fetch_assoc();
    $max_marks = $subject['max_marks'];
    
    // Calculate grade and status
    $grade = calculateGrade($marks_obtained);
    $status = calculateStatus($marks_obtained);
    
    $sql = "UPDATE results SET student_id=?, subject_id=?, marks_obtained=?, grade=?, status=?, exam_date=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissssi", $student_id, $subject_id, $marks_obtained, $grade, $status, $exam_date, $id);
    
    if ($stmt->execute()) {
        $message = "Result updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating result: " . $conn->error;
        $message_type = "danger";
    }
}

// Delete Result
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = sanitize_input($_GET['delete']);
    
    $sql = "DELETE FROM results WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Result deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting result: " . $conn->error;
        $message_type = "danger";
    }
}

// Get result for editing
$edit_result = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $id = sanitize_input($_GET['edit']);
    $result = $conn->query("SELECT * FROM results WHERE id = $id");
    $edit_result = $result->fetch_assoc();
}

// Get dropdown data
$students = $conn->query("SELECT id, roll_number, name, branch, semester FROM students ORDER BY name");
$subjects = $conn->query("SELECT id, subject_name, subject_code, branch, semester FROM subjects ORDER BY branch, semester, subject_name");

// Get all results with student and subject details
$results = $conn->query("
    SELECT r.id, r.marks_obtained, r.grade, r.status, r.exam_date, r.created_at,
           s.name as student_name, s.roll_number, s.branch as student_branch, s.semester as student_semester,
           sub.subject_name, sub.subject_code
    FROM results r
    JOIN students s ON r.student_id = s.id
    JOIN subjects sub ON r.subject_id = sub.id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results Management - College Result Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .header-nav {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .grade-badge {
            font-size: 14px;
            padding: 6px 12px;
        }
        .status-pass {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        .status-fail {
            background: linear-gradient(135deg, #dc3545, #fd7e14);
        }
        .marks-cell {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-graduation-cap fa-3x mb-2"></i>
                        <h5>Admin Panel</h5>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="students.php">
                                <i class="fas fa-users me-2"></i>Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="subjects.php">
                                <i class="fas fa-book me-2"></i>Subjects
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="results.php">
                                <i class="fas fa-chart-bar me-2"></i>Results
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 header-nav">
                    <h1 class="h2">Results Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#resultModal">
                            <i class="fas fa-plus me-2"></i>Add Result
                        </button>
                    </div>
                </div>

                <!-- Messages -->
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Results Table -->
                <div class="form-section">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Roll Number</th>
                                    <th>Subject</th>
                                    <th>Marks</th>
                                    <th>Grade</th>
                                    <th>Status</th>
                                    <th>Exam Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($results->num_rows > 0): ?>
                                    <?php while ($result = $results->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $result['student_name']; ?></td>
                                            <td><?php echo $result['roll_number']; ?></td>
                                            <td><?php echo $result['subject_name']; ?></td>
                                            <td class="marks-cell"><?php echo $result['marks_obtained']; ?></td>
                                            <td>
                                                <span class="badge bg-primary grade-badge">
                                                    <?php echo $result['grade']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $result['status'] == 'Pass' ? 'status-pass' : 'status-fail'; ?> text-white grade-badge">
                                                    <?php echo $result['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d M Y', strtotime($result['exam_date'])); ?></td>
                                            <td>
                                                <a href="results.php?edit=<?php echo $result['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="results.php?delete=<?php echo $result['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this result?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No results found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Result Modal -->
    <div class="modal fade" id="resultModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $edit_result ? 'Edit Result' : 'Add Result'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="results.php">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $edit_result ? 'edit' : 'add'; ?>">
                        <?php if ($edit_result): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_result['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student</label>
                                <select class="form-control" name="student_id" id="studentSelect" required>
                                    <option value="">Select Student</option>
                                    <?php while ($student = $students->fetch_assoc()): ?>
                                        <option value="<?php echo $student['id']; ?>" 
                                                data-branch="<?php echo $student['branch']; ?>"
                                                data-semester="<?php echo $student['semester']; ?>"
                                                <?php echo ($edit_result['student_id'] ?? '') == $student['id'] ? 'selected' : ''; ?>>
                                            <?php echo $student['name']; ?> (<?php echo $student['roll_number']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subject</label>
                                <select class="form-control" name="subject_id" id="subjectSelect" required>
                                    <option value="">Select Subject</option>
                                    <?php 
                                    // Reset pointer for subjects
                                    $subjects->data_seek(0);
                                    while ($subject = $subjects->fetch_assoc()): ?>
                                        <option value="<?php echo $subject['id']; ?>" 
                                                data-branch="<?php echo $subject['branch']; ?>"
                                                data-semester="<?php echo $subject['semester']; ?>"
                                                data-max-marks="<?php echo $subject['max_marks']; ?>"
                                                <?php echo ($edit_result['subject_id'] ?? '') == $subject['id'] ? 'selected' : ''; ?>>
                                            <?php echo $subject['subject_name']; ?> (<?php echo $subject['branch']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Marks Obtained</label>
                                <input type="number" class="form-control" name="marks_obtained" id="marksInput"
                                       value="<?php echo $edit_result['marks_obtained'] ?? ''; ?>" min="0" required>
                                <small class="text-muted" id="maxMarksInfo">Max marks: 100</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exam Date</label>
                                <input type="date" class="form-control" name="exam_date" 
                                       value="<?php echo $edit_result['exam_date'] ?? date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grade (Auto-calculated)</label>
                                <input type="text" class="form-control" id="gradeDisplay" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status (Auto-calculated)</label>
                                <input type="text" class="form-control" id="statusDisplay" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_result ? 'Update' : 'Add'; ?> Result
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-calculate grade and status
        document.getElementById('marksInput').addEventListener('input', function() {
            const marks = parseInt(this.value);
            const maxMarks = parseInt(document.getElementById('subjectSelect').selectedOptions[0].dataset.maxMarks || 100);
            
            if (marks >= 0 && marks <= maxMarks) {
                let grade, status;
                
                if (marks >= (maxMarks * 0.9)) grade = "A+";
                else if (marks >= (maxMarks * 0.8)) grade = "A";
                else if (marks >= (maxMarks * 0.7)) grade = "B";
                else if (marks >= (maxMarks * 0.6)) grade = "C";
                else if (marks >= (maxMarks * 0.5)) grade = "D";
                else if (marks >= (maxMarks * 0.4)) grade = "E";
                else grade = "F";
                
                status = (marks >= (maxMarks * 0.4)) ? "Pass" : "Fail";
                
                document.getElementById('gradeDisplay').value = grade;
                document.getElementById('statusDisplay').value = status;
            }
        });

        // Update max marks info when subject changes
        document.getElementById('subjectSelect').addEventListener('change', function() {
            const maxMarks = this.selectedOptions[0].dataset.maxMarks || 100;
            document.getElementById('maxMarksInfo').textContent = 'Max marks: ' + maxMarks;
            document.getElementById('marksInput').max = maxMarks;
            
            // Recalculate grade and status
            const event = new Event('input');
            document.getElementById('marksInput').dispatchEvent(event);
        });

        // Initialize grade and status display
        <?php if ($edit_result): ?>
            document.getElementById('gradeDisplay').value = '<?php echo $edit_result['grade']; ?>';
            document.getElementById('statusDisplay').value = '<?php echo $edit_result['status']; ?>';
        <?php endif; ?>
    </script>
    
    <?php if ($edit_result): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var resultModal = new bootstrap.Modal(document.getElementById('resultModal'));
                resultModal.show();
            });
        </script>
    <?php endif; ?>
</body>
</html>
