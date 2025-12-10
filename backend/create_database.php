<?php
// Simple script to create database in XAMPP MySQL
$host = '127.0.0.1';
$username = 'root';
$password = '';
$database = 'buku_db';

try {
    // Connect without database
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$database`");
    echo "Database '$database' created successfully or already exists!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
