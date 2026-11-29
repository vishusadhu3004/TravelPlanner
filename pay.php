<?php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
$userId = $_SESSION['user_id'];

$bookingId = (int)($_GET['booking_id'] ?? $_POST['booking_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
$stmt->execute([$bookingId, $userId]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: ../bookings/history.php");
    exit;
}

// Helper: human-readable name for the booked item (same convention as admin panel)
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

$errors = [];

// Already paid - just show confirmation
if ($booking['payment_status'] === 'Paid') {
    $alreadyPaid = true;
} else {
    $alreadyPaid = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_method'])) {
        $method = $_POST['payment_method'];
        $valid = ['Credit Card', 'Debit Card', 'UPI', 'Net Banking'];

        if (!in_array($method, $valid, true)) {
            $errors[] = "Please choose a valid payment method.";
        } else {
            $transactionId = 'TXN' . strtoupper(bin2hex(random_bytes(5)));

            $stmt = $pdo->prepare(
                "INSERT INTO payments (booking_id, payment_method, transaction_id, amount, payment_status)
                 VALUES (?, ?, ?, ?, 'Success')"
            );
            $stmt->execute([$bookingId, $method, $transactionId, $booking['total_amount']]);

            $pdo->prepare("UPDATE bookings SET payment_status = 'Paid' WHERE booking_id = ?")->execute([$bookingId]);

            header("Location: ../bookings/history.php?paid=1");
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="site-main">

<span class="eyebrow">Secure Checkout</span>
<h2 style="margin-bottom:20px;">Make Payment</h2>

<div class="budget-summary">
    <h3><?php echo htmlspecialchars($booking['booking_type']); ?> Booking</h3>
    <div style="font-size:0.9rem; color:rgba(255,255,255,0.8); margin-bottom:16px;">
        <?php echo htmlspecialchars($itemLabel); ?>
    </div>
    <div class="stat-row">
        <div>
            <div class="label">Persons</div>
            <div class="value" style="font-size:1.05rem;"><?php echo (int)$booking['num_persons']; ?></div>
        </div>
        <div>
            <div class="label">Amount Due</div>
            <div class="value">₹<?php echo number_format($booking['total_amount'], 2); ?></div>
        </div>
        <div>
            <div class="label">Booking Status</div>
            <div class="value" style="font-size:1rem;"><?php echo htmlspecialchars($booking['booking_status']); ?></div>
        </div>
    </div>
</div>

<?php if ($alreadyPaid): ?>
    <p class="alert alert-success">This booking has already been paid for. <a href="../bookings/history.php">View your bookings</a>.</p>
<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?><li><?php echo htmlspecialchars($err); ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="pay.php?booking_id=<?php echo $bookingId; ?>">
        <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">

        <label>Payment Method
            <select name="payment_method" required>
                <option value="">Select a method</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Debit Card">Debit Card</option>
                <option value="UPI">UPI</option>
                <option value="Net Banking">Net Banking</option>
            </select>
        </label>

        <label>Card / UPI Reference (demo only — not stored)
            <input type="text" placeholder="•••• •••• •••• 4242 or name@upi">
        </label>

        <button type="submit">Pay ₹<?php echo number_format($booking['total_amount'], 2); ?></button>
    </form>

<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
