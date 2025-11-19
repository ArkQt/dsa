<?php
require_once "config.php";

echo "<h2>Database Connection Test</h2>";

try {
    $conn = getDBConnection();
    echo "✅ Connected to database<br><br>";
    
    // Check if students table exists
    $result = $conn->query("SHOW TABLES LIKE 'students'");
    if ($result->num_rows > 0) {
        echo "✅ Students table exists<br><br>";
    } else {
        echo "❌ Students table does NOT exist<br><br>";
    }
    
    // Get all students
    echo "<h3>Students in Database:</h3>";
    $students = $conn->query("SELECT * FROM students");
    
    if ($students->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Class</th></tr>";
        while ($row = $students->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['class'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ No students found in database";
    }
    
    echo "<br><br><h3>Test API Response:</h3>";
    echo "<a href='api/get_students.php' target='_blank'>Click here to test api/get_students.php</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>