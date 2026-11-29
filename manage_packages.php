<?php
require_once __DIR__ . '/../includes/admin_header.php';

$editRow = null;

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM tour_packages WHERE package_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_packages.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['package_name']);
    $destination = trim($_POST['destination']);
    $days        = (int)$_POST['days'];
    $price       = (float)$_POST['package_price'];
    $description = trim($_POST['description']);
    $discount    = (float)$_POST['discount'];
    $packageId   = $_POST['package_id'] ?? null;

    if ($packageId) {
        $stmt = $pdo->prepare(
            "UPDATE tour_packages SET package_name=?, destination=?, days=?, package_price=?, description=?, discount=?
             WHERE package_id=?"
        );
        $stmt->execute([$name, $destination, $days, $price, $description, $discount, $packageId]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO tour_packages (package_name, destination, days, package_price, description, discount)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $destination, $days, $price, $description, $discount]);
    }
    header("Location: manage_packages.php");
    exit;
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM tour_packages WHERE package_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editRow = $stmt->fetch();
}

$rows = $pdo->query("SELECT * FROM tour_packages ORDER BY package_id DESC")->fetchAll();
?>

<h2>Manage Tour Packages</h2>

<h3><?php echo $editRow ? 'Edit Package' : 'Add New Package'; ?></h3>
<form method="POST" action="manage_packages.php">
    <?php if ($editRow): ?>
        <input type="hidden" name="package_id" value="<?php echo $editRow['package_id']; ?>">
    <?php endif; ?>

    <label>Package Name
        <input type="text" name="package_name" value="<?php echo htmlspecialchars($editRow['package_name'] ?? ''); ?>" required>
    </label>
    <label>Destination
        <input type="text" name="destination" value="<?php echo htmlspecialchars($editRow['destination'] ?? ''); ?>" required>
    </label>
    <label>Days
        <input type="number" name="days" min="1" value="<?php echo htmlspecialchars($editRow['days'] ?? '1'); ?>" required>
    </label>
    <label>Package Price
        <input type="number" step="0.01" name="package_price" value="<?php echo htmlspecialchars($editRow['package_price'] ?? ''); ?>" required>
    </label>
    <label>Discount % (optional)
        <input type="number" step="0.01" name="discount" value="<?php echo htmlspecialchars($editRow['discount'] ?? '0'); ?>">
    </label>
    <label>Description
        <textarea name="description" rows="3"><?php echo htmlspecialchars($editRow['description'] ?? ''); ?></textarea>
    </label>

    <button type="submit"><?php echo $editRow ? 'Update' : 'Add'; ?></button>
    <?php if ($editRow): ?><a href="manage_packages.php">Cancel</a><?php endif; ?>
</form>

<h3>Existing Packages</h3>
<table class="admin-table">
    <tr>
        <th>Name</th><th>Destination</th><th>Days</th><th>Price</th><th>Discount</th><th>Actions</th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['package_name']); ?></td>
        <td><?php echo htmlspecialchars($r['destination']); ?></td>
        <td><?php echo (int)$r['days']; ?></td>
        <td>₹<?php echo number_format($r['package_price'], 2); ?></td>
        <td><?php echo $r['discount'] > 0 ? $r['discount'] . '%' : '—'; ?></td>
        <td>
            <a href="manage_packages.php?edit=<?php echo $r['package_id']; ?>">Edit</a> |
            <a href="manage_packages.php?delete=<?php echo $r['package_id']; ?>"
               onclick="return confirm('Delete this package?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
