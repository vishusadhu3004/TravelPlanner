<?php
require_once __DIR__ . '/../includes/admin_header.php';

// --- DELETE ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_users.php");
    exit;
}

// --- TOGGLE ROLE (user <-> admin flag on the users table, separate from the admin table) ---
if (isset($_GET['toggle_role'])) {
    $stmt = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
    $stmt->execute([$_GET['toggle_role']]);
    $current = $stmt->fetchColumn();
    $newRole = $current === 'admin' ? 'user' : 'admin';

    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE user_id = ?");
    $stmt->execute([$newRole, $_GET['toggle_role']]);
    header("Location: manage_users.php");
    exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY user_id DESC")->fetchAll();
?>

<h2>Manage Users</h2>

<table class="admin-table">
    <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Budget</th><th>Role</th><th>Joined</th><th>Actions</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['phone']); ?></td>
        <td>₹<?php echo number_format($u['budget'], 2); ?></td>
        <td><?php echo htmlspecialchars($u['role']); ?></td>
        <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
        <td>
            <a href="manage_users.php?toggle_role=<?php echo $u['user_id']; ?>">
                Make <?php echo $u['role'] === 'admin' ? 'User' : 'Admin'; ?>
            </a> |
            <a href="manage_users.php?delete=<?php echo $u['user_id']; ?>"
               onclick="return confirm('Delete this user? This also removes their bookings.');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
