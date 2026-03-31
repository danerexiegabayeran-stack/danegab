<?php
header('Content-Type: application/json');

include 'conn.php';

$id = (int) ($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID.']);
    exit;
}

$result = mysqli_query($conn, "DELETE FROM inventorys_tb WHERE id=$id");

if ($result) {
    echo json_encode(['success' => true, 'message' => 'User deleted successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
