<?php
require_once "../config.php";
$conn = getDBConnection();

header("Content-Type: application/json");

// Fetch all grades with student + subject names
$sql = "
SELECT 
    g.id,
    s.name AS student_name,
    s.class,
    sub.subject_name,
    g.grade
FROM grades g
JOIN students s ON g.student_id = s.id
JOIN subjects sub ON g.subject_id = sub.id
ORDER BY s.name
";

$result = $conn->query($sql);

$grades = [];
while ($row = $result->fetch_assoc()) {
    $grades[] = $row;
}

echo json_encode(["grades" => $grades]);
?>
