<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) { http_response_code(403); echo json_encode(['error'=>'forbidden']); exit; }

$uid = $_SESSION['user_id'];
// tìm student id tương ứng
$stmt = $conn->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->bind_param("i",$uid); $stmt->execute(); $r = $stmt->get_result()->fetch_assoc();
$sid = $r['id'] ?? 0;
$out=[];
if ($sid) {
    $stmt = $conn->prepare("SELECT p.*, w.week_no FROM points p LEFT JOIN weeks w ON p.week_id=w.id WHERE p.student_id = ? ORDER BY w.week_no DESC");
    $stmt->bind_param("i",$sid); $stmt->execute(); $res = $stmt->get_result();
    while($row = $res->fetch_assoc()) $out[] = $row;
}
echo json_encode(['student_id'=>$sid, 'points'=>$out]);
