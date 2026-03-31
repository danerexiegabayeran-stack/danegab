<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include 'conn.php';

$result = mysqli_query($conn, "SELECT id, username, dateofbirth FROM inventorys_tb ORDER BY id ASC");

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch users: ' . mysqli_error($conn),
        'users' => []
    ]);
    mysqli_close($conn);
    exit;
}

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode([
    'success' => true,
    'users' => $users
]);

mysqli_close($conn);
