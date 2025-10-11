<?php
/**
 * Script to create a clean database for WordPress
 * Run this script to create the new database: clean_wordpress_astra
 */

// Database connection settings
$host = 'localhost';
$username = 'root';
$password = '';
$new_database = 'clean_wordpress_astra';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop database if it exists (clean start)
    $pdo->exec("DROP DATABASE IF EXISTS `$new_database`");
    echo "Dropped existing database (if any): $new_database\n";
    
    // Create new database
    $pdo->exec("CREATE DATABASE `$new_database` CHARACTER SET utf8 COLLATE utf8_general_ci");
    echo "Created new database: $new_database\n";
    
    echo "\nDatabase setup complete!\n";
    echo "You can now visit: http://localhost/Upwork/David/bool to install WordPress\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
