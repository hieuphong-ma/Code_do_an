<?php
/** Kết nối MySQL (XAMPP mặc định: user root, mật khẩu rỗng) */
const DB_HOST = 'localhost';
const DB_NAME = 'shop_laptop_phukien';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            die('Không kết nối được cơ sở dữ liệu. Hãy bật MySQL trong XAMPP và import file database/schema.sql.');
        }
    }
    return $pdo;
}
