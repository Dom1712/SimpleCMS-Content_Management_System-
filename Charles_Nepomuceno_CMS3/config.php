<?php
// config.php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'charles_cms';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Test connection
    $pdo->query("SELECT 1");
    
} catch(PDOException $e) {
    die("
        <div style='max-width: 600px; margin: 50px auto; padding: 20px; background: #f8d7da; color: #721c24; border-radius: 10px;'>
            <h3>🚨 Database Connection Failed</h3>
            <p><strong>Error:</strong> " . $e->getMessage() . "</p>
            <p>Please make sure:</p>
            <ul>
                <li>XAMPP Apache and MySQL are running</li>
                <li>Database 'charles_cms' exists</li>
                <li>MySQL username is 'root' (default XAMPP)</li>
                <li>MySQL has no password (default XAMPP)</li>
            </ul>
            <div style='margin-top: 20px;'>
                <a href='reset_database.php' style='background: #dc3545; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>
                    🔧 Run Database Setup
                </a>
                <a href='http://localhost/phpmyadmin' style='background: #17a2b8; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>
                    📊 Open phpMyAdmin
                </a>
            </div>
        </div>
    ");
}
?>