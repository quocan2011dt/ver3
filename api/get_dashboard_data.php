<?php
include("../config/db_connect.php");

$result = [
  "totalStudents" => 0,
  "activeStudents" => 0,
  "averageScore" => 0,
  "totalClasses" => 0,
  "students" => []
];

$q = $conn->query("SELECT COUNT(*) AS total FROM students");
$result["totalStudents"] = $q->fetch_assoc()["total"];

$q = $conn->query("SELECT COUNT(*) AS active FROM students WHERE status='active'");
$result["activeStudents"] = $q->fetch_assoc()["active"];

$q = $conn->query("SELECT AVG(score) AS avg_score FROM students");
$result["averageScore"] = round($q->fetch_assoc()["avg_score"], 1);

$q = $conn->query("SELECT COUNT(DISTINCT class_id) AS total_classes FROM students");
$result["totalClasses"] = $q->fetch_assoc()["total_classes"];

$q = $conn->query("
  SELECT s.id, u.fullname AS name, c.class_name AS class, s.score, s.status
  FROM students s
  JOIN users u ON s.user_id = u.id
  JOIN classes c ON s.class_id = c.id
");
while ($r = $q->fetch_assoc()) $result["students"][] = $r;

echo json_encode($result);
?>
