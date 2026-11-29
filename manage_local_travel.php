<?php
require_once __DIR__ . '/../includes/admin_header.php';

$editRow = null;

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM local_travel WHERE vehicle_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_local_travel.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicleType   = trim($_POST['vehicle_type']);
    $driverName    = trim($_POST['driver_name']);
    $contactNo     = trim($_POST['contact_no']);
    $vehicleNumber = trim($_POST['vehicle_number']);
    $location      = trim($_POST['location']);
    $rentPerHour   = (float)$_POST['rent_per_hour'];
    $availability  = isset($_POST['availability']) ? 1 : 0;
    $vehicleId     = $_POST['vehicle_id'] ?? null;

    if ($vehicleId) {
        $stmt = $pdo->prepare(
            "UPDATE local_travel SET vehicle_type=?, driver_name=?, contact_no=?, vehicle_number=?, location=?, rent_per_hour=?, availability=?
             WHERE vehicle_id=?"
        );
        $stmt->execute([$vehicleType, $driverName, $contactNo, $vehicleNumber, $location, $rentPerHour, $availability, $vehicleId]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO local_travel (vehicle_type, driver_name, contact_no, vehicle_number, location, rent_per_hour, availability)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$vehicleType, $driverName, $contactNo, $vehicleNumber, $location, $rentPerHour, $availability]);
    }
    header("Location: manage_local_travel.php");
    exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM local_travel WHERE vehicle_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editRow = $stmt->fetch();
}

$rows = $pdo->query("SELECT * FROM local_travel ORDER BY vehicle_id DESC")->fetchAll();
?>

<h2>Manage Local Travel</h2>

<h3><?php echo $editRow ? 'Edit Vehicle' : 'Add New Vehicle'; ?></h3>
<form method="POST" action="manage_local_travel.php">
    <?php if ($editRow): ?>
        <input type="hidden" name="vehicle_id" value="<?php echo $editRow['vehicle_id']; ?>">
    <?php endif; ?>

    <label>Vehicle Type
        <input type="text" name="vehicle_type" value="<?php echo htmlspecialchars($editRow['vehicle_type'] ?? ''); ?>" placeholder="Cab, Auto, SUV, Scooter..." required>
    </label>
    <label>Driver Name
        <input type="text" name="driver_name" value="<?php echo htmlspecialchars($editRow['driver_name'] ?? ''); ?>">
    </label>
    <label>Contact No.
        <input type="text" name="contact_no" value="<?php echo htmlspecialchars($editRow['contact_no'] ?? ''); ?>">
    </label>
    <label>Vehicle Number
        <input type="text" name="vehicle_number" value="<?php echo htmlspecialchars($editRow['vehicle_number'] ?? ''); ?>">
    </label>
    <label>Location (city/destination)
        <input type="text" name="location" value="<?php echo htmlspecialchars($editRow['location'] ?? ''); ?>" required>
    </label>
    <label>Rent per Hour
        <input type="number" step="0.01" name="rent_per_hour" value="<?php echo htmlspecialchars($editRow['rent_per_hour'] ?? ''); ?>" required>
    </label>
    <label>
        <input type="checkbox" name="availability" style="width:auto; display:inline-block;" <?php echo (!$editRow || $editRow['availability']) ? 'checked' : ''; ?>>
        Available for hire
    </label>

    <button type="submit"><?php echo $editRow ? 'Update' : 'Add'; ?></button>
    <?php if ($editRow): ?><a href="manage_local_travel.php">Cancel</a><?php endif; ?>
</form>

<h3>Existing Vehicles</h3>
<table class="admin-table">
    <tr>
        <th>Type</th><th>Driver</th><th>Contact</th><th>Vehicle No.</th>
        <th>Location</th><th>Rent/Hour</th><th>Available</th><th>Actions</th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['vehicle_type']); ?></td>
        <td><?php echo htmlspecialchars($r['driver_name']); ?></td>
        <td><?php echo htmlspecialchars($r['contact_no']); ?></td>
        <td><?php echo htmlspecialchars($r['vehicle_number']); ?></td>
        <td><?php echo htmlspecialchars($r['location']); ?></td>
        <td>₹<?php echo number_format($r['rent_per_hour'], 2); ?></td>
        <td><?php echo $r['availability'] ? 'Yes' : 'No'; ?></td>
        <td>
            <a href="manage_local_travel.php?edit=<?php echo $r['vehicle_id']; ?>">Edit</a> |
            <a href="manage_local_travel.php?delete=<?php echo $r['vehicle_id']; ?>"
               onclick="return confirm('Delete this vehicle?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
