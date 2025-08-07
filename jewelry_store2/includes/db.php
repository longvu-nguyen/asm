<?php
$conn = mysqli_connect("localhost", "root", "", "longvu_store");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>