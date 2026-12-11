<?php
use App\Support\Flash;
use App\Support\Security;
$flash = Flash::get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Security::e($pageTitle ?? 'BabySit System'); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a href="index.php?route=home" class="logo">BabySit System</a>
        <nav class="menu">
            <a href="index.php?route=home">Home</a>
            <?php if (empty($_SESSION['user_id'])): ?>
                <a href="index.php?route=login">Login</a>
                <a href="index.php?route=register" class="btn-green">Signup</a>
            <?php else: ?>
                <?php if (($_SESSION['role'] ?? '') === 'parent'): ?>
                    <a href="index.php?route=bookings">Bookings</a>
                <?php elseif (($_SESSION['role'] ?? '') === 'sitter'): ?>
                    <a href="index.php?route=dashboard">Dashboard</a>
                <?php endif; ?>
                <a href="index.php?route=logout">Logout (<?php echo Security::e($_SESSION['username'] ?? ''); ?>)</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="msg <?php echo $flash['type'] === 'success' ? 'msg-ok' : 'msg-err'; ?>">
            <?php echo Security::e($flash['msg']); ?>
        </div>
    <?php endif; ?>