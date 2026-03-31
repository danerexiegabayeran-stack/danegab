<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'inventory_db');

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        return null;
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Initialize database and tables
function initDatabase() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD);
    
    if ($conn->connect_error) {
        return;
    }
    
    // Create database if not exists
    $conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $conn->select_db(DB_NAME);
    
    // Create inventorys_tb (matches your existing phpMyAdmin table)
    $sql = "CREATE TABLE IF NOT EXISTS inventorys_tb (
        id INT(15) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        dateofbirth DATE NOT NULL,
        password VARCHAR(255) NOT NULL
    )";
    $conn->query($sql);
    
    $conn->close();
}

// Call init on first load
initDatabase();
