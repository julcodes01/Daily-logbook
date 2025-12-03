<?php
// db.php – Database connection file

$host = "localhost";      // usually "localhost"
$user = "root";           // your MySQL username
$pass = "";               // your MySQL password ("" if none for local dev)
$dbname = "logbook_db"; // the database you created

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to support UTF-8
$conn->set_charset("utf8");
