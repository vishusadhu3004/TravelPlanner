<?php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
$userId = $_SESSION['user_id'];

// --- Cancel booking ---
if (isset($_GET['cancel'])) {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
    $stmt->execute([$_GET['cancel'], $userId]);
    $b = $stmt->fetch();

    if ($b && $b['booking_status'] !== 'Cancelled') {
        $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE booking_id = ?")->execute([$b['booking_id']]);

        // If it was already paid, mark the payment refunded
        if ($b['payment_status'] === 'Paid') {
            $pdo->prepare("UPDATE bookings SET payment_status = 'Refunded' WHERE booking_id = ?")->execute([$b['booking_id']]);
            $pdo->prepare("UPDATE payments SET payment_status = 'Refunded' WHERE booking_id = ?")->execute([$b['booking_id']]);
        }
    }
    header("Location: history.php?cancelled=1");
    exit;
}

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

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date DESC");
$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();

// Which of this user's bookings already have feedback?
$stmt = $pdo->prepare("SELECT booking_id FROM feedback WHERE user_id = ?");
$stmt->execute([$userId]);
$feedbackDone = array_column($stmt->fetchAll(), 'booking_id');

require_once __DIR__ . '/../includes/header.php';
?>

<div class="site-main page-wide">

<span class="eyebrow">Your Trips</span>
<h2 style="margin-bottom:20px;">My Bookings</h2>

<?php if (isset($_GET['paid'])): ?>
    <p class="alert alert-success">Payment successful! Your booking is confirmed.</p>
<?php endif; ?>
<?php if (isset($_GET['cancelled'])): ?>
    <p class="alert alert-success">Booking cancelled.</p>
<?php endif; ?>

<?php if (!$bookings): ?>
    <p style="color:var(--muted);">You haven't booked anything yet.
        Try <a href="../modules/hotels/browse.php">hotels</a>,
        <a href="../modules/transport/browse.php">transport</a>,
        <a href="../modules/local_travel/browse.php">local travel</a>, or
        <a href="../modules/packages/browse.php">tour packages</a>.</p>
<?php else: ?>
    <table class="admin-table">
        <tr>
            <th>Type</th><th>Item</th><th>Amount</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th>
        </tr>
        <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?php echo htmlspecialchars($b['booking_type']); ?></td>
            <td><?php echo htmlspecialchars(referenceLabel($pdo, $b['booking_type'], $b['reference_id'])); ?></td>
            <td>₹<?php echo number_format($b['total_amount'], 2); ?></td>
            <td><?php echo htmlspecialchars($b['payment_status']); ?></td>
            <td><?php echo htmlspecialchars($b['booking_status']); ?></td>
            <td><?php echo date('d M Y', strtotime($b['booking_date'])); ?></td>
            <td>
                <?php if ($b['payment_status'] === 'Pending'): ?>
                    <a href="../payments/pay.php?booking_id=<?php echo $b['booking_id']; ?>">Pay Now</a> |
                <?php endif; ?>
                <?php if ($b['payment_status'] === 'Paid'): ?>
                    <a href="receipt.php?id=<?php echo $b['booking_id']; ?>">Receipt</a> |
                <?php endif; ?>
                <?php if ($b['booking_status'] !== 'Cancelled'): ?>
                    <a href="history.php?cancel=<?php echo $b['booking_id']; ?>"
                       onclick="return confirm('Cancel this booking?');">Cancel</a> |
                <?php endif; ?>
                <?php if ($b['payment_status'] === 'Paid' && !in_array($b['booking_id'], $feedbackDone)): ?>
                    <a href="../feedback/submit.php?booking_id=<?php echo $b['booking_id']; ?>">Leave Feedback</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
