<?php
require_once __DIR__ . '/../includes/admin_header.php';

$editRow = null;

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM transport WHERE transport_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_transport.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type          = $_POST['type'];
    $companyName   = trim($_POST['company_name']);
    $seatNumber    = trim($_POST['seat_number']);
    $source        = trim($_POST['source']);
    $destination   = trim($_POST['destination']);
    $departureTime = $_POST['departure_time'];
    $price         = (float)$_POST['price'];
    $availableSeats = (int)$_POST['available_seats'];
    $transportId   = $_POST['transport_id'] ?? null;

    if ($transportId) {
        $stmt = $pdo->prepare(
            "UPDATE transport SET type=?, company_name=?, seat_number=?, source=?, destination=?, departure_time=?, price=?, available_seats=?
             WHERE transport_id=?"
        );
        $stmt->execute([$type, $companyName, $seatNumber, $source, $destination, $departureTime, $price, $availableSeats, $transportId]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO transport (type, company_name, seat_number, source, destination, departure_time, price, available_seats)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$type, $companyName, $seatNumber, $source, $destination, $departureTime, $price, $availableSeats]);
    }
    header("Location: manage_transport.php");
    exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM transport WHERE transport_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editRow = $stmt->fetch();
}

$rows = $pdo->query("SELECT * FROM transport ORDER BY transport_id DESC")->fetchAll();
?>

<h2>Manage Transport</h2>

<h3><?php echo $editRow ? 'Edit Transport' : 'Add New Transport'; ?></h3>
<form method="POST" action="manage_transport.php">
    <?php if ($editRow): ?>
        <input type="hidden" name="transport_id" value="<?php echo $editRow['transport_id']; ?>">
    <?php endif; ?>

    <label>Type
        <select name="type">
            <?php foreach (['Flight','Train','Bus'] as $t): ?>
                <option value="<?php echo $t; ?>" <?php echo ($editRow['type'] ?? '') === $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Company Name
        <input type="text" name="company_name" value="<?php echo htmlspecialchars($editRow['company_name'] ?? ''); ?>">
    </label>
    <label>Seat Number (optional, for a specific ticket)
        <input type="text" name="seat_number" value="<?php echo htmlspecialchars($editRow['seat_number'] ?? ''); ?>">
    </label>
    <label>Source
        <input type="text" name="source" value="<?php echo htmlspecialchars($editRow['source'] ?? ''); ?>" required>
    </label>
    <label>Destination
        <input type="text" name="destination" value="<?php echo htmlspecialchars($editRow['destination'] ?? ''); ?>" required>
    </label>
    <label>Departure Time
        <input type="datetime-local" name="departure_time" value="<?php echo isset($editRow['departure_time']) ? date('Y-m-d\TH:i', strtotime($editRow['departure_time'])) : ''; ?>">
    </label>
    <label>Price
        <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($editRow['price'] ?? ''); ?>" required>
    </label>
    <label>Available Seats
        <input type="number" name="available_seats" value="<?php echo htmlspecialchars($editRow['available_seats'] ?? '0'); ?>">
    </label>

    <button type="submit"><?php echo $editRow ? 'Update' : 'Add'; ?></button>
    <?php if ($editRow): ?><a href="manage_transport.php">Cancel</a><?php endif; ?>
</form>

<h3>Existing Transport Options</h3>
<table class="admin-table">
    <tr>
        <th>Type</th><th>Company</th><th>Source</th><th>Destination</th>
        <th>Departure</th><th>Price</th><th>Seats</th><th>Actions</th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['type']); ?></td>
        <td><?php echo htmlspecialchars($r['company_name']); ?></td>
        <td><?php echo htmlspecialchars($r['source']); ?></td>
        <td><?php echo htmlspecialchars($r['destination']); ?></td>
        <td><?php echo $r['departure_time'] ? date('d M Y H:i', strtotime($r['departure_time'])) : '—'; ?></td>
        <td>₹<?php echo number_format($r['price'], 2); ?></td>
        <td><?php echo (int)$r['available_seats']; ?></td>
        <td>
            <a href="manage_transport.php?edit=<?php echo $r['transport_id']; ?>">Edit</a> |
            <a href="manage_transport.php?delete=<?php echo $r['transport_id']; ?>"
               onclick="return confirm('Delete this transport option?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
