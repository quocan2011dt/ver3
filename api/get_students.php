<?php
require_once "db_connect.php";

$sql = "SELECT s.id, u.fullname, u.username, u.email, s.student_code, s.gender, s.birth_year, s.status, c.class_name
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN classes c ON s.class_id = c.id
        ORDER BY u.fullname ASC";

$result = $conn->query($sql);
$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);
$conn->close();
?>
