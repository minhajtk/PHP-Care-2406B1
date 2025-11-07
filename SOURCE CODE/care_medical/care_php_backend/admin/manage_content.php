<?php
include '../connection.php';

// Update Content
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $page = $_POST['page'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $exists = mysqli_query($conn, "SELECT * FROM site_content WHERE page = '$page'");
    if (mysqli_num_rows($exists) > 0) {
        mysqli_query($conn, "UPDATE site_content SET title='$title', content='$content' WHERE page='$page'");
    } else {
        mysqli_query($conn, "INSERT INTO site_content (page, title, content) VALUES ('$page', '$title', '$content')");
    }

    $message = "Content updated successfully!";
}

// Load Existing Content
$page = $_GET['page'] ?? 'about';
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM site_content WHERE page = '$page'")) ?? ['title' => '', 'content' => ''];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Content</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Manage Website Content (<?= ucfirst($page) ?> Page)</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="page" value="<?= $page ?>">

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" rows="6" class="form-control" required><?= htmlspecialchars($row['content']) ?></textarea>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>

    <hr>
    <h5>Switch Page</h5>
    <a href="?page=about" class="btn btn-outline-primary">About Us</a>
    <a href="?page=contact" class="btn btn-outline-primary">Contact Info</a>
    <a href="?page=homepage" class="btn btn-outline-primary">Homepage</a>
</div>
</body>
</html>
