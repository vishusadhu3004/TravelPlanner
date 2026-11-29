<?php
require_once __DIR__ . '/../includes/admin_header.php';

$editHotel = null;

// --- DELETE ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM hotels WHERE hotel_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_hotels.php");
    exit;
}

// --- ADD or UPDATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotelName    = trim($_POST['hotel_name']);
    $location     = trim($_POST['location']);
    $starRating   = (int)$_POST['star_rating'];
    $roomType     = trim($_POST['room_type']);
    $price        = (float)$_POST['price_per_night'];
    $availability = (int)$_POST['availability'];
    $hotelId      = $_POST['hotel_id'] ?? null;

    if ($hotelId) {
        $stmt = $pdo->prepare(
            "UPDATE hotels SET hotel_name=?, location=?, star_rating=?, room_type=?, price_per_night=?, availability=?
             WHERE hotel_id=?"
        );
        $stmt->execute([$hotelName, $location, $starRating, $roomType, $price, $availability, $hotelId]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO hotels (hotel_name, location, star_rating, room_type, price_per_night, availability)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$hotelName, $location, $starRating, $roomType, $price, $availability]);
    }
    header("Location: manage_hotels.php");
    exit;
}

// --- EDIT: load existing row into form ---
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM hotels WHERE hotel_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editHotel = $stmt->fetch();
}

$hotels = $pdo->query("SELECT * FROM hotels ORDER BY hotel_id DESC")->fetchAll();
?>

<h2>Manage Hotels</h2>

<h3><?php echo $editHotel ? 'Edit Hotel' : 'Add New Hotel'; ?></h3>
<form method="POST" action="manage_hotels.php">
    <?php if ($editHotel): ?>
        <input type="hidden" name="hotel_id" value="<?php echo $editHotel['hotel_id']; ?>">
    <?php endif; ?>

    <label>Hotel Name
        <input type="text" name="hotel_name" value="<?php echo htmlspecialchars($editHotel['hotel_name'] ?? ''); ?>" required>
    </label>
    <label>Location (city/destination)
        <input type="text" name="location" value="<?php echo htmlspecialchars($editHotel['location'] ?? ''); ?>" required>
    </label>
    <label>Star Rating (1-5)
        <input type="number" name="star_rating" min="1" max="5" value="<?php echo htmlspecialchars($editHotel['star_rating'] ?? '3'); ?>">
    </label>
    <label>Room Type
        <input type="text" name="room_type" value="<?php echo htmlspecialchars($editHotel['room_type'] ?? ''); ?>" placeholder="Deluxe, Standard, Suite...">
    </label>
    <label>Price per Night
        <input type="number" step="0.01" name="price_per_night" value="<?php echo htmlspecialchars($editHotel['price_per_night'] ?? ''); ?>" required>
    </label>
    <label>Rooms Available
        <input type="number" name="availability" value="<?php echo htmlspecialchars($editHotel['availability'] ?? '0'); ?>" required>
    </label>

    <button type="submit"><?php echo $editHotel ? 'Update Hotel' : 'Add Hotel'; ?></button>
    <?php if ($editHotel): ?>
        <a href="manage_hotels.php">Cancel</a>
    <?php endif; ?>
</form>

<h3>Existing Hotels</h3>
<table class="admin-table">
    <tr>
        <th>Name</th><th>Location</th><th>Rating</th><th>Room Type</th>
        <th>Price/Night</th><th>Available</th><th>Actions</th>
    </tr>
    <?php foreach ($hotels as $h): ?>
    <tr>
        <td><?php echo htmlspecialchars($h['hotel_name']); ?></td>
        <td><?php echo htmlspecialchars($h['location']); ?></td>
        <td><?php echo (int)$h['star_rating']; ?>★</td>
        <td><?php echo htmlspecialchars($h['room_type']); ?></td>
        <td>₹<?php echo number_format($h['price_per_night'], 2); ?></td>
        <td><?php echo (int)$h['availability']; ?></td>
        <td>
            <a href="manage_hotels.php?edit=<?php echo $h['hotel_id']; ?>">Edit</a> |
            <a href="manage_hotels.php?delete=<?php echo $h['hotel_id']; ?>"
               onclick="return confirm('Delete this hotel?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
