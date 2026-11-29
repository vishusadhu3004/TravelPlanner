<?php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
$userId = $_SESSION['user_id'];
$bookingId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT b.*, u.name AS user_name, u.email AS user_email
     FROM bookings b JOIN users u ON u.user_id = b.user_id
     WHERE b.booking_id = ? AND b.user_id = ?"
);
$stmt->execute([$bookingId, $userId]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: history.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM payments WHERE booking_id = ? ORDER BY payment_id DESC LIMIT 1");
$stmt->execute([$bookingId]);
$payment = $stmt->fetch();

function referenceLabel(PDO $pdo, string $type, int $refId): string {
    switch ($type) {
        case 'Hotel':
            $stmt = $pdo->prepare("SELECT CONCAT(hotel_name, ' — ', location) AS n FROM hotels WHERE hotel_id = ?");
            break;
        case 'Transport':
            $stmt = $pdo->prepare("SELECT CONCAT(type, ' - ', company_name, ' (', source, ' → ', destination, ')') AS n FROM transport WHERE transport_id = ?");
            break;
        case 'LocalTravel':
            $stmt = $pdo->prepare("SELECT CONCAT(vehicle_type, ' in ', location) AS n FROM local_travel WHERE vehicle_id = ?");
            break;
        case 'TourPackage':
            $stmt = $pdo->prepare("SELECT package_name AS n FROM tour_packages WHERE package_id = ?");
            break;
        default:
            return '—';
    }
    $stmt->execute([$refId]);
    $row = $stmt->fetch();
    return $row ? $row['n'] : '(item no longer available)';
}
$itemLabel = referenceLabel($pdo, $booking['booking_type'], $booking['reference_id']);

$numPersons     = max(1, (int)$booking['num_persons']);
$pricePerPerson = $booking['total_amount'] / $numPersons;

require_once __DIR__ . '/../includes/header.php';
?>

<div class="site-main" id="receipt">

<div class="invoice-head">
    <div>
        <span class="eyebrow">Tax Invoice / Bill</span>
        <h2 style="margin-bottom:4px;">Smart Tours &amp; Travels</h2>
        <p style="color:var(--muted); font-size:0.85rem; margin:0;">Ahmedabad, Gujarat, India</p>
    </div>
    <div class="invoice-meta">
        <div><span>Invoice No.</span> #<?php echo str_pad($booking['booking_id'], 6, '0', STR_PAD_LEFT); ?></div>
        <div><span>Date</span> <?php echo date('d M Y', strtotime($booking['booking_date'])); ?></div>
    </div>
</div>

<div class="budget-summary">
    <h3><?php echo htmlspecialchars($booking['booking_type']); ?> — <?php echo htmlspecialchars($itemLabel); ?></h3>
    <div class="stat-row">
        <div>
            <div class="label">Billed To</div>
            <div class="value" style="font-size:1rem;"><?php echo htmlspecialchars($booking['user_name']); ?></div>
        </div>
        <div>
            <div class="label">Persons</div>
            <div class="value" style="font-size:1.05rem;"><?php echo $numPersons; ?></div>
        </div>
        <div>
            <div class="label">Amount Paid</div>
            <div class="value">₹<?php echo number_format($booking['total_amount'], 2); ?></div>
        </div>
    </div>
    <div class="status-line under">✓ Payment <?php echo htmlspecialchars($booking['payment_status']); ?></div>
</div>

<table class="admin-table invoice-table">
    <tr><th>Description</th><th>Persons</th><th>Rate / Person</th><th>Amount</th></tr>
    <tr>
        <td><?php echo htmlspecialchars($booking['booking_type']); ?> — <?php echo htmlspecialchars($itemLabel); ?></td>
        <td><?php echo $numPersons; ?></td>
        <td>₹<?php echo number_format($pricePerPerson, 2); ?></td>
        <td>₹<?php echo number_format($booking['total_amount'], 2); ?></td>
    </tr>
    <tr class="invoice-total-row">
        <td colspan="3" style="text-align:right;"><strong>Total Amount</strong></td>
        <td><strong>₹<?php echo number_format($booking['total_amount'], 2); ?></strong></td>
    </tr>
</table>

<table class="admin-table" style="margin-top:22px;">
    <tr><th>Field</th><th>Detail</th></tr>
    <tr><td>Booking ID</td><td>#<?php echo $booking['booking_id']; ?></td></tr>
    <tr><td>Customer</td><td><?php echo htmlspecialchars($booking['user_name']); ?> (<?php echo htmlspecialchars($booking['user_email']); ?>)</td></tr>
    <tr><td>Booking Date</td><td><?php echo date('d M Y, H:i', strtotime($booking['booking_date'])); ?></td></tr>
    <tr><td>Booking Status</td><td><?php echo htmlspecialchars($booking['booking_status']); ?></td></tr>
    <?php if ($payment): ?>
    <tr><td>Transaction ID</td><td><?php echo htmlspecialchars($payment['transaction_id']); ?></td></tr>
    <tr><td>Payment Method</td><td><?php echo htmlspecialchars($payment['payment_method']); ?></td></tr>
    <tr><td>Payment Date</td><td><?php echo date('d M Y, H:i', strtotime($payment['payment_date'])); ?></td></tr>
    <?php endif; ?>
</table>

<p class="invoice-note no-print">This is a system-generated bill for demo purposes.</p>

<div style="margin-top:24px; display:flex; gap:12px;" class="no-print">
    <button onclick="window.print()">Download / Print Bill</button>
    <a href="history.php" class="btn btn-gold">Back to My Bookings</a>
</div>

</div>

<style>
@media print {
    .site-header, .site-footer, .no-print { display: none !important; }
    .site-main { box-shadow: none; margin: 0; }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
