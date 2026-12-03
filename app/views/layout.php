<?php
// Shared page layout. $title and $content are set by each view.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'TourHub') ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <h1 class="brand">TourHub</h1>
    <nav>
        <a href="index.php">Tours</a>
        <?php if (currentUserId()): ?>
            <a href="index.php?r=bookings">My bookings</a>
            <a href="index.php?r=logout">Log out</a>
        <?php else: ?>
            <a href="index.php?r=login">Log in</a>
            <a href="index.php?r=register">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page">
    <?= $content ?? '' ?>
</main>
<footer class="footer">SENG 362 group project - TourHub</footer>
<script src="assets/app.js"></script>
</body>
</html>
