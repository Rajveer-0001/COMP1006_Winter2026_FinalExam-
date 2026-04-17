<?php
//Start session to check login status
session_start();

//Load database connection
require 'config.php';

//Restrict access — redirect to login if not logged in (session protection)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Initialize message variables
$message  = "";
$msgColor = "red";

//Handle Delete Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {

    //Cast to integer to prevent SQL injection
    $delete_id = (int) $_POST['delete_id'];

    //Fetch the image — only if it belongs to the currently logged-in user
    $stmt = $pdo->prepare("SELECT file_path FROM images WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $_SESSION['user_id']]);
    $image = $stmt->fetch();

    if ($image) {
        //Delete the physical file from the uploads/ folder
        if (file_exists($image['file_path'])) {
            unlink($image['file_path']);
        }

        //Delete the database record using PDO prepared statement
        $stmt = $pdo->prepare("DELETE FROM images WHERE id = ? AND user_id = ?");
        $stmt->execute([$delete_id, $_SESSION['user_id']]);

        $message  = "Image deleted successfully.";
        $msgColor = "green";
    } else {
        $message = "Image not found or access denied.";
    }
}

//ORDER BY uploaded_at DESC shows newest images first
$stmt = $pdo->prepare("SELECT * FROM images WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$images = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body        { font-family: Arial, sans-serif; padding: 20px; }
        .gallery    { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
        .img-card   { border: 1px solid #ccc; padding: 10px; width: 200px; text-align: center; border-radius: 6px; }
        .img-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 4px; }
        .img-card p { font-weight: bold; margin: 8px 0 2px; }
        .img-card small { color: #666; }
        .btn-delete { margin-top: 8px; background: #e05454; color: white; border: none;
                      padding: 5px 14px; cursor: pointer; border-radius: 4px; }
        .btn-delete:hover { background: #c03030; }
    </style>
</head>
<body>

    <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>

    <!-- Navigation links -->
    <a href="upload.php">Upload New Image</a> &nbsp;|&nbsp;
    <a href="logout.php">Logout</a>

    <?php if ($message): ?>
        <p style="color: <?= $msgColor ?>;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Gallery heading with image count -->
    <h3>Your Gallery (<?= count($images) ?> image<?= count($images) !== 1 ? 's' : '' ?>)</h3>

    <!-- Show message if no images uploaded yet -->
    <?php if (empty($images)): ?>
        <p>No images yet. <a href="upload.php">Upload your first image!</a></p>

    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $img): ?>
                <div class="img-card">

                    <!-- Display image — sanitize file path and title to prevent XSS -->
                    <img src="<?= htmlspecialchars($img['file_path']) ?>"
                         alt="<?= htmlspecialchars($img['title']) ?>">

                    <!-- Display image title -->
                    <p><?= htmlspecialchars($img['title']) ?></p>

                    <!-- Display  formatted nicely -->
                    <small><?= date('M j, Y', strtotime($img['uploaded_at'])) ?></small><br>

                    <!-- deleting -->
                    <form method="POST" action="dashboard.php"
                          onsubmit="return confirm('Are you sure you want to delete this image?');">

                        <!-- Hidden field sends the image ID to delete -->
                        <input type="hidden" name="delete_id" value="<?= (int) $img['id'] ?>">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</body>
</html>
