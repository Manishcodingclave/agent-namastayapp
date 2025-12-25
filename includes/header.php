<?php
declare(strict_types=1);

// Allows pages to override the HTML title tag.
$pageTitle = $pageTitle ?? 'Namastays App';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1 class="logo">Namastays</h1>
        <nav class="nav">
            <a href="/">Home</a>
            <a href="/about.php">About</a>
            <a href="/contact.php">Contact</a>
        </nav>
    </div>
</header>
<main class="container">
