<?php
header('Content-Type: application/json');
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo json_encode([
        'logged_in' => true,
        'username'  => $_SESSION['username'],
        'user_id'   => $_SESSION['user_id']
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
