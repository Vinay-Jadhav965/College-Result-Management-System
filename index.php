<?php
require_once 'includes/db.php';

$message = '';
$message_type = '';

// Handle result search
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    $roll_number = sanitize_input($_POST['roll_number']);
    
    if (empty($roll_number)) {
        $message = "Please enter a roll number";
        $message_type = "danger";
    } else {
        // Get student details
        $student_sql = "SELECT * FROM students WHERE roll_number = ?";
        $student_stmt = $conn->prepare($student_sql);
        $student_stmt->bind_param("s", $roll_number);
        $student_stmt->execute();
        $student_result = $student_stmt->get_result();
        
        if ($student_result->num_rows == 0) {
            $message = "Student not found with roll number: " . $roll_number;
            $message_type = "danger";
        } else {
            $student = $student_result->fetch_assoc();
            
            // Get student results
            $results_sql = "SELECT r.marks_obtained, r.grade, r.status, r.exam_date,
                           s.subject_name, s.subject_code, s.max_marks
                           FROM results r
                           JOIN subjects s ON r.subject_id = s.id
                           WHERE r.student_id = ?
                           ORDER BY s.subject_name";
            $results_stmt = $conn->prepare($results_sql);
            $results_stmt->bind_param("i", $student['id']);
            $results_stmt->execute();
            $results = $results_stmt->get_result();
            
            if ($results->num_rows == 0) {
                $message = "No results found for this student";
                $message_type = "warning";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Result Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .search-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            margin: 50px auto;
        }
        .result-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin: 20px auto;
            max-width: 1000px;
        }
        .header-section {
            text-align: center;
            margin-bottom: 40px;
        }
        .header-section h1 {
            color: white;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .header-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
        }
        .search-box {
            position: relative;
        }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            z-index: 10;
        }
        .search-input {
            padding-left: 50px;
            border-radius: 50px;
            border: 2px solid #e0e0e0;
            height: 60px;
            font-size: 18px;
            transition: all 0.3s;
        }
        .search-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-search {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.3s;
            height: 60px;
        }
        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .student-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #667eea;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .student-info {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .result-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .grade-badge {
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
        }
        .grade-a-plus { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .grade-a { background: linear-gradient(135deg, #28a745, #20c997); color: white; }
        .grade-b { background: linear-gradient(135deg, #17a2b8, #138496); color: white; }
        .grade-c { background: linear-gradient(135deg, #ffc107, #e0a800); color: white; }
        .grade-d { background: linear-gradient(135deg, #fd7e14, #dc6502); color: white; }
        .grade-e { background: linear-gradient(135deg, #6f42c1, #5a32a3); color: white; }
        .grade-f { background: linear-gradient(135deg, #dc3545, #c82333); color: white; }
        .status-pass { background: linear-gradient(135deg, #28a745, #20c997); }
        .status-fail { background: linear-gradient(135deg, #dc3545, #fd7e14); }
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .admin-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            z-index: 1000;
        }
        .admin-link:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.3);
        }
        .print-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }
        @media print {
            body { background: white; }
            .search-container, .admin-link, .print-btn, .btn-search { display: none; }
            .result-container { box-shadow: none; margin: 0; padding: 20px; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-section">
        <i class="fas fa-graduation-cap fa-4x mb-3 text-white"></i>
        <h1>College Result Management System</h1>
        <p>Enter your roll number to view your academic results</p>
    </div>

    <!-- Search Section -->
    <div class="search-container">
        <form method="POST" action="">
            <div class="search-box mb-3">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="form-control search-input" name="roll_number" 
                       placeholder="Enter your roll number..." 
                       value="<?php echo isset($_POST['roll_number']) ? htmlspecialchars($_POST['roll_number']) : ''; ?>"
                       required>
            </div>
            <button type="submit" name="search" class="btn btn-primary btn-search w-100">
                <i class="fas fa-search me-2"></i>Search Results
            </button>
        </form>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show mt-3" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Results Section -->
    <?php if (isset($student) && isset($results) && $results->num_rows > 0): ?>
        <div class="result-container">
            <!-- Student Information -->
            <div class="student-info">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        <?php if ($student['photo']): ?>
                            <img src="uploads/<?php echo $student['photo']; ?>" alt="Student Photo" class="student-photo">
                        <?php else: ?>
                            <i class="fas fa-user fa-5x text-muted"></i>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <h3><?php echo $student['name']; ?></h3>
                        <p class="mb-1"><strong>Father's Name:</strong> <?php echo $student['father_name']; ?></p>
                        <p class="mb-1"><strong>Roll Number:</strong> <?php echo $student['roll_number']; ?></p>
                        <p class="mb-1"><strong>Branch:</strong> <?php echo $student['branch']; ?></p>
                        <p class="mb-1"><strong>Semester:</strong> <?php echo $student['semester']; ?></p>
                        <p class="mb-0"><strong>Email:</strong> <?php echo $student['email']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="result-table">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Subject Name</th>
                                <th>Subject Code</th>
                                <th>Max Marks</th>
                                <th>Marks Obtained</th>
                                <th>Grade</th>
                                <th>Status</th>
                                <th>Exam Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_marks = 0;
                            $total_max_marks = 0;
                            $pass_count = 0;
                            $fail_count = 0;
                            
                            while ($result = $results->fetch_assoc()): 
                                $total_marks += $result['marks_obtained'];
                                $total_max_marks += $result['max_marks'];
                                if ($result['status'] == 'Pass') $pass_count++;
                                else $fail_count++;
                            ?>
                                <tr>
                                    <td><?php echo $result['subject_name']; ?></td>
                                    <td><code><?php echo $result['subject_code']; ?></code></td>
                                    <td><?php echo $result['max_marks']; ?></td>
                                    <td><strong><?php echo $result['marks_obtained']; ?></strong></td>
                                    <td>
                                        <span class="badge grade-<?php echo strtolower(str_replace('+', '-plus', $result['grade'])); ?> grade-badge">
                                            <?php echo $result['grade']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $result['status'] == 'Pass' ? 'status-pass' : 'status-fail'; ?> text-white grade-badge">
                                            <?php echo $result['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($result['exam_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary -->
            <div class="summary-card mt-4">
                <div class="row">
                    <div class="col-md-3">
                        <h5>Total Marks</h5>
                        <h3><?php echo $total_marks; ?>/<?php echo $total_max_marks; ?></h3>
                    </div>
                    <div class="col-md-3">
                        <h5>Percentage</h5>
                        <h3><?php echo round(($total_marks / $total_max_marks) * 100, 2); ?>%</h3>
                    </div>
                    <div class="col-md-3">
                        <h5>Overall Grade</h5>
                        <h3><?php echo calculateGrade(round(($total_marks / $total_max_marks) * 100, 2)); ?></h3>
                    </div>
                    <div class="col-md-3">
                        <h5>Final Status</h5>
                        <h3>
                            <span class="badge <?php echo $fail_count == 0 ? 'status-pass' : 'status-fail'; ?> text-white p-2">
                                <?php echo $fail_count == 0 ? 'PASS' : 'FAIL'; ?>
                            </span>
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Print Button -->
            <div class="text-center mt-4">
                <button onclick="window.print()" class="btn print-btn">
                    <i class="fas fa-print me-2"></i>Print Result
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Admin Link -->
    <a href="admin/login.php" class="admin-link">
        <i class="fas fa-user-shield me-2"></i>Admin Panel
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
