<?php

//====================== INFO ===========================
// Description :  .env 파일 로드
// Path : /bowling/pj/loadEnv.php
//========================================================

if (!getenv('DB_HOST')) {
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
}
