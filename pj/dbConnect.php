<?php

//====================== INFO ===========================
// Description :  인턴평가 DB 접속
// Path : /bowling/pj/dbConnect.php
//========================================================

    require_once __DIR__ . '/loadEnv.php';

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
