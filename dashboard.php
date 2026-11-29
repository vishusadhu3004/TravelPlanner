<?php
require_once __DIR__ . '/../includes/admin_header.php';

$counts = [];
$counts['users']      = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$counts['hotels']     = $pdo->query("SELECT COUNT(*) FROM hotels")->fetchColumn();
$counts['transport']  = $pdo->query("SELECT COUNT(*) FROM transport")->fetchColumn();
$counts['packages']   = $pdo->query("SELECT COUNT(*) FROM tour_packages")->fetchColumn();
$counts['bookings']   = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$counts['revenue']    = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status = 'Success'")->fetchColumn();
?>

<h2>Dashboard</h2>

<div class="stat-grid">
    <div class="stat-card"><h3><?php echo $counts['users']; ?></h3><p>Users</p></div>
    <div class="stat-card"><h3><?php echo $counts['hotels']; ?></h3><p>Hotels</p></div>
    <div class="stat-card"><h3><?php echo $counts['transport']; ?></h3><p>Transport Options</p></div>
    <div class="stat-card"><h3><?php echo $counts['packages']; ?></h3><p>Tour Packages</p></div>
    <div class="stat-card"><h3><?php echo $counts['bookings']; ?></h3><p>Bookings</p></div>
    <div class="stat-card"><h3>₹<?php echo number_format($counts['revenue'], 2); ?></h3><p>Revenue</p></div>
</div>

<p>Use the nav above to manage users, hotels, transport, packages, and bookings.</p>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
