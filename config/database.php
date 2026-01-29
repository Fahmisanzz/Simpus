<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'simpus_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . ". <br>Please make sure you have created the database 'simpus_db' and imported 'database.sql'.");
}

// Helper functions can go here or in a separate helpers file
if (!function_exists('base_url')) {
    function base_url($path = '')
    {
        // Adjust this if your project is in a different subfolder
        $root = "http://" . $_SERVER['HTTP_HOST'] . "/antigravity";
        return $root . '/' . ltrim($path, '/');
    }
}
