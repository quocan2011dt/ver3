<?php
include("db_connect.php");
session_start();

// Giả lập user login (test)
$user_id = $_SESSION["user_id"] ?? 1;

$q = $conn->query("SELECT username, fullname, email, role FROM users WHERE id = $user_id");
$user = $q->fetch_assoc();
echo json_encode($user);
?>
