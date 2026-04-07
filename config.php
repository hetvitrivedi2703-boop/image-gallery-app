<?php
session_start();

$uploadDir = "uploads/";
$allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
$maxFileSize = 2 * 1024 * 1024; // 2MB
?>
