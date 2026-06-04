<?php
require_once '../includes/db.php';
requireAdminLogin();

// Handle CRUD operations
$message = '';
$message_type = '';

// Add Subject
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $subject_name = sanitize_input($_POST['subject_name']);
    $subject_code = sanitize_input($_POST['subject_code']);
    $branch = sanitize_input($_POST['branch']);
    $semester = sanitize_input($_POST['semester']);
    $max_marks = sanitize_input($_POST['max_marks']);
    
    $sql = "INSERT INTO subjects (subject_name, subject_code, branch, semester, max_marks) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $subject_name, $subject_code, $branch, $semester, $max_marks);
    
    if ($stmt->execute()) {
        $message = "Subject added successfully!";
        $message_type = "success";
    } else {
        $message = "Error adding subject: " . $conn->error;
        $message_type = "danger";
    }
}

// Edit Subject
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = sanitize_input($_POST['id']);
    $subject_name = sanitize_input($_POST['subject_name']);
    $subject_code = sanitize_input($_POST['subject_code']);
    $branch = sanitize_input($_POST['branch']);
    $semester = sanitize_input($_POST['semester']);
    $max_marks = sanitize_input($_POST['max_marks']);
    
    $sql = "UPDATE subjects SET subject_name=?, subject_code=?, branch=?, semester=?, max_marks=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiii", $subject_name, $subject_code, $branch, $semester, $max_marks, $id);
    
    if ($stmt->execute()) {
        $message = "Subject updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating subject: " . $conn->error;
        $message_type = "danger";
    }
}

// Delete Subject
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = sanitize_input($_GET['delete']);
    
    // Check if subject has results
    $check_results = $conn->query("SELECT COUNT(*) as count FROM results WHERE subject_id = $id")->fetch_assoc()['count'];
    
    if ($check_results > 0) {
        $message = "Cannot delete subject. It has associated results.";
        $message_type = "danger";
    } else {
        $sql = "DELETE FROM subjects WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $message = "Subject deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Error deleting subject: " . $conn->error;
            $message_type = "danger";
        }
    }
}

// Get subject for editing
$edit_subject = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $id = sanitize_input($_GET['edit']);
    $result = $conn->query("SELECT * FROM subjects WHERE id = $id");
    $edit_subject = $result->fetch_assoc();
}

// Get all subjects
$subjects = $conn->query("SELECT * FROM subjects ORDER BY branch, semester, subject_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects Management - College Result Management System</title>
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
        .branch-badge {
            font-size: 12px;
            padding: 4px 8px;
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
                            <a class="nav-link active" href="subjects.php">
                                <i class="fas fa-book me-2"></i>Subjects
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="results.php">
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
                    <h1 class="h2">Subjects Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">
                            <i class="fas fa-plus me-2"></i>Add Subject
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

                <!-- Subjects Table -->
                <div class="form-section">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject Name</th>
                                    <th>Subject Code</th>
                                    <th>Branch</th>
                                    <th>Semester</th>
                                    <th>Max Marks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($subjects->num_rows > 0): ?>
                                    <?php while ($subject = $subjects->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $subject['subject_name']; ?></td>
                                            <td><code><?php echo $subject['subject_code']; ?></code></td>
                                            <td>
                                                <span class="badge bg-primary branch-badge">
                                                    <?php echo $subject['branch']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    Sem <?php echo $subject['semester']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo $subject['max_marks']; ?></td>
                                            <td>
                                                <a href="subjects.php?edit=<?php echo $subject['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="subjects.php?delete=<?php echo $subject['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this subject?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No subjects found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Subject Modal -->
    <div class="modal fade" id="subjectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $edit_subject ? 'Edit Subject' : 'Add Subject'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="subjects.php">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $edit_subject ? 'edit' : 'add'; ?>">
                        <?php if ($edit_subject): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_subject['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Subject Name</label>
                            <input type="text" class="form-control" name="subject_name" 
                                   value="<?php echo $edit_subject['subject_name'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Subject Code</label>
                            <input type="text" class="form-control" name="subject_code" 
                                   value="<?php echo $edit_subject['subject_code'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Branch</label>
                                <select class="form-control" name="branch" required>
                                    <option value="">Select Branch</option>
                                    <option value="Computer Science" <?php echo ($edit_subject['branch'] ?? '') == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                                    <option value="Information Technology" <?php echo ($edit_subject['branch'] ?? '') == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                                    <option value="Electronics" <?php echo ($edit_subject['branch'] ?? '') == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                                    <option value="Mechanical" <?php echo ($edit_subject['branch'] ?? '') == 'Mechanical' ? 'selected' : ''; ?>>Mechanical</option>
                                    <option value="Civil" <?php echo ($edit_subject['branch'] ?? '') == 'Civil' ? 'selected' : ''; ?>>Civil</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <select class="form-control" name="semester" required>
                                    <option value="">Select Semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($edit_subject['semester'] ?? '') == $i ? 'selected' : ''; ?>>
                                            Semester <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Max Marks</label>
                            <input type="number" class="form-control" name="max_marks" 
                                   value="<?php echo $edit_subject['max_marks'] ?? '100'; ?>" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_subject ? 'Update' : 'Add'; ?> Subject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if ($edit_subject): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var subjectModal = new bootstrap.Modal(document.getElementById('subjectModal'));
                subjectModal.show();
            });
        </script>
    <?php endif; ?>
</body>
</html>
