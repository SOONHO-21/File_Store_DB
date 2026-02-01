<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    if (!isset($file) || !is_uploaded_file($file['tmp_name'])) {
        die("유효하지 않은 파일 업로드");
    }

    // 허용 확장자 / MIME
    $allowed_Extensions = ['txt', 'jpg', 'jpeg', 'webp', 'png', 'hwp', 'pdf', 'docx', 'doc', 'docm'];

    $fileName = "";
    $upfile_type = "";
    $copied_file_name = "";

    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("업로드 오류 코드: ".$file['error']);
    }

    $fileName = basename($file['name']);
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // 확장자 화이트리스트 기반 검증
    if(!in_array($fileExtension, $allowed_Extensions, true)) {
        die("허용되지 않는 확장자입니다.");
    }

    // 용량 제한
    if($file["size"] > 10000000) {
        die("업로드 파일 크기가 10MB를 초과합니다.");
    }

    // 실제 MIME 검증(finfo) (DB에 저장하기 위함)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $real_mime = finfo_file($finfo, $file["tmp_name"]);
    finfo_close($finfo);
    
    $upfile_type = $real_mime;

    // 이미지면 getimagesize로 이미지가 진짜 맞는지 추가 확인
    if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        if (@getimagesize($file["tmp_name"]) === false) {
            die("이미지 파일이 아닙니다.");
        }
    }

    $fileContent = file_get_contents($file['tmp_name']);
    if ($fileContent === false || strlen($fileContent) === 0) {
        die("파일 내용 읽기 실패");
    }
    $file_size = $file["size"];
    $uploader = $userid;
    // 저장 파일명 생성
    $copied_file_name = bin2hex(random_bytes(16));
    // file_data 자리에 빈 문자열 or null을 먼저 바인딩
    $empty = '';

    // 파일의 존재 여부부터 체크
    $stmt = $con->prepare("SELECT * FROM file_table WHERE board_num = ?");
    $stmt->bind_param('i', $num);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->fetch_assoc();
    $stmt->close();

    if($exists) {
        $stmt = $con->prepare("UPDATE file_table SET id = ?, file_name = ?, file_type = ?, copied_file_name = ?, file_size = ?, file_data = ?, regist_day = ? WHERE board_num = ?");
        $stmt->bind_param('ssssibsi', $uploader, $fileName, $upfile_type, $copied_file_name, $file_size, $empty, $regist_day, $num);
        // file_data 인덱스는 5
        $stmt->send_long_data(5, $fileContent);
        $stmt->execute();
        $stmt->close();

    } else {
        $stmt = $con->prepare("INSERT INTO file_table (id, board_num, file_name, file_type, copied_file_name, file_size, file_data, regist_day) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sisssibs', $uploader, $num, $fileName, $upfile_type, $copied_file_name, $file_size, $empty, $regist_day);
        // 긴 데이터 저장
        $stmt->send_long_data(6, $fileContent);
        $stmt->execute();
        $stmt->close();
    }