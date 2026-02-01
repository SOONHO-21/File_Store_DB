<?php
    include "../include/session.php";
    include "../include/db_connect.php";

    $current_pass = $_POST["current_pass"];  // 입력받은 현재 비밀번호
    $pass = $_POST["pass"];
    $hash_pw = "";

    $name = $_POST["name"];
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = $_POST["email"];
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

    $csrf_token = $_POST["csrf_token"];

    $stmt = $con->prepare("SELECT pass, public_id FROM _mem WHERE id = ?");
    $stmt->bind_param('s', $userid);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
 
    if(!password_verify($current_pass, $row['pass'])){   // 현재 비밀번호 확인 로직
        http_response_code(403);
        exit('잘못된 입력입니다.');
    }

    $public_id = $row['public_id'];

    // CSRF 토큰 검증
    function validateCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && ($_SESSION['csrf_token'] == $token);
    }

    if(!validateCSRFToken($csrf_token)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }
    
    $hash_pw = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $con->prepare("UPDATE _mem SET pass = ?, name = ?, email = ? WHERE id = ?");
    $stmt->bind_param('ssss', $hash_pw, $name, $email, $userid);
    $stmt->execute();

    $file = $_FILES['profile_img'] ?? null;

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        require_once "up_profile.php";
    }

    $stmt = $con->prepare("UPDATE board SET name = ? WHERE id = ?");
    $stmt->bind_param('ss', $name, $userid);
    $stmt->execute();

    mysqli_close($con);

    // 목록 페이지로 이동
    echo "<script>
        location.href = '../index.php';
        </script>"
?>