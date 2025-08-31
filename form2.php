<!DOCTYPE html>
<html>
<head>
    <title>Form 2 - Display Data</title>
</head>
<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname  = htmlspecialchars($_POST['lastname']);
    $age       = (int)$_POST['age'];

    // File validation
    $file      = $_FILES['profile_pic'];
    $fileName  = $file['name'];
    $fileSize  = $file['size'];
    $fileTmp   = $file['tmp_name'];
    $fileType  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileSize > 5 * 1024 * 1024) {
        echo "<p style='color:red;'>Error: File size exceeds 5MB.</p>";
        exit;
    }

    if ($fileType !== "jpg" && $fileType !== "jpeg" && $fileType !== "png") {
        echo "<p style='color:red;'>Error: Only JPG and PNG files are allowed.</p>";
        exit;
    }

    // Move uploaded file to a folder
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $newFilePath = $uploadDir . basename($fileName);
    move_uploaded_file($fileTmp, $newFilePath);

    echo "<h2>Submitted Information</h2>";
    echo "<p><strong>First Name:</strong> $firstname</p>";
    echo "<p><strong>Last Name:</strong> $lastname</p>";
    echo "<p><strong>Age:</strong> $age</p>";
    echo "<p><strong>Profile Picture:</strong></p>";
    echo "<img src='$newFilePath' alt='Profile Picture' width='150'>";
} else {
    echo "<p style='color:red;'>No data submitted.</p>";
}
?>
</body>
</html>
