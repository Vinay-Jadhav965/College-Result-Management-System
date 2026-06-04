<?php
require_once '../includes/db.php';
requireAdminLogin();

// Handle CRUD operations
$message = '';
$message_type = '';

// Add Student
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $roll_number = sanitize_input($_POST['roll_number']);
    $name = sanitize_input($_POST['name']);
    $father_name = sanitize_input($_POST['father_name']);
    $branch = sanitize_input($_POST['branch']);
    $semester = sanitize_input($_POST['semester']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    
    // Handle photo upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "../uploads/";
        $photo = time() . '_' . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
        } else {
            $photo = '';
        }
    }
    
    $sql = "INSERT INTO students (roll_number, name, father_name, branch, semester, email, phone, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisss", $roll_number, $name, $father_name, $branch, $semester, $email, $phone, $photo);
    
    if ($stmt->execute()) {
        $message = "Student added successfully!";
        $message_type = "success";
    } else {
        $message = "Error adding student: " . $conn->error;
        $message_type = "danger";
    }
}

// Edit Student
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = sanitize_input($_POST['id']);
    $roll_number = sanitize_input($_POST['roll_number']);
    $name = sanitize_input($_POST['name']);
    $father_name = sanitize_input($_POST['father_name']);
    $branch = sanitize_input($_POST['branch']);
    $semester = sanitize_input($_POST['semester']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    
    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "../uploads/";
        $photo = time() . '_' . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo;
        
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
            
            // Get old photo to delete
            $old_photo = $conn->query("SELECT photo FROM students WHERE id = $id")->fetch_assoc()['photo'];
            if ($old_photo && file_exists("../uploads/" . $old_photo)) {
                unlink("../uploads/" . $old_photo);
            }
            
            $sql = "UPDATE students SET roll_number=?, name=?, father_name=?, branch=?, semester=?, email=?, phone=?, photo=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssisssi", $roll_number, $name, $father_name, $branch, $semester, $email, $phone, $photo, $id);
        } else {
            $sql = "UPDATE students SET roll_number=?, name=?, father_name=?, branch=?, semester=?, email=?, phone=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssissi", $roll_number, $name, $father_name, $branch, $semester, $email, $phone, $id);
        }
    } else {
        $sql = "UPDATE students SET roll_number=?, name=?, father_name=?, branch=?, semester=?, email=?, phone=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssissi", $roll_number, $name, $father_name, $branch, $semester, $email, $phone, $id);
    }
    
    if ($stmt->execute()) {
        $message = "Student updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating student: " . $conn->error;
        $message_type = "danger";
    }
}

// Delete Student
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = sanitize_input($_GET['delete']);
    
    // Get photo to delete
    $photo = $conn->query("SELECT photo FROM students WHERE id = $id")->fetch_assoc()['photo'];
    
    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Delete photo file
        if ($photo && file_exists("../uploads/" . $photo)) {
            unlink("../uploads/" . $photo);
        }
        $message = "Student deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting student: " . $conn->error;
        $message_type = "danger";
    }
}

// Get student for editing
$edit_student = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $id = sanitize_input($_GET['edit']);
    $result = $conn->query("SELECT * FROM students WHERE id = $id");
    $edit_student = $result->fetch_assoc();
}

// Get all students
$students = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management - College Result Management System</title>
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
        .student-photo {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
                            <a class="nav-link active" href="students.php">
                                <i class="fas fa-users me-2"></i>Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="subjects.php">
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
                    <h1 class="h2">Students Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">
                            <i class="fas fa-plus me-2"></i>Add Student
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

                <!-- Students Table -->
                <div class="form-section">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Roll Number</th>
                                    <th>Name</th>
                                    <th>Father's Name</th>
                                    <th>Branch</th>
                                    <th>Semester</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($students->num_rows > 0): ?>
                                    <?php while ($student = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <?php if ($student['photo']): ?>
                                                    <img src="../uploads/<?php echo $student['photo']; ?>" alt="Photo" class="student-photo">
                                                <?php else: ?>
                                                    <i class="fas fa-user fa-2x text-muted"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $student['roll_number']; ?></td>
                                            <td><?php echo $student['name']; ?></td>
                                            <td><?php echo $student['father_name']; ?></td>
                                            <td><?php echo $student['branch']; ?></td>
                                            <td><?php echo $student['semester']; ?></td>
                                            <td><?php echo $student['email']; ?></td>
                                            <td><?php echo $student['phone']; ?></td>
                                            <td>
                                                <a href="students.php?edit=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="students.php?delete=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this student?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No students found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Student Modal -->
    <div class="modal fade" id="studentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $edit_student ? 'Edit Student' : 'Add Student'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="students.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $edit_student ? 'edit' : 'add'; ?>">
                        <?php if ($edit_student): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_student['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Roll Number</label>
                                <input type="text" class="form-control" name="roll_number" 
                                       value="<?php echo $edit_student['roll_number'] ?? ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" 
                                       value="<?php echo $edit_student['name'] ?? ''; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Father's Name</label>
                                <input type="text" class="form-control" name="father_name" 
                                       value="<?php echo $edit_student['father_name'] ?? ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Branch</label>
                                <select class="form-control" name="branch" required>
                                    <option value="">Select Branch</option>
                                    <option value="Computer Science" <?php echo ($edit_student['branch'] ?? '') == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                                    <option value="Information Technology" <?php echo ($edit_student['branch'] ?? '') == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                                    <option value="Electronics" <?php echo ($edit_student['branch'] ?? '') == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                                    <option value="Mechanical" <?php echo ($edit_student['branch'] ?? '') == 'Mechanical' ? 'selected' : ''; ?>>Mechanical</option>
                                    <option value="Civil" <?php echo ($edit_student['branch'] ?? '') == 'Civil' ? 'selected' : ''; ?>>Civil</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <select class="form-control" name="semester" required>
                                    <option value="">Select Semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($edit_student['semester'] ?? '') == $i ? 'selected' : ''; ?>>
                                            Semester <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo $edit_student['email'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" 
                                       value="<?php echo $edit_student['phone'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Photo</label>
                                <input type="file" class="form-control" name="photo" accept="image/*">
                                <?php if ($edit_student && $edit_student['photo']): ?>
                                    <small class="text-muted">Current: <?php echo $edit_student['photo']; ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_student ? 'Update' : 'Add'; ?> Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if ($edit_student): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var studentModal = new bootstrap.Modal(document.getElementById('studentModal'));
                studentModal.show();
            });
        </script>
    <?php endif; ?>
</body>
</html>
