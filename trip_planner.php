<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/photos.php';

// Must be logged in to plan a trip
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
$userId = $_SESSION['user_id'];

$trip = null;
$hotels = $transport = $packages = [];
$selectedTotal = 0;
$message = '';

// --- STEP 1: Create a new trip ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_trip') {
    $destination = trim($_POST['destination'] ?? '');
    $startDate   = $_POST['start_date'] ?? '';
    $endDate     = $_POST['end_date'] ?? '';
    $totalBudget = (float)($_POST['total_budget'] ?? 0);

    if ($destination !== '' && $startDate && $endDate && $totalBudget > 0) {
        $duration = (strtotime($endDate) - strtotime($startDate)) / 86400;
        $stmt = $pdo->prepare(
            "INSERT INTO trips (user_id, destination, start_date, end_date, total_budget, total_cost, duration)
             VALUES (?, ?, ?, ?, ?, 0, ?)"
        );
        $stmt->execute([$userId, $destination, $startDate, $endDate, $totalBudget, $duration]);
        $tripId = $pdo->lastInsertId();
        header("Location: trip_planner.php?trip_id=$tripId");
        exit;
    } else {
        $message = "Please fill in destination, valid dates, and a budget greater than 0.";
    }
}

// --- Load an existing trip if trip_id is present ---
$tripId = $_GET['trip_id'] ?? null;
if ($tripId) {
    $stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ? AND user_id = ?");
    $stmt->execute([$tripId, $userId]);
    $trip = $stmt->fetch();

    if ($trip) {
        if (isset($_GET['err'])) {
            $message = "Enter a budget greater than 0 to update it.";
        }
        // Pull options matching the trip's destination
        $stmt = $pdo->prepare("SELECT * FROM hotels WHERE location LIKE ? AND availability > 0");
        $stmt->execute(['%' . $trip['destination'] . '%']);
        $hotels = $stmt->fetchAll();

        $stmt = $pdo->prepare("SELECT * FROM transport WHERE destination LIKE ? AND available_seats > 0");
        $stmt->execute(['%' . $trip['destination'] . '%']);
        $transport = $stmt->fetchAll();

        $stmt = $pdo->prepare("SELECT * FROM tour_packages WHERE destination LIKE ?");
        $stmt->execute(['%' . $trip['destination'] . '%']);
        $packages = $stmt->fetchAll();
    }
}

// --- STEP 1b: Customize / update the budget on an existing trip ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_budget') {
    $editTripId    = (int)($_POST['trip_id'] ?? 0);
    $newBudget     = (float)($_POST['new_budget'] ?? 0);

    if ($newBudget > 0) {
        $stmt = $pdo->prepare("UPDATE trips SET total_budget = ? WHERE trip_id = ? AND user_id = ?");
        $stmt->execute([$newBudget, $editTripId, $userId]);
    } else {
        $message = "Enter a budget greater than 0 to update it.";
    }
    header("Location: trip_planner.php?trip_id=$editTripId" . ($newBudget > 0 ? "&budget_updated=1" : "&err=1"));
    exit;
}

// --- STEP 2: Calculate cost from selected items ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'calculate' && $trip) {
    $hotelIds     = $_POST['hotel_ids'] ?? [];
    $transportIds = $_POST['transport_ids'] ?? [];
    $packageIds   = $_POST['package_ids'] ?? [];

    $total = 0;
    $nights = max(1, $trip['duration']);

    if ($hotelIds) {
        $in = implode(',', array_fill(0, count($hotelIds), '?'));
        $stmt = $pdo->prepare("SELECT SUM(price_per_night) AS s FROM hotels WHERE hotel_id IN ($in)");
        $stmt->execute($hotelIds);
        $total += ($stmt->fetch()['s'] ?? 0) * $nights;
    }
    if ($transportIds) {
        $in = implode(',', array_fill(0, count($transportIds), '?'));
        $stmt = $pdo->prepare("SELECT SUM(price) AS s FROM transport WHERE transport_id IN ($in)");
        $stmt->execute($transportIds);
        $total += $stmt->fetch()['s'] ?? 0;
    }
    if ($packageIds) {
        $in = implode(',', array_fill(0, count($packageIds), '?'));
        $stmt = $pdo->prepare("SELECT SUM(package_price * (1 - discount/100)) AS s FROM tour_packages WHERE package_id IN ($in)");
        $stmt->execute($packageIds);
        $total += $stmt->fetch()['s'] ?? 0;
    }

    $selectedTotal = $total;

    // Save the calculated cost back onto the trip
    $stmt = $pdo->prepare("UPDATE trips SET total_cost = ? WHERE trip_id = ?");
    $stmt->execute([$total, $trip['trip_id']]);
    $trip['total_cost'] = $total;
}

require_once __DIR__ . '/../includes/header.php';
?>

<?php
$destForPhoto = $trip ? $trip['destination'] : ($_GET['destination'] ?? '');
$heroId = tp_destination_photo($destForPhoto ?: 'kashmir');
$imgAttr = function($id,$w){ return 'src="'.htmlspecialchars(tp_img($id,$w,80)).'" data-backup="'.htmlspecialchars(tp_backup_url($id,$w)).'" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg"'; };
?>
<div class="lx-page">

<?php if ($message): ?><p class="lx-alert err"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<?php if (isset($_GET['budget_updated'])): ?><p class="lx-alert ok">✓ Budget updated successfully.</p><?php endif; ?>

<?php if (!$trip): ?>

  <section class="lx-split">
    <div class="lx-split-photo">
      <img <?php echo $imgAttr($heroId,1400); ?> alt="Your next destination">
      <div class="in">
        <span class="lx-kick">Budget planner</span>
        <h2>Design a trip that fits your budget.</h2>
        <ul>
          <li><b>✓</b> Pick stays, transport and tours in one place</li>
          <li><b>✓</b> See your live cost against your budget</li>
          <li><b>✓</b> Adjust anytime, no commitment</li>
        </ul>
      </div>
    </div>
    <div class="lx-split-form">
      <span class="lx-kick" style="color:#6d28d9">Step 1 of 2</span>
      <h3>Where to next?</h3>
      <p style="color:var(--muted);margin:0">Tell us the basics and we will show you what is available.</p>
      <form method="POST" action="trip_planner.php" class="lx-form">
        <input type="hidden" name="action" value="create_trip">
        <label class="full">Destination
          <input type="text" name="destination" placeholder="e.g. Goa, Udaipur, Kerala" value="<?php echo htmlspecialchars($_GET['destination'] ?? ''); ?>" required>
        </label>
        <label>Start date
          <input type="date" name="start_date" required>
        </label>
        <label>End date
          <input type="date" name="end_date" required>
        </label>
        <label class="full">Total budget (₹)
          <input type="number" step="0.01" name="total_budget" placeholder="e.g. 50000" required>
        </label>
        <div class="lx-actions"><button type="submit" class="lx-btn full">Start planning →</button></div>
      </form>
    </div>
  </section>

