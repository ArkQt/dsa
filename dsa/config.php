<?php
function getDBConnection() {
    $host = "localhost";   // or "127.0.0.1"
    $user = "root";
    $pass = "062006";
    $db   = "dsa";         // ← make sure this matches the DB you just created
    $port = 3306;

    $conn = new mysqli($host, $user, $pass, $db, $port);

    if ($conn->connect_error) {
        // Don't use die() - throw an exception instead
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>