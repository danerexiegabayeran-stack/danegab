<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$username        = trim($_POST['username'] ?? '');
$dateofbirth     = trim($_POST['dateofbirth'] ?? '');
$password        = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Validation
if (empty($username) || empty($dateofbirth) || empty($password) || empty($confirmPassword)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
    exit;
}
if (strlen($username) < 3) {
    echo json_encode(['success' => false, 'message' => 'Username must be at least 3 characters long.']);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters long.']);
    exit;
}
if ($password !== $confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit;
}

// Simple DB connection
include 'conn.php';

// Check if username already exists
$check = mysqli_query($conn, "SELECT id FROM inventorys_tb WHERE username = '" . mysqli_real_escape_string($conn, $username) . "'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already exists. Please choose another.']);
    mysqli_close($conn);
    exit;
}

// Hash password and insert
$hashedPassword  = password_hash($password, PASSWORD_DEFAULT);
$safeUsername    = mysqli_real_escape_string($conn, $username);
$safeDOB         = mysqli_real_escape_string($conn, $dateofbirth);
$safePassword    = mysqli_real_escape_string($conn, $hashedPassword);

$sql = "INSERT INTO inventorys_tb (username, dateofbirth, password) VALUES ('$safeUsername', '$safeDOB', '$safePassword')";

if (mysqli_query($conn, $sql)) {
    $newId = mysqli_insert_id($conn);
    echo json_encode([
        'success' => true,
        'message' => 'Account created successfully!',
        'user' => [
            'id'          => $newId,
            'username'    => $username,
            'dateofbirth' => $dateofbirth
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error creating account: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
