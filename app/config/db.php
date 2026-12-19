
<?php
// اتصال آمن بقاعدة بيانات TiDB Cloud عبر TLS

$servername = getenv('DB_HOST') ?: '';
$username   = getenv('DB_USER') ?: '';
$password   = getenv('DB_PASSWORD') ?: '';
$dbname     = getenv('DB_NAME') ?: '';
$port       = (int) (getenv('DB_PORT') ?: 4000);

if (
    $servername === '' ||
    $username === '' ||
    $dbname === '' ||
    $password === ''
) {
    http_response_code(500);
    exit('إعدادات قاعدة البيانات غير مكتملة في Vercel.');
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = mysqli_init();

    // التحقق من شهادة خادم قاعدة البيانات
    $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);

    // شهادة الجهات الموثوقة في Alpine Linux
    $conn->ssl_set(
        null,
        null,
        '/etc/ssl/cert.pem',
        null,
        null
    );

    // إنشاء اتصال مشفر
    $conn->real_connect(
        $servername,
        $username,
        $password,
        $dbname,
        $port,
        null,
        MYSQLI_CLIENT_SSL
    );

    $conn->set_charset('utf8mb4');

} catch (Throwable $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('تعذر الاتصال بقاعدة البيانات. راجع سجلات التشغيل.');
}
?>
