<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/functions.php';
$current = basename($_SERVER['PHP_SELF']);
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>GrandStay Hotel</title>
    <link rel="stylesheet" href="<?= isset($insidePages) && $insidePages ? '../' : '' ?>assets/css/style.css">
    <script defer src="<?= isset($insidePages) && $insidePages ? '../' : '' ?>assets/js/app.js"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= isset($insidePages) && $insidePages ? '../index.php' : 'index.php' ?>"><span class="brand-mark">G</span><span>GRANDSTAY<small>HOTEL MANAGEMENT</small></span></a>
        <div class="nav-label">WORKSPACE</div>
        <?php $base = isset($insidePages) && $insidePages ? '../' : ''; ?>
        <nav class="nav-links">
            <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="<?= $base ?>index.php"><span>▦</span> Dashboard</a>
            <div class="nav-label">MANAGEMENT</div>
            <?php foreach ([['guests.php','Guests','♙'],['rooms.php','Rooms','▤'],['bookings.php','Bookings','▣'],['payments.php','Payments','＄'],['check_ins.php','Check-ins','↳'],['check_outs.php','Check-outs','↗'],['staffs.php','Staff','♧']] as [$file,$label,$icon]): ?>
                <a class="<?= $current === $file ? 'active' : '' ?>" href="<?= $base ?>pages/<?= $file ?>"><span><?= $icon ?></span> <?= $label ?></a>
            <?php endforeach; ?>
            <div class="nav-label">INSIGHTS</div>
            <a class="<?= $current === 'reports.php' ? 'active' : '' ?>" href="<?= $base ?>pages/reports.php"><span>▥</span> Reports</a>
        </nav>
        <div class="sidebar-bottom"><div class="online-dot"></div><span>System connected</span><small>Local environment</small></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">☰</button><div><span class="eyebrow">HOTEL OPERATIONS</span><strong><?= isset($pageTitle) ? e($pageTitle) : 'Overview' ?></strong></div><div class="topbar-right"><span class="live-dot"></span> Live workspace <span class="avatar">L</span></div></header>
        <section class="content">
            <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
