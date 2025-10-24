<?php
require_once "db_connect.php";

$student_id = $_GET['student_id'] ?? null;

if (!$student_id) {
    echo json_encode(["error" => "Thiếu tham số student_id"]);
    exit;
}

$sql = "SELECT p.id, p.month, p.behavior_score, p.attendance_score, p.comment, u.fullname AS teacher
        FROM points p
        JOIN users u ON p.teacher_id = u.id
        WHERE p.student_id = ?";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$points = [];
while ($row = $result->fetch_assoc()) {
    $points[] = $row;
}

echo json_encode($points);
$conn->close();
?>
