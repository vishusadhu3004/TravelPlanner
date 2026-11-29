<?php
require_once __DIR__ . '/../includes/admin_header.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM feedback WHERE feedback_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_feedback.php");
    exit;
}

$rows = $pdo->query(
    "SELECT f.*, u.name AS user_name, b.booking_type
     FROM feedback f
     JOIN users u ON u.user_id = f.user_id
     JOIN bookings b ON b.booking_id = f.booking_id
     ORDER BY f.created_at DESC"
)->fetchAll();

$avgRating = $pdo->query("SELECT COALESCE(AVG(rating),0) FROM feedback")->fetchColumn();
?>

<h2>Customer Feedback</h2>

<div class="stat-grid">
    <div class="stat-card"><h3><?php echo count($rows); ?></h3><p>Total Reviews</p></div>
    <div class="stat-card"><h3><?php echo number_format($avgRating, 1); ?> / 5</h3><p>Average Rating</p></div>
</div>

<table class="admin-table" style="margin-top:20px;">
    <tr><th>User</th><th>Booking Type</th><th>Rating</th><th>Comment</th><th>Date</th><th>Actions</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['user_name']); ?></td>
        <td><?php echo htmlspecialchars($r['booking_type']); ?></td>
        <td><?php echo str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']); ?></td>
        <td><?php echo htmlspecialchars($r['comment']); ?></td>
        <td><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
        <td>
            <a href="manage_feedback.php?delete=<?php echo $r['feedback_id']; ?>"
               onclick="return confirm('Delete this feedback?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6">No feedback submitted yet.</td></tr><?php endif; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
