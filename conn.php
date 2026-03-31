<?php
$conn = mysqli_connect('localhost', 'root', '', 'inventory_db');

if (!$conn) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . mysqli_connect_error(),
        'users'   => []
    ]));
}
