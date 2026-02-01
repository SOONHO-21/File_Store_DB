<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    include "../include/db_connect.php";

    $num = $_GET['num'];

    // 2. 파일 데이터 조회
    $stmt = $con->prepare("SELECT file_name, file_type, file_data FROM file_table WHERE board_num = ?");
    $stmt->bind_param("i", $num);
    $stmt->execute();
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $fileName, $fileType, $fileData);
    mysqli_stmt_fetch($stmt);

    if ($stmt->num_rows > 0) {
        // 3. 헤더 설정 및 파일 출력
        header("Content-Type: " . $fileType);
        header("Content-Disposition: attachment; filename=\"" . basename($fileName) . "\"");
        header("Content-Length: " . strlen($fileData));
        header("Cache-Control: no-cache, must-revalidate");
        header("Pragma: public");
        
        echo $fileData; // BLOB 데이터 출력
    } else {
        echo "파일을 찾을 수 없습니다.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);
?>