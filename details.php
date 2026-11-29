<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/cards.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM tour_packages WHERE package_id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header("Location: browse.php"); exit; }

$info   = tp_dest_info($p['destination']);
$final  = tp_pkg_final($p);
$days   = (int)$p['days'];
$main   = tp_package_photo($p['destination'], $p['package_name']);
$gal    = array_values(array_unique(array_merge([$main], tp_destination_photos($p['destination']))));
foreach (['photo-1469474968028-56623f02e42e','photo-1507525428034-b723cf961d3e'] as $pad) { if (count($gal) < 3) $gal[] = $pad; }

$h = $pdo->prepare("SELECT * FROM hotels WHERE location LIKE ? AND availability > 0 ORDER BY star_rating DESC LIMIT 3");
$h->execute(['%' . $info['name'] . '%']); $hotels = $h->fetchAll();
$s = $pdo->prepare("SELECT * FROM tour_packages WHERE destination <> ? ORDER BY ABS(package_price - ?) LIMIT 3");
$s->execute([$p['destination'], $p['package_price']]); $similar = $s->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="lx-page">
  <p class="lx-crumbs"><a href="/TravelPlanner1/index.php">Home</a> › <a href="browse.php">Packages</a> › <a href="/TravelPlanner1/modules/destination.php?name=<?php echo urlencode($info['name']); ?>"><?php echo htmlspecialchars($info['name']); ?></a> › <?php echo htmlspecialchars($p['package_name']); ?></p>
  <div class="lx-pagehead">
    <span class="lx-kick" style="color:#6d28d9">⌖ <?php echo htmlspecialchars($p['destination']); ?></span>
    <h1><?php echo htmlspecialchars($p['package_name']); ?></h1>
    <div class="lx-facts"><span>☾ <?php echo $days; ?> days / <?php echo max(0,$days-1); ?> nights</span><span>📅 Best time: <?php echo htmlspecialchars($info['best']); ?></span><span>🌍 <?php echo htmlspecialchars($info['region']); ?></span></div>
  </div>

  <div class="lx-gallery">
    <div class="g main"><?php echo tp_imgtag($gal[0], 1200, $p['package_name'], false); ?></div>
    <div class="g small"><?php echo tp_imgtag($gal[1], 700, $info['name'] . ' view'); ?></div>
    <div class="g small"><?php echo tp_imgtag($gal[2], 700, $info['name'] . ' scenery'); ?></div>
  </div>

  <div class="lx-detail">
    <div>
      <h2>About this package</h2>
      <p><?php echo htmlspecialchars($p['description']); ?> <?php echo htmlspecialchars($info['name']); ?> is known for <?php echo htmlspecialchars(strtolower($info['tagline'])); ?>.</p>

      <h2>Highlights</h2>
      <div class="lx-hl"><?php foreach ($info['attractions'] as $a): ?><div><b>✦</b> <?php echo htmlspecialchars($a); ?></div><?php endforeach; ?></div>

      <h2>Day-by-day itinerary</h2>
      <div class="lx-days">
        <?php foreach (tp_itinerary($p['destination'], $days) as $i => $d): ?>
          <div class="lx-day" data-d="<?php echo $i+1; ?>"><h4>Day <?php echo $i+1; ?> · <?php echo htmlspecialchars($d[0]); ?></h4><p><?php echo htmlspecialchars($d[1]); ?></p></div>
        <?php endforeach; ?>
      </div>

      <h2>What is included</h2>
      <div class="lx-incl">
        <div><h4>Included</h4><ul class="yes"><?php foreach (tp_package_inclusions() as $x): ?><li><?php echo htmlspecialchars($x); ?></li><?php endforeach; ?></ul></div>
        <div><h4>Not included</h4><ul class="no"><?php foreach (tp_package_exclusions() as $x): ?><li><?php echo htmlspecialchars($x); ?></li><?php endforeach; ?></ul></div>
      </div>
    </div>

    <aside class="lx-book">
      <?php if ($p['discount'] > 0): ?><div class="was">₹<?php echo number_format($p['package_price'], 0); ?></div><?php endif; ?>
      <div class="now">₹<?php echo number_format($final, 0); ?><?php if ($p['discount'] > 0): ?><span class="off"><?php echo (float)$p['discount']; ?>% OFF</span><?php endif; ?></div>
      <small style="color:var(--muted)">per person</small>
      <form method="POST" action="browse.php">
        <input type="hidden" name="package_id" value="<?php echo (int)$p['package_id']; ?>">
        <div class="row"><label for="np">Travellers</label><input id="np" type="number" name="num_persons" value="2" min="1" max="20" data-price="<?php echo $final; ?>"></div>
        <div class="total"><span>Total</span><strong id="tot">₹0</strong></div>
        <button type="submit" class="lx-btn full">Book this package →</button>
      </form>
      <a class="alt" href="/TravelPlanner1/modules/trip_planner.php?destination=<?php echo urlencode($info['name']); ?>">✧ Plan this trip with a budget</a>
      <p class="mini">You can review everything before paying.</p>
    </aside>
  </div>

  <?php if ($hotels): ?>
  <section class="lx-more"><h2>Stays in <?php echo htmlspecialchars($info['name']); ?></h2>
    <div class="lx-tiles"><?php foreach ($hotels as $x) echo tp_hotel_card($x); ?></div></section>
  <?php endif; ?>
  <?php if ($similar): ?>
  <section class="lx-more"><h2>You might also like</h2>
    <div class="lx-tiles"><?php foreach ($similar as $x) echo tp_package_card($x); ?></div></section>
  <?php endif; ?>
</div>
<script>
(function(){var i=document.getElementById('np'),t=document.getElementById('tot');function u(){var v=Math.max(1,Math.min(20,parseInt(i.value,10)||1));t.textContent='₹'+(v*parseFloat(i.dataset.price)).toLocaleString('en-IN',{maximumFractionDigits:0});}i.addEventListener('input',u);u();})();
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
