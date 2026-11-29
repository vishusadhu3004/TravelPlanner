<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/photos.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
$userId = $_SESSION['user_id'];

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $budget  = (float)($_POST['budget'] ?? 0);

    if ($name === '') {
        $errors[] = "Name is required.";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ?, budget = ? WHERE user_id = ?");
        $stmt->execute([$name, $phone, $address, $budget, $userId]);
        $_SESSION['user_name'] = $name;
        $success = true;
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Spend so far across paid bookings, to compare against the travel budget
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE user_id = ? AND payment_status = 'Paid'");
$stmt->execute([$userId]);
$spent = (float)$stmt->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>

<?php
$remaining = (float)$user['budget'] - $spent;
$pct = (float)$user['budget'] > 0 ? min(100, round($spent / (float)$user['budget'] * 100)) : 0;
$initial = strtoupper(substr(trim($user['name']) ?: 'T', 0, 1));
$heroId = 'photo-1469474968028-56623f02e42e';
?>
<div class="lx-page">

  <section class="lx-hero">
    <img src="<?php echo htmlspecialchars(tp_img($heroId,1800,80)); ?>" data-backup="<?php echo htmlspecialchars(tp_backup_url($heroId,1800)); ?>" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg" alt="">
    <div class="lx-hero-inner">
      <div class="lx-avatar"><?php echo htmlspecialchars($initial); ?></div>
      <div>
        <span class="lx-kick">My account</span>
        <h1><?php echo htmlspecialchars($user['name']); ?></h1>
        <p><?php echo htmlspecialchars($user['email']); ?></p>
        <div class="lx-chips">
          <span class="lx-chip">✦ Traveller</span>
          <?php if (!empty($user['phone'])): ?><span class="lx-chip">☎ <?php echo htmlspecialchars($user['phone']); ?></span><?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <div class="lx-stats">
    <div class="lx-stat"><small>Travel budget</small><strong>₹<?php echo number_format($user['budget'], 2); ?></strong></div>
    <div class="lx-stat"><small>Spent (paid bookings)</small><strong>₹<?php echo number_format($spent, 2); ?></strong>
      <div class="lx-progress <?php echo $remaining < 0 ? 'over' : ''; ?>"><span style="width:<?php echo $pct; ?>%"></span></div></div>
    <div class="lx-stat <?php echo $remaining >= 0 ? 'good' : 'bad'; ?>"><small><?php echo $remaining >= 0 ? 'Remaining' : 'Over budget'; ?></small>
      <strong><?php echo ($remaining >= 0 ? '✓ ' : '⚠ ') . '₹' . number_format(abs($remaining), 2); ?></strong></div>
  </div>

  <div class="lx-grid">
    <div class="lx-card">
      <h2>Personal details</h2>
      <p class="sub">Keep your contact details and travel budget up to date.</p>

      <?php if ($success): ?><p class="lx-alert ok">✓ Profile updated successfully.</p><?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="lx-alert err"><?php foreach ($errors as $err): ?><div><?php echo htmlspecialchars($err); ?></div><?php endforeach; ?></div>
      <?php endif; ?>

      <form method="POST" action="profile.php" class="lx-form">
        <label>Full name
          <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </label>
        <label>Email
          <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
        </label>
        <label>Phone
          <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
        </label>
        <label>Travel budget (₹)
          <input type="number" step="0.01" name="budget" value="<?php echo htmlspecialchars($user['budget']); ?>">
        </label>
        <label class="full">Address
          <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
        </label>
        <div class="lx-actions"><button type="submit" class="lx-btn">Save changes →</button></div>
      </form>
    </div>

    <aside class="lx-card lx-side">
      <h3>Quick links</h3>
      <p class="sub">Jump back into your journey.</p>
      <a class="lx-link" href="/TravelPlanner1/modules/trip_planner.php"><i>✧</i> Plan a new trip <span>→</span></a>
      <a class="lx-link" href="/TravelPlanner1/bookings/history.php"><i>🧳</i> My bookings <span>→</span></a>
      <a class="lx-link" href="/TravelPlanner1/modules/packages/browse.php"><i>🏝</i> Tour packages <span>→</span></a>
      <a class="lx-link" href="/TravelPlanner1/modules/hotels/browse.php"><i>🏨</i> Find hotels <span>→</span></a>
    </aside>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