<?php else: ?>
  <?php $remaining = $trip['total_budget'] - $trip['total_cost'];
        $pct = $trip['total_budget'] > 0 ? min(100, round($trip['total_cost'] / $trip['total_budget'] * 100)) : 0; ?>

  <section class="lx-hero" style="min-height:260px">
    <img <?php echo $imgAttr($heroId,1800); ?> alt="">
    <div class="lx-hero-inner">
      <div>
        <span class="lx-kick">Your trip</span>
        <h1><?php echo htmlspecialchars($trip['destination']); ?></h1>
        <div class="lx-chips">
          <span class="lx-chip">📅 <?php echo htmlspecialchars($trip['start_date']); ?> → <?php echo htmlspecialchars($trip['end_date']); ?></span>
          <span class="lx-chip">☾ <?php echo (int)$trip['duration']; ?> days</span>
        </div>
      </div>
    </div>
  </section>

  <div class="lx-budget">
    <div class="lx-stat"><small>Budget</small><strong>₹<?php echo number_format($trip['total_budget'], 2); ?></strong></div>
    <div class="lx-stat"><small>Estimated cost</small><strong>₹<?php echo number_format($trip['total_cost'], 2); ?></strong>
      <div class="lx-progress <?php echo $remaining < 0 ? 'over' : ''; ?>"><span style="width:<?php echo $pct; ?>%"></span></div></div>
    <div class="lx-stat <?php echo $remaining >= 0 ? 'good' : 'bad'; ?>"><small><?php echo $remaining >= 0 ? 'Left in budget' : 'Over budget'; ?></small>
      <strong><?php echo ($remaining >= 0 ? '✓ ' : '⚠ ') . '₹' . number_format(abs($remaining), 2); ?></strong></div>
  </div>

  <div class="lx-tools no-print">
    <span class="lx-status <?php echo $remaining >= 0 ? 'under' : 'over'; ?>">
      <?php echo $remaining >= 0 ? "You are within budget." : "Your selection is over budget."; ?>
    </span>
    <button type="button" class="lx-btn dark edit-budget-toggle" onclick="document.getElementById('editBudgetForm').classList.toggle('open')">Customize budget</button>
  </div>

  <form method="POST" action="trip_planner.php" id="editBudgetForm" class="edit-budget-form">
    <input type="hidden" name="action" value="update_budget">
    <input type="hidden" name="trip_id" value="<?php echo $trip['trip_id']; ?>">
    <div class="lx-form">
      <label>New total budget (₹)
        <input type="number" step="0.01" min="1" name="new_budget" value="<?php echo $trip['total_budget']; ?>" required>
      </label>
      <div style="align-self:end"><button type="submit" class="lx-btn">Save new budget</button></div>
    </div>
  </form>

  <form method="POST" action="trip_planner.php?trip_id=<?php echo $trip['trip_id']; ?>">
    <input type="hidden" name="action" value="calculate">

    <div class="lx-section-title"><h3>Hotels in <?php echo htmlspecialchars($trip['destination']); ?></h3></div>
    <?php if (!$hotels): ?><p class="lx-empty">No hotels found for this destination yet.</p><?php else: ?>
    <div class="lx-pick-grid">
      <?php foreach ($hotels as $h): $hp = tp_hotel_photo($h['hotel_name'], $h['location'], $h['room_type']); ?>
        <label class="lx-pick">
          <input type="checkbox" name="hotel_ids[]" value="<?php echo $h['hotel_id']; ?>">
          <span class="tick">✓</span>
          <div class="ph"><img <?php echo $imgAttr($hp,600); ?> alt="<?php echo htmlspecialchars($h['hotel_name']); ?>" loading="lazy"></div>
          <div class="bd">
            <strong><?php echo htmlspecialchars($h['hotel_name']); ?></strong>
            <small><?php echo str_repeat('★', (int)$h['star_rating']); ?> · <?php echo htmlspecialchars($h['room_type']); ?></small>
            <span class="price">₹<?php echo number_format($h['price_per_night'], 2); ?> <small style="display:inline">/ night</small></span>
          </div>
        </label>
      <?php endforeach; ?>
    </div><?php endif; ?>

    <div class="lx-section-title"><h3>Transport</h3></div>
    <?php if (!$transport): ?><p class="lx-empty">No transport options found for this destination yet.</p><?php else: ?>
    <div class="lx-pick-grid">
      <?php foreach ($transport as $tr): $ic = ['Flight'=>'✈','Train'=>'🚆','Bus'=>'🚌'][$tr['type']] ?? '➜'; ?>
        <label class="lx-pick">
          <input type="checkbox" name="transport_ids[]" value="<?php echo $tr['transport_id']; ?>">
          <span class="tick">✓</span>
          <div class="ph icon"><?php echo $ic; ?></div>
          <div class="bd">
            <strong><?php echo htmlspecialchars($tr['type'] . ' · ' . $tr['company_name']); ?></strong>
            <small><?php echo htmlspecialchars($tr['source'] . ' → ' . $tr['destination']); ?></small>
            <span class="price">₹<?php echo number_format($tr['price'], 2); ?></span>
          </div>
        </label>
      <?php endforeach; ?>
    </div><?php endif; ?>

    <div class="lx-section-title"><h3>Tour packages</h3></div>
    <?php if (!$packages): ?><p class="lx-empty">No tour packages found for this destination yet.</p><?php else: ?>
    <div class="lx-pick-grid">
      <?php foreach ($packages as $pk): $pp = tp_package_photo($pk['destination'], $pk['package_name']); ?>
        <label class="lx-pick">
          <input type="checkbox" name="package_ids[]" value="<?php echo $pk['package_id']; ?>">
          <span class="tick">✓</span>
          <div class="ph"><img <?php echo $imgAttr($pp,600); ?> alt="<?php echo htmlspecialchars($pk['package_name']); ?>" loading="lazy"></div>
          <div class="bd">
            <strong><?php echo htmlspecialchars($pk['package_name']); ?></strong>
            <small><?php echo (int)$pk['days']; ?> days<?php if ($pk['discount'] > 0): ?> · <span style="color:#6d28d9"><?php echo $pk['discount']; ?>% off</span><?php endif; ?></small>
            <span class="price">₹<?php echo number_format($pk['package_price'], 2); ?></span>
          </div>
        </label>
      <?php endforeach; ?>
    </div><?php endif; ?>

    <div class="lx-submit"><button type="submit" class="lx-btn">Recalculate cost →</button></div>
  </form>

<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
