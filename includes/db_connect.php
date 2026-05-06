<?php
define('DB_SERVER', 'sql311.infinityfree.com');
define('DB_USERNAME', 'if0_41845084'); // Default XAMPP/WAMP username
define('DB_PASSWORD', 'h7c1CYn2ogHYZaG');     // Default XAMPP/WAMP password (usually blank)
define('DB_NAME', 'if0_41845084_kec_connect_db'); // **VERIFY THIS NAME IN PHPMYADMIN**

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if($conn === false){
    die("ERROR: Could not connect to the database. " . $conn->connect_error);
}
?>