<?php
// Database Configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "college_db";

// Create Connection
$conn = new mysqli($host, $username, $password, $database);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

// Function to sanitize input
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

// Function to calculate grade based on marks
function calculateGrade($marks) {
    if ($marks >= 90) return "A+";
    elseif ($marks >= 80) return "A";
    elseif ($marks >= 70) return "B";
    elseif ($marks >= 60) return "C";
    elseif ($marks >= 50) return "D";
    elseif ($marks >= 40) return "E";
    else return "F";
}

// Function to calculate pass/fail status
function calculateStatus($marks) {
    return ($marks >= 40) ? "Pass" : "Fail";
}

// Session start for admin authentication
session_start();

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Function to redirect if not logged in
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to display success message
function displaySuccessMessage($message) {
    return '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
}

// Function to display error message
function displayErrorMessage($message) {
    return '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
}

// Function to display info message
function displayInfoMessage($message) {
    return '<div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Info!</strong> ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
}
?>
