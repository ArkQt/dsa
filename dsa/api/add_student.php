<?php
// Turn on error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors as HTML
ini_set('log_errors', 1);

// Set JSON header FIRST before any output
header("Content-Type: application/json");

try {
    require_once "../config.php";
    
    // CREATE DB CONNECTION
    $conn = getDBConnection();
    
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // Check if fields exist
    if (!isset($_POST['name']) || !isset($_POST['class'])) {
        echo json_encode(["status" => "error", "message" => "Missing input"]);
        exit;
    }

    $name = trim($_POST["name"]);
    $class = trim($_POST["class"]);
    
    if (empty($name) || empty($class)) {
        echo json_encode(["status" => "error", "message" => "Name and class cannot be empty"]);
        exit;
    }

    // Prepare insert
    $sql = "INSERT INTO students (name, class) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("ss", $name, $class);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Student added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Execute failed: " . $stmt->error]);
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Exception: " . $e->getMessage()]);
}
?>