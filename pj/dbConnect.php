<?php

//====================== INFO ===========================
// Description :  인턴평가 DB 접속
// Path : /bowling/pj/dbConnect.php
//========================================================

    /** .env 파일 로드 */
    $envPath = dirname(__DIR__) . '/.env';
    if (!file_exists($envPath)) {
        die('.env 파일이 없습니다.');
    }

    $envLines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envLines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        list($key, $value) = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }

    /**  DB 연결 정보  */
    $dbHost = getenv('DB_HOST');
    $dbUserID = getenv('DB_USER');
    $dbUserPW = getenv('DB_PASSWORD');
    $dbName = getenv('DB_NAME');

    #$dbConn = mssql_connect($dbHost, $dbUserID, $dbUserPW) or DIE("DB서버 연결 오류");
    #mssql_select_db($dbName,$dbConn) or DIE("데이터베이스 연결 오류");
    $dbConn = mysqli_connect($dbHost, $dbUserID, $dbUserPW) or DIE("DB서버 연결 오류");
    mysqli_select_db($dbConn,$dbName) or DIE("데이터베이스 연결 오류");
?>
