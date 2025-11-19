<?php
// Prevent any output before JSON
error_reporting(0);
ini_set('display_errors', 0);

// Set header first
header("Content-Type: application/json");

try {
    require_once "../config.php";
    $conn = getDBConnection();

    // Fetch students
    $studentsResult = $conn->query("SELECT * FROM students");
    
    if (!$studentsResult) {
        throw new Exception("Failed to fetch students: " . $conn->error);
    }

    $students = [];
    $subjectAverages = [];
    $subjectNames = [];

    // Fetch subjects
    $subjectsResult = $conn->query("SELECT * FROM subjects");
    
    if ($subjectsResult && $subjectsResult->num_rows > 0) {
        while ($sub = $subjectsResult->fetch_assoc()) {
            $subjectNames[] = $sub['subject_name'];

            // Calculate subject average
            $sid = intval($sub['id']);
            $avgQuery = $conn->query("SELECT AVG(grade) AS avg FROM grades WHERE subject_id = $sid");
            
            if ($avgQuery && $avgRow = $avgQuery->fetch_assoc()) {
                $subjectAverages[] = $avgRow['avg'] ? round(floatval($avgRow['avg']), 2) : 0;
            } else {
                $subjectAverages[] = 0;
            }
        }
    }

    // Process each student
    while ($s = $studentsResult->fetch_assoc()) {
        $sid = intval($s['id']);

        // Fetch grades for this student
        $gradeQuery = $conn->query("SELECT grade FROM grades WHERE student_id = $sid");
        $grades = [];
        
        if ($gradeQuery) {
            while ($g = $gradeQuery->fetch_assoc()) {
                $grades[] = intval($g['grade']);
            }
        }

        $average = count($grades) > 0 ? array_sum($grades) / count($grades) : 0;

        $students[] = [
            "id" => intval($s["id"]),
            "name" => $s["name"],
            "class" => $s["class"],
            "average" => round($average, 2)
        ];
    }

    $conn->close();

    // Output JSON
    echo json_encode([
        "students" => $students,
        "subjects" => $subjectNames,
        "subjectAverages" => $subjectAverages
    ]);

} catch (Exception $e) {
    echo json_encode([
        "error" => $e->getMessage(),
        "students" => [],
        "subjects" => [],
        "subjectAverages" => []
    ]);
}
?>