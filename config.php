<?php
// Configuration file to connect to the MySQL database
$host = 'localhost';
$username = 'root';
$password = ''; // Use your database password
$dbname = 'school_portal';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}