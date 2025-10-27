<?php



// Reminder that db configuration is for MAMP, not XAMPP.
function db()
{
    $DB_HOSTNAME = '127.0.0.1'; // changed from localhost, and db was found.
    $DB_USERNAME = 'root';
    $DB_PASSWORD = 'root';
    $DB_NAME = 'exam2';

    try {

    $dsn = "mysql:host=$DB_HOSTNAME;port=8889;dbname=$DB_NAME";

    $conn = new PDO($dsn, $DB_USERNAME, $DB_PASSWORD);
    //echo "Connected successfully to MySQL\n";

    return $conn;

    } catch(PDOException $e)
    {
        echo "\nConnection failed: " . $e->getMessage();
    }
}