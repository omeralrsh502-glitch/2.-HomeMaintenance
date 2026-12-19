<?php
// بيانات الاتصال تُضبط من Vercel > Settings > Environment Variables.
// لا تضع كلمة مرور قاعدة البيانات داخل هذا الملف أو داخل GitHub.

$servername = getenv('DB_HOST') ?: '';
$username   = getenv('DB_USER') ?: '';
$password   = getenv('DB_PASSWORD') ?: '';
$dbname     = getenv('DB_NAME') ?: '';
$port       = (int) (getenv('DB_PORT') ?: 3306);

if ($servername === '' || $username === '' || $dbname === '') {
    http_response_code(500);
    exit('إعدادات قاعدة البيانات غير مكتملة. يرجى ضبط متغيرات DB_HOST وDB_USER وDB_NAME وDB_PASSWORD في Vercel.');
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($servername, $username, $password, $dbname, $port);
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('تعذر الاتصال بقاعدة البيانات. راجع إعدادات الاتصال وسجلات التشغيل.');
}
?>
