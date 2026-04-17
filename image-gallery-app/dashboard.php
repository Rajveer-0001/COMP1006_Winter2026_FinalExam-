<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message  = "";
$msgColor = "red";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = (int) $_POST['delete_id'];

    $stmt = $pdo->prepare("SELECT file_path FROM images WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $_SESSION['user_id']]);
    $image = $stmt->fetch();

    if ($image) {
        if (file_exists($image['file_path'])) unlink($image['file_path']);
        $stmt = $pdo->prepare("DELETE FROM images WHERE id = ? AND user_id = ?");
        $stmt->execute([$delete_id, $_SESSION['user_id']]);
        $message  = "Image deleted successfully.";
        $msgColor = "green";
    } else {
        $message = "Image not found.";
    }
}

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
        body { font-family: Arial, sans-serif; padding: 20px; }
        .gallery { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
        .img-card { border: 1px solid #ccc; padding: 10px; width: 200px; text-align: center; border-radius: 6px; }
        .img-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 4px; }
        .img-card p { font-weight: bold; margin: 8px 0 2px; }
        .img-card small { color: #666; }
        .btn-delete { margin-top: 8px; background: #e05454; color: white; border: none; padding: 5px 14px; cursor: pointer; border-radius: 4px; }
        .btn-delete:hover { background: #c03030; }
    </style>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <a href="upload.php">Upload New Image</a> &nbsp;|&nbsp;
    <a href="logout.php">Logout</a>

    <?php if ($message): ?>
        <p style="color:<?= $msgColor ?>;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <h3>Your Gallery (<?= count($images) ?> image<?= count($images) !== 1 ? 's' : '' ?>)</h3>

    <?php if (empty($images)): ?>
        <p>No images yet. <a href="upload.php">Upload your first image!</a></p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $img): ?>
                <div class="img-card">
                    <img src="<?= htmlspecialchars($img['file_path']) ?>" alt="<?= htmlspecialchars($img['title']) ?>">
                    <p><?= htmlspecialchars($img['title']) ?></p>
                    <small><?= date('M j, Y', strtotime($img['uploaded_at'])) ?></small><br>
                    <form method="POST" onsubmit="return confirm('Delete this image?');">
                        <input type="hidden" name="delete_id" value="<?= (int)$img['id'] ?>">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>