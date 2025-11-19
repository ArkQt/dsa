<?php
require_once "../config.php";
$conn = getDBConnection();

header("Content-Type: application/json");

if (!isset($_POST["student_id"]) || !isset($_POST["subject_id"]) || !isset($_POST["grade"])) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$student_id = $_POST["student_id"];
$subject_id = $_POST["subject_id"];
$grade = $_POST["grade"];

$query = $conn->prepare("INSERT INTO grades (student_id, subject_id, grade) VALUES (?, ?, ?)");
$query->bind_param("iii", $student_id, $subject_id, $grade);

if ($query->execute()) {
    echo json_encode(["status" => "success", "message" => "Grade added"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
