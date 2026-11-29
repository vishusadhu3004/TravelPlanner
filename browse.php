<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/booking_helper.php';

// --- Book ticket (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['transport_id'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../auth/login.php");
        exit;
    }
    $transportId = (int)$_POST['transport_id'];

    $stmt = $pdo->prepare("SELECT * FROM transport WHERE transport_id = ? AND available_seats > 0");
    $stmt->execute([$transportId]);
    $t = $stmt->fetch();

    if ($t) {
        // Reduce seat count and create booking
        $pdo->prepare("UPDATE transport SET available_seats = available_seats - 1 WHERE transport_id = ?")->execute([$transportId]);
        createBookingAndRedirect($pdo, $_SESSION['user_id'], 'Transport', $transportId, (float)$t['price']);
    }
}

// --- Search / filter ---
$source      = trim($_GET['source'] ?? '');
$destination = trim($_GET['destination'] ?? '');
$type        = trim($_GET['type'] ?? '');

$sql = "SELECT * FROM transport WHERE available_seats > 0";
$params = [];
if ($source !== '') { $sql .= " AND source LIKE ?"; $params[] = "%$source%"; }
if ($destination !== '') { $sql .= " AND destination LIKE ?"; $params[] = "%$destination%"; }
if ($type !== '') { $sql .= " AND type = ?"; $params[] = $type; }
$sql .= " ORDER BY departure_time ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="site-main page-wide">

<span class="eyebrow">Flights, Trains &amp; Buses</span>
<h2 style="margin-bottom:20px;">Transport</h2>

<form method="GET" action="browse.php" style="display:flex; gap:14px; flex-wrap:wrap; align-items:flex-end; margin-bottom:10px;">
    <label style="flex:1; min-width:160px;">From
        <input type="text" name="source" placeholder="Delhi, Mumbai..." value="<?php echo htmlspecialchars($source); ?>">
    </label>
    <label style="flex:1; min-width:160px;">To
        <input type="text" name="destination" placeholder="Goa, Manali..." value="<?php echo htmlspecialchars($destination); ?>">
    </label>
    <label style="min-width:150px;">Type
        <select name="type">
            <option value="">Any</option>
            <?php foreach (['Flight','Train','Bus'] as $tp): ?>
                <option value="<?php echo $tp; ?>" <?php echo $type === $tp ? 'selected' : ''; ?>><?php echo $tp; ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Search</button>
</form>

<div class="route-divider"><span class="line"></span><span class="line"></span></div>

<?php if (!$rows): ?>
    <p style="color:var(--muted);">No transport options match your search.</p>
<?php else: ?>
    <div class="option-group">
        <?php foreach ($rows as $t): ?>
            <div class="option-row" style="align-items:center;">
                <label style="flex:2;">
                    <span>
                        <strong><?php echo htmlspecialchars($t['type']); ?> · <?php echo htmlspecialchars($t['company_name']); ?></strong><br>
                        <small style="color:var(--muted);">
                            <?php echo htmlspecialchars($t['source']); ?> → <?php echo htmlspecialchars($t['destination']); ?>
                            <?php if ($t['departure_time']): ?> · Departs <?php echo date('d M, H:i', strtotime($t['departure_time'])); ?><?php endif; ?>
                            · <?php echo (int)$t['available_seats']; ?> seats left
                        </small>
                    </span>
                </label>
                <form method="POST" action="browse.php" style="display:flex; gap:8px; align-items:center;">
                    <input type="hidden" name="transport_id" value="<?php echo $t['transport_id']; ?>">
                    <strong>₹<?php echo number_format($t['price'], 2); ?></strong>
                    <button type="submit">Book Ticket</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
