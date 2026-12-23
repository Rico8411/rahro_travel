<?php
$conn = mysqli_connect("localhost", "root", "", "rahro_travel");

if (!$conn) {
    die("خطا در اتصال به پایگاه داده: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>