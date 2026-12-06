<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require __DIR__ . '/db.php';

// Edit these to your own details
$contactEmail = 'lostandfound@example.com';
$contactPhone = '+254 700 000 000';
$contactPlace = 'Kutus, Kirinyaga County, Kenya';
$instagramUrl = 'https://www.instagram.com/your_page_here/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Lost & Found</title>
    <link rel="stylesheet" href="about.css">
</head>
<body>

<!-- Top navigation -->
<nav class="nav">
    <div class="nav-links">
        <a href="dashboard.php">Home</a>
        <a href="about.php" class="current">About</a>
        <a href="add-item.php">Add items</a>
        <a href="myitems.php">My items</a>
    </div>
    <a href="logout.php" class="nav-logout">Logout</a>
</nav>

<!-- Hero -->
<header class="hero">
    <div class="hero-text">
        <h1>Lost it?<br>Found it.</h1>
        <p>A simple place where lost things and the people who find them meet.</p>
    </div>
</header>

<!-- Intro -->
<section class="intro">
    <p>
        Welcome to <strong>Lost &amp; Found</strong>, a community board for
        <strong>posting</strong> and <strong>finding</strong> lost belongings.
        Here is how the system works:
    </p>
</section>

<!-- How it works: 4 steps -->
<section class="steps">
    <div class="step">
        <div class="icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
        </div>
        <h3>Create an account</h3>
        <hr>
        <p>Sign up and log in. Only registered members can post items or see contact details.</p>
    </div>
    <div class="step">
        <div class="icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 17l-5-5-9 7"/></svg>
        </div>
        <h3>Add an item</h3>
        <hr>
        <p>Found something? Click “Add items”, upload a picture, give it a name and leave your contact.</p>
    </div>
    <div class="step">
        <div class="icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
        </div>
        <h3>Search</h3>
        <hr>
        <p>Lost something? Type a word in the search bar on the dashboard, such as “bag” or “keys”.</p>
    </div>
    <div class="step">
        <div class="icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
        </div>
        <h3>Get in touch</h3>
        <hr>
        <p>Open an item to see who posted it and how to reach them, then arrange to collect your belongings.</p>
    </div>
</section>

<!-- Split section: picture + text -->
<section class="split">
    <div class="split-img" role="img" aria-label="Picture for the about section"></div>
    <div class="split-text">
        <h2>About the system</h2>
        <p>
            Every day people lose phones, keys, bags and documents, and every day
            other people find them. Lost &amp; Found connects the two.
        </p>
        <p>
            When you add an item, it appears on the dashboard for everyone to see,
            newest first. The person who lost it can search for it and contact you
            directly using the details you provided.
        </p>
        <p>
            You stay in control of what you post. Open <a href="myitems.php">My items</a>
            to see everything you have uploaded, and delete an item once it has been
            returned to its owner so the board stays tidy.
        </p>
    </div>
</section>

<!-- Quote + Instagram badge -->
<section class="quote">
    <a class="badge" href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener" aria-label="Instagram">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" class="dot"/></svg>
    </a>
    <p>Something small to you can be everything to someone else. Help it find its way home.</p>
    <hr>
</section>

<!-- Contact information -->
<section class="contact" id="contact">
    <h2>Contact us</h2>
    <div class="contact-grid">
        <div>
            <span class="label">Email</span>
            <a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a>
        </div>
        <div>
            <span class="label">Phone</span>
            <a href="tel:<?= e(preg_replace('/\s+/', '', $contactPhone)) ?>"><?= e($contactPhone) ?></a>
        </div>
        <div>
            <span class="label">Location</span>
            <span><?= e($contactPlace) ?></span>
        </div>
    </div>
</section>

<!-- Footer with Instagram link -->
<footer class="footer">
    <a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener">Follow us on Instagram &rsaquo;</a>
</footer>

</body>
</html>
