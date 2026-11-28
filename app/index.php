<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
$stats = [];
foreach (['Guests'=>'guests','Rooms'=>'rooms','Bookings'=>'bookings','Payments'=>'payments'] as $label=>$table) {
    $stats[$label] = (int)$pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}
$recent = $pdo->query("SELECT b.booking_id, CONCAT(g.first_name,' ',g.last_name) AS guest_name, r.room_number, b.check_in_date, b.check_out_date, b.booking_status FROM bookings b JOIN guests g ON g.guest_id=b.guest_id JOIN rooms r ON r.room_id=b.room_id ORDER BY b.booking_id DESC LIMIT 6")->fetchAll();
$revenue = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='Completed'")->fetchColumn();
$availableRooms = (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE room_status='Available'")->fetchColumn();
?>
<div class="welcome-row"><div><p class="eyebrow gold">WELCOME BACK</p><h1>Good to see you.</h1><p class="muted">Here’s what’s happening at your hotel today.</p></div><div class="date-chip">⌁ &nbsp; Hotel operations overview</div></div>
<div class="stats-grid">
    <article class="stat-card"><div class="stat-top"><span>Total guests</span><span class="stat-icon">♙</span></div><strong><?= number_format($stats['Guests']) ?></strong><small>Registered guests</small></article>
    <article class="stat-card"><div class="stat-top"><span>Total rooms</span><span class="stat-icon">▤</span></div><strong><?= number_format($stats['Rooms']) ?></strong><small><?= $availableRooms ?> currently available</small></article>
    <article class="stat-card"><div class="stat-top"><span>Total bookings</span><span class="stat-icon">▣</span></div><strong><?= number_format($stats['Bookings']) ?></strong><small>All booking records</small></article>
    <article class="stat-card"><div class="stat-top"><span>Completed payments</span><span class="stat-icon">＄</span></div><strong>₦<?= number_format($revenue, 0) ?></strong><small>Recorded completed payments</small></article>
</div>
<div class="section-heading"><div><p class="eyebrow">ACTIVITY</p><h2>Recent bookings</h2></div><a class="text-link" href="pages/bookings.php">View all bookings →</a></div>
<div class="panel table-panel"><div class="table-wrap"><table><thead><tr><th>Booking</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="6" class="empty">No bookings found yet.</td></tr><?php endif; ?>
<?php foreach ($recent as $row): ?><tr><td class="strong">#<?= e($row['booking_id']) ?></td><td><?= e($row['guest_name']) ?></td><td>Room <?= e($row['room_number']) ?></td><td><?= e($row['check_in_date']) ?></td><td><?= e($row['check_out_date']) ?></td><td><span class="status <?= statusClass($row['booking_status']) ?>"><?= e($row['booking_status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="quick-links"><a href="pages/guests.php">＋ Add a guest</a><a href="pages/bookings.php">＋ Create a booking</a><a href="pages/payments.php">＋ Record a payment</a></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
