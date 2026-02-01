<?php
    include "../include/session.php";

    if(!$userid) {
        echo "
            <script>
                alert('게시판 글쓰기는 로그인 후 이용해 주세요!');
                history.go(-1);
            </script>
        ";
        exit;
    }

    $subject = $_POST["subject"] ?? "";
    $content = $_POST["content"] ?? "";
    $is_html = $_POST['is_html'] ?? 'n';

    $subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    if($is_html !== 'y'){
        $content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
    }

    $regist_day = date("Y-m-d (H:i)");

    $file = $_FILES['upfile'] ?? null;

    include "../include/db_connect.php";

    $stmt = $con->prepare("INSERT INTO board (id, name, public_id, subject, content, is_html, regist_day) values(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssssss', $userid, $username, $public_id, $subject, $content, $is_html, $regist_day);
    $stmt->execute();

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        require_once "upfile.php";
    }

    mysqli_close($con);

    echo "<script>location.href = 'list.php';</script>";