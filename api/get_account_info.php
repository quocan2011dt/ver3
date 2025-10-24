<?php
session_start();
require_once "db_connect.php";

$user_id = $_SESSION['user_id'] ?? 0;

$stmt = $conn->prepare("SELECT fullname, username, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($res);
?>
