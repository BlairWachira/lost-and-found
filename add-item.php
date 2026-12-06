<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require __DIR__ . '/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['item_name'] ?? '');
    $desc    = trim($_POST['description'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $file    = $_FILES['item_picture'] ?? null;

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    if ($name === '' || $contact === '') {
        $error = 'Please enter the item name and your contact.';
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please choose a picture of the item.';
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $error = 'The picture must be smaller than 5 MB.';
    } else {
        // Check the real file type, not just the extension
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            $error = 'Only JPG, PNG, WEBP or GIF pictures are allowed.';
        } else {
            $dir = __DIR__ . '/uploads';
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }

            $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
            if (move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
                $stmt = $pdo->prepare("INSERT INTO items (user_id, item_name, description, image_path, contact)
                                       VALUES (:u, :n, :d, :i, :c)");
                $stmt->execute([
                    ':u' => $_SESSION['user_id'],
                    ':n' => $name,
                    ':d' => $desc,
                    ':i' => 'uploads/' . $filename,
                    ':c' => $contact,
                ]);
                header("Location: dashboard.php");
                exit;
            }
            $error = 'Could not save the picture. Check that the uploads folder is writable.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item | Lost & Found</title>
    <link rel="stylesheet" href="Additem.css">
</head>
<body>
<div class="page">

    <div class="intro">
        <span class="brand">Lost &amp; Found</span>
        <h1>Found something?<br>Help it get home.</h1>
        <p>Add the item and its owner can find you.</p>
    </div>

    <form class="card" method="post" enctype="multipart/form-data">
        <h2>Add Item</h2>

        <?php if ($error): ?>
            <p class="error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>

        <label for="item_name">Item name</label>
        <div class="field">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7l-8-4-8 4v10l8 4 8-4V7z"/><path d="M4 7l8 4 8-4M12 11v10"/></svg>
            <input type="text" id="item_name" name="item_name" placeholder="e.g. Black backpack"
                   value="<?= e($_POST['item_name'] ?? '') ?>" required>
        </div>

        <label for="description">Short description (optional)</label>
        <div class="field">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
            <input type="text" id="description" name="description" placeholder="Colour, brand, where you found it"
                   value="<?= e($_POST['description'] ?? '') ?>">
        </div>

        <label for="item_picture">Add Item Picture</label>
        <label class="field file-box" for="item_picture">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 17l-5-5-9 7"/></svg>
            <span id="file-name">Choose a picture...</span>
        </label>
        <input type="file" id="item_picture" name="item_picture" accept="image/*" required>

        <label for="contact">Add your Contact</label>
        <div class="field">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
            <input type="text" id="contact" name="contact" placeholder="Phone number or email"
                   value="<?= e($_POST['contact'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn-submit">Add item</button>
        <p class="switch"><a href="dashboard.php">Cancel</a></p>
    </form>

</div>

<script>
document.getElementById('item_picture').addEventListener('change', function () {
    document.getElementById('file-name').textContent =
        this.files.length ? this.files[0].name : 'Choose a picture...';
});
</script>
</body>
</html>
