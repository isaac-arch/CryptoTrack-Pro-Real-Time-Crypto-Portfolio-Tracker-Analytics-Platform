<?php
$conn = new mysqli("localhost", "root", "", "cryptotrack_pro");
if ($conn->connect_error) {
    die("Database connection failed");
}
session_start();
?>