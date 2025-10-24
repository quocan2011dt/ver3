<?php
require_once "db_connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data['student_id'];
$month = $data['month'];
$behavior = $data['behavior_score'];
$attendance = $data['attendance_score'];
$comment = $data['comment'];
$teacher_id = $data['teacher_id'];

$sql = "INSERT INTO points (student_id, teacher_id, month, behavior_score, attendance_score, comment)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        behavior_score = VALUES(behavior_score),
        attendance_score = VALUES(attendance_score),
        comment = VALUES(comment)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiidds", $student_id, $teacher_id, $month, $behavior, $attendance, $comment);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>
