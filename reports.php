<?php
require_once __DIR__ . '/../includes/admin_header.php';

$totalRevenue = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status = 'Success'")->fetchColumn();
$pendingPayments = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE payment_status = 'Pending'")->fetchColumn();

$byType = $pdo->query(
    "SELECT booking_type, COUNT(*) AS cnt, COALESCE(SUM(total_amount),0) AS total
     FROM bookings GROUP BY booking_type"
)->fetchAll();

$topDestinations = $pdo->query(
    "SELECT destination, COUNT(*) AS trip_count
     FROM trips GROUP BY destination ORDER BY trip_count DESC LIMIT 5"
)->fetchAll();

$monthlyBookings = $pdo->query(
    "SELECT DATE_FORMAT(booking_date, '%Y-%m') AS month, COUNT(*) AS cnt
     FROM bookings GROUP BY month ORDER BY month DESC LIMIT 6"
)->fetchAll();
?>

<h2>Reports</h2>

<div class="stat-grid">
    <div class="stat-card"><h3>₹<?php echo number_format($totalRevenue, 2); ?></h3><p>Total Revenue (Paid)</p></div>
    <div class="stat-card"><h3>₹<?php echo number_format($pendingPayments, 2); ?></h3><p>Pending Payments</p></div>
</div>

<h3>Bookings by Type</h3>
<table class="admin-table">
    <tr><th>Type</th><th>Count</th><th>Total Amount</th></tr>
    <?php foreach ($byType as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['booking_type']); ?></td>
        <td><?php echo (int)$r['cnt']; ?></td>
        <td>₹<?php echo number_format($r['total'], 2); ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$byType): ?><tr><td colspan="3">No bookings yet.</td></tr><?php endif; ?>
</table>

<h3>Top Destinations (by trips planned)</h3>
<table class="admin-table">
    <tr><th>Destination</th><th>Trips Planned</th></tr>
    <?php foreach ($topDestinations as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['destination']); ?></td>
        <td><?php echo (int)$r['trip_count']; ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$topDestinations): ?><tr><td colspan="2">No trips planned yet.</td></tr><?php endif; ?>
</table>

<h3>Bookings per Month</h3>
<table class="admin-table">
    <tr><th>Month</th><th>Bookings</th></tr>
    <?php foreach ($monthlyBookings as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['month']); ?></td>
        <td><?php echo (int)$r['cnt']; ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$monthlyBookings): ?><tr><td colspan="2">No data yet.</td></tr><?php endif; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
