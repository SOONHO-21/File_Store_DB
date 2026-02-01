<?php
session_start();
include "../include/db_connect.php";

$public_id = $_GET["public_id"];

$stmt = $con->prepare("SELECT * FROM profile_img_table WHERE public_id = ?");
$stmt->bind_param("s", $public_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

$file_name = $row['file_name'];
$file_type = $row['file_type'];
$file_data = $row['file_data'];

// 허용 이미지 타입만 통과
$allowed = [
    'image/jpeg',
    'image/png',
    'image/webp'
];

if (!in_array($file_type, $allowed, true)) {
    http_response_code(403);
    exit;
}

// 출력
header("Content-Type: $file_type");
echo $file_data;
exit;