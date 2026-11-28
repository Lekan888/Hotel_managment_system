<?php
$insidePages=true; require_once __DIR__.'/../config/database.php'; $pageTitle='Reports'; require __DIR__.'/../includes/header.php';
$guestTotals=$pdo->query("SELECT g.guest_id,CONCAT(g.first_name,' ',g.last_name) guest_name,COALESCE(SUM(CASE WHEN p.payment_status='Completed' THEN p.amount ELSE 0 END),0) total_paid FROM guests g LEFT JOIN bookings b ON b.guest_id=g.guest_id LEFT JOIN payments p ON p.booking_id=b.booking_id GROUP BY g.guest_id,g.first_name,g.last_name ORDER BY total_paid DESC")->fetchAll();
$roomCounts=$pdo->query("SELECT r.room_type,COUNT(b.booking_id) booking_count FROM rooms r LEFT JOIN bookings b ON b.room_id=r.room_id GROUP BY r.room_type ORDER BY r.room_type")->fetchAll();
$totalPaid=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='Completed'")->fetchColumn();
?>
<div class="section-heading page-heading"><div><p class="eyebrow">PERFORMANCE & INSIGHTS</p><h1>Reports</h1><p class="muted">A quick view of payment activity and room demand.</p></div></div>
<div class="report-summary"><div class="panel summary-panel"><span class="eyebrow">COMPLETED PAYMENTS</span><strong>₦<?= number_format($totalPaid,0) ?></strong><small>Total recorded completed payments</small></div><div class="panel summary-panel"><span class="eyebrow">GUESTS IN REPORT</span><strong><?= count($guestTotals) ?></strong><small>Guests included in payment summary</small></div></div>
<div class="section-heading table-title"><div><p class="eyebrow">REPORT 01</p><h2>Total payments by guest</h2><p class="muted">Completed payments grouped by guest.</p></div></div>
<div class="panel table-panel"><div class="table-wrap"><table><thead><tr><th>Guest ID</th><th>Guest</th><th>Total paid</th></tr></thead><tbody><?php foreach($guestTotals as $r): ?><tr><td>#<?= e($r['guest_id']) ?></td><td><?= e($r['guest_name']) ?></td><td class="strong">₦<?= number_format((float)$r['total_paid'],0) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="section-heading table-title"><div><p class="eyebrow">REPORT 02</p><h2>Bookings by room type</h2><p class="muted">Number of booking records associated with each room type.</p></div></div>
<div class="panel table-panel"><div class="table-wrap"><table><thead><tr><th>Room type</th><th>Booking count</th></tr></thead><tbody><?php foreach($roomCounts as $r): ?><tr><td><?= e($r['room_type']) ?></td><td class="strong"><?= e($r['booking_count']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
