<?php
include 'config.php';
$images = array_diff(scandir($uploadDir), array('.', '..'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
</head>
<body>

<h2>Image Gallery</h2>

<?php
if (count($images) == 0) {
    echo "No images uploaded";
}
?>

<?php foreach ($images as $img) { ?>
    <img src="uploads/<?php echo $img; ?>" width="150" style="margin:10px;">
<?php } ?>

<br><br>
<a href="index.php">Upload More</a>

</body>
</html>
