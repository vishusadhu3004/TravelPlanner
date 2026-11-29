<?php
require_once __DIR__ . '/../includes/admin_header.php';

// --- UPDATE STATUS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET booking_status = ?, payment_status = ? WHERE booking_id = ?");
    $stmt->execute([$_POST['booking_status'], $_POST['payment_status'], $_POST['booking_id']]);
    header("Location: manage_bookings.php");
    exit;
}

$bookings = $pdo->query(
    "SELECT b.*, u.name AS user_name, u.email AS user_email
     FROM bookings b
     JOIN users u ON u.user_id = b.user_id
     ORDER BY b.booking_date DESC"
)->fetchAll();

// Helper: look up a human-readable name for the booked item
function referenceName($pdo, $type, $refId) {
    switch ($type) {
        case 'Hotel':
            $stmt = $pdo->prepare("SELECT hotel_name AS n FROM hotels WHERE hotel_id = ?");
            break;
        case 'Transport':
            $stmt = $pdo->prepare("SELECT CONCAT(type, ' - ', company_name) AS n FROM transport WHERE transport_id = ?");
            break;
        case 'LocalTravel':
            $stmt = $pdo->prepare("SELECT CONCAT(vehicle_type, ' (', vehicle_number, ')') AS n FROM local_travel WHERE vehicle_id = ?");
            break;
        case 'TourPackage':
            $stmt = $pdo->prepare("SELECT package_name AS n FROM tour_packages WHERE package_id = ?");
            break;
        default:
            return '—';
    }
    $stmt->execute([$refId]);
    $row = $stmt->fetch();
    return $row ? $row['n'] : '(deleted)';
}
?>

<h2>Manage Bookings</h2>

<table class="admin-table">
    <tr>
        <th>User</th><th>Type</th><th>Item</th><th>Persons</th><th>Amount</th>
        <th>Payment</th><th>Status</th><th>Date</th><th>Update</th>
    </tr>
    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?php echo htmlspecialchars($b['user_name']); ?><br><small><?php echo htmlspecialchars($b['user_email']); ?></small></td>
        <td><?php echo htmlspecialchars($b['booking_type']); ?></td>
        <td><?php echo htmlspecialchars(referenceName($pdo, $b['booking_type'], $b['reference_id'])); ?></td>
        <td><?php echo (int)($b['num_persons'] ?? 1); ?></td>
        <td>₹<?php echo number_format($b['total_amount'], 2); ?></td>
        <td><?php echo htmlspecialchars($b['payment_status']); ?></td>
        <td><?php echo htmlspecialchars($b['booking_status']); ?></td>
        <td><?php echo date('d M Y', strtotime($b['booking_date'])); ?></td>
        <td>
            <form method="POST" action="manage_bookings.php" style="display:flex; gap:4px; align-items:center;">
                <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                <select name="booking_status">
                    <?php foreach (['Confirmed','Cancelled','Completed'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $b['booking_status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="payment_status">
                    <?php foreach (['Pending','Paid','Refunded'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $b['payment_status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Save</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$bookings): ?>
        <tr><td colspan="9">No bookings yet.</td></tr>
    <?php endif; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
