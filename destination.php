<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/cards.php';

$name = trim($_GET['name'] ?? '');
$info = tp_dest_info($name);
if ($name === '') { header("Location: ../search.php"); exit; }
$like = '%' . $info['name'] . '%';
$a = $pdo->prepare("SELECT * FROM tour_packages WHERE destination LIKE ? ORDER BY package_id DESC"); $a->execute([$like]); $pkgs = $a->fetchAll();
$b = $pdo->prepare("SELECT * FROM hotels WHERE location LIKE ? AND availability > 0 ORDER BY star_rating DESC"); $b->execute([$like]); $hotels = $b->fetchAll();
$t = $pdo->prepare("SELECT COUNT(*) FROM transport WHERE destination LIKE ?"); $t->execute([$like]); $nTransport = (int)$t->fetchColumn();
$photos = tp_destination_photos($info['name']); $hero = $photos[0];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="lx-page">
  <section class="lx-hero" style="min-height:300px">
    <?php echo tp_imgtag($hero, 1800, $info['name'], false); ?>
    <div class="lx-hero-inner"><div>
      <span class="lx-kick"><?php echo htmlspecialchars($info['region']); ?> destination</span>
      <h1><?php echo htmlspecialchars($info['name']); ?></h1>
      <p><?php echo htmlspecialchars($info['tagline']); ?></p>
      <div class="lx-chips"><span class="lx-chip">📅 Best time: <?php echo htmlspecialchars($info['best']); ?></span><span class="lx-chip">🧳 <?php echo count($pkgs); ?> packages</span><span class="lx-chip">🏨 <?php echo count($hotels); ?> hotels</span>
        <span class="lx-chip"><a href="trip_planner.php?destination=<?php echo urlencode($info['name']); ?>">✧ Plan a trip here →</a></span></div>
    </div></div>
  </section>

  <section class="lx-more"><h2>Top things to do in <?php echo htmlspecialchars($info['name']); ?></h2>
    <div class="lx-hl"><?php foreach ($info['attractions'] as $x): ?><div><b>✦</b> <?php echo htmlspecialchars($x); ?></div><?php endforeach; ?></div></section>

  <section class="lx-more"><h2>Tour packages</h2>
    <?php if ($pkgs): ?><div class="lx-tiles"><?php foreach ($pkgs as $x) echo tp_package_card($x); ?></div>
    <?php else: ?><p class="lx-empty">No packages for <?php echo htmlspecialchars($info['name']); ?> yet. <a href="trip_planner.php?destination=<?php echo urlencode($info['name']); ?>">Build your own trip →</a></p><?php endif; ?></section>

  <section class="lx-more"><h2>Where to stay</h2>
    <?php if ($hotels): ?><div class="lx-tiles"><?php foreach ($hotels as $x) echo tp_hotel_card($x); ?></div>
    <?php else: ?><p class="lx-empty">No hotels listed for <?php echo htmlspecialchars($info['name']); ?> yet.</p><?php endif; ?></section>

  <?php if ($nTransport): ?><p style="margin-top:30px"><a class="lx-btn dark" href="transport/browse.php?destination=<?php echo urlencode($info['name']); ?>">✈ See <?php echo $nTransport; ?> transport option<?php echo $nTransport>1?'s':''; ?> to <?php echo htmlspecialchars($info['name']); ?></a></p><?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
