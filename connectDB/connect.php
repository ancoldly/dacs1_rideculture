<?php
    $envFile = __DIR__ . '/../.env';
    $env = is_readable($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : false;
    if ($env === false) {
        exit('Missing or invalid .env file. Copy .env.example to .env first.');
    }
    $servername = $env['DB_HOST'] ?? 'localhost';
    $username = $env['DB_USER'] ?? 'root';
    $password = $env['DB_PASSWORD'] ?? '';
    $dbname = $env['DB_NAME'] ?? 'dacs1';
    
    // Tạo kết nối đến cơ sở dữ liệu MySQL
    $conn = new mysqli($servername, $username, $password, $dbname);
?>
