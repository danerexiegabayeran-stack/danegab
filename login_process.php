<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please enter username and password.']);
    exit;
}

// Simple DB connection
include 'conn.php';

// Fetch user by username
$safeUsername = mysqli_real_escape_string($conn, $username);
$result = mysqli_query($conn, "SELECT id, username, password FROM inventorys_tb WHERE username = '$safeUsername'");

if (!$result || mysqli_num_rows($result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Username not found.']);
    mysqli_close($conn);
    exit;
}

$user = mysqli_fetch_assoc($result);
$dbPassword = $user['password'];

// Support both hashed passwords (from signup form) and plain text (manually added)
$passwordMatch = false;
if (password_verify($password, $dbPassword)) {
    // Hashed password match
    $passwordMatch = true;
} elseif ($password === $dbPassword) {
    // Plain text match — auto-upgrade to hashed
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $safeHash = mysqli_real_escape_string($conn, $newHash);
    mysqli_query($conn, "UPDATE inventorys_tb SET password = '$safeHash' WHERE id = '{$user['id']}'");
    $passwordMatch = true;
}

if (!$passwordMatch) {
    echo json_encode(['success' => false, 'message' => 'Incorrect password.']);
    mysqli_close($conn);
    exit;
}

// Login success - store session
$_SESSION['user_id']   = $user['id'];
$_SESSION['username']  = $user['username'];
$_SESSION['logged_in'] = true;

echo json_encode([
    'success'  => true,
    'message'  => 'Login successful!',
    'username' => $user['username'],
    'user_id'  => $user['id']
]);

mysqli_close($conn);
