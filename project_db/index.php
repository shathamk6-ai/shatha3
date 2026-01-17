<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات");
}

$conn->set_charset("utf8mb4");

echo "تم الاتصال بقاعدة البيانات بنجاح";

$conn->close();
?>
