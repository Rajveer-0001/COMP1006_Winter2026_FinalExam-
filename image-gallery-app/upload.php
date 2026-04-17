<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);

    if (empty($title) || empty($_FILES['image']['name'])) {
        $message = "All fields are required.";
    } else {

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            $message = "Only JPG, PNG, and GIF images allowed.";
        } else {
            $fileName = time() . "_" . basename($_FILES['image']['name']);
            $targetPath = "uploads/" . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {

                $stmt = $pdo->prepare("INSERT INTO images (title, file_path, user_id) VALUES (?, ?, ?)");
                $stmt->execute([$title, $targetPath, $_SESSION['user_id']]);

                $message = "Image uploaded successfully.";
            } else {
                $message = "Upload failed.";
            }
        }
    }
}
?>

<h2>Upload Image</h2>
<p><?php echo $message; ?></p>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Image Title"><br><br>
    <input type="file" name="image"><br><br>
    <button type="submit">Upload</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>