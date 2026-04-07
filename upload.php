<?php
include 'config.php';

if (isset($_FILES['image'])) {

    if ($_FILES['image']['error'] !== 0) {
        die("File upload error");
    }

    $fileName = $_FILES['image']['name'];
    $fileSize = $_FILES['image']['size'];
    $fileType = $_FILES['image']['type'];
    $tmpName  = $_FILES['image']['tmp_name'];

    if (!in_array($fileType, $allowedTypes)) {
        die("Only JPG, PNG, GIF allowed");
    }

    if ($fileSize > $maxFileSize) {
        die("File size must be less than 2MB");
    }

    $newName = time() . "_" . $fileName;
    $destination = $uploadDir . $newName;

    if (move_uploaded_file($tmpName, $destination)) {
        $_SESSION['uploaded'][] = $newName;
        header("Location: gallery.php");
    } else {
        echo "Upload failed";
    }
}
?>
