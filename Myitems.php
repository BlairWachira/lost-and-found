<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require __DIR__ . '/db.php';

$userId = (int)$_SESSION["user_id"];

// CSRF token for the delete forms
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$message = '';

// ---- Handle delete (POST only) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $message = 'Invalid request. Please try again.';
    } else {
        $deleteId = (int)$_POST['delete_id'];

        // Only fetch the item if it belongs to the logged-in user
        $stmt = $pdo->prepare("SELECT image_path FROM items WHERE id = :id AND user_id = :uid");
        $stmt->execute([':id' => $deleteId, ':uid' => $userId]);
        $row = $stmt->fetch();

        if ($row) {
            $del = $pdo->prepare("DELETE FROM items WHERE id = :id AND user_id = :uid");
            $del->execute([':id' => $deleteId, ':uid' => $userId]);

            // Remove the image file too (only if it sits inside this project folder)
            $file = realpath(__DIR__ . '/' . $row['image_path']);
            if ($file && strpos($file, realpath(__DIR__)) === 0 && is_file($file)) {
                @unlink($file);
            }
            $message = 'Item deleted.';
        } else {
            $message = 'Item not found, or it is not yours.';
        }
    }
}

// ---- Load only this user's items ----
$stmt = $pdo->prepare("SELECT id, item_name, image_path FROM items
                       WHERE user_id = :uid
                       ORDER BY created_at DESC");
$stmt->execute([':uid' => $userId]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My items | Lost & Found</title>
    <link rel="stylesheet" href="app.css">
    <style>
        .card-wrap { position: relative; }
        .card-wrap .card { display: block; }
        .delete-form { margin: 8px 0 0; }
        .btn-delete {
            width: 100%;
            padding: 10px;
            border: 2px solid #b3261e;
            background: #fff;
            color: #b3261e;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
        }
        .btn-delete:hover { background: #b3261e; color: #fff; }
        .flash { padding: 12px 16px; border-radius: 10px; background: #e8f3ee; margin-bottom: 16px; }
    </style>
</head>
<body>
<div class="sheet">

<header class="top">
    <h1 class="greeting">My items</h1>
    <a href="dashboard.php" class="btn btn-logout">Back</a>
</header>

<main>
    <?php if ($message !== ''): ?>
        <p class="flash"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (!$items): ?>
        <p class="empty">You haven't uploaded any items yet. <a href="add-item.php">Add one</a>.</p>
    <?php else: ?>
        <section class="grid">
            <?php foreach ($items as $item): ?>
                <div class="card-wrap">
                    <a class="card" href="lostitem.php?id=<?= (int)$item['id'] ?>">
                        <img src="<?= e($item['image_path']) ?>" alt="<?= e($item['item_name']) ?>" loading="lazy">
                        <span class="card-name"><?= e($item['item_name']) ?></span>
                    </a>
                    <form class="delete-form" method="post" action="myitems.php"
                          onsubmit="return confirm('Delete this item? This cannot be undone.');">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                        <input type="hidden" name="delete_id" value="<?= (int)$item['id'] ?>">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>

</div>
</body>
</html>
