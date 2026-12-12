
<?php

// Copy this file to database.php and enter your own local credentials.

$host = 'localhost';
$dbname = 'your_database_name';
$username = 'your_mysql_username';
$password = 'your_mysql_password';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    die("Database connection failed. Please try again later.");
}
