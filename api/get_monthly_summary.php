<?php
require_once "db_connect.php";

$month = $_GET['month'] ?? date('n');

$sql = "SELECT c.class_name,
               AVG(p.behavior_score) AS avg_behavior,
               AVG(p.attendance_score) AS avg_attendance,
               COUNT(CASE WHEN p.behavior_score < 6 THEN 1 END) AS poor_behavior
        FROM points p
        JOIN students s ON p.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        WHERE p.month = ?
        GROUP BY c.id
        ORDER BY c.class_name ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $month);
$stmt->execute();
$result = $stmt->get_result();

$summary = [];
while ($row = $result->fetch_assoc()) {
    $summary[] = $row;
}

echo json_encode($summary);
$conn->close();
?>
