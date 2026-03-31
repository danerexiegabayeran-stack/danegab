<?php
header('Content-Type: application/json');

include 'conn.php';

$id       = (int) ($_POST['id'] ?? 0);
$username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
$dob      = mysqli_real_escape_string($conn, trim($_POST['dateofbirth'] ?? ''));

if (!$id || !$username || !$dob) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

// Check username not taken by someone else
$check = mysqli_query($conn, "SELECT id FROM inventorys_tb WHERE username='$username' AND id != $id");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already taken.']);
    mysqli_close($conn);
    exit;
}

$result = mysqli_query($conn, "UPDATE inventorys_tb SET username='$username', dateofbirth='$dob' WHERE id=$id");

if ($result) {
    echo json_encode(['success' => true, 'message' => 'User updated successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
