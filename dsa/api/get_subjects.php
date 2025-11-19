<?php
require_once "../config.php";
$conn = getDBConnection();

header("Content-Type: application/json");

$subjects = [];
$result = $conn->query("SELECT * FROM subjects");

while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}

echo json_encode(["subjects" => $subjects]);
?>
