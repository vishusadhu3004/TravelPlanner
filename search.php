<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/cards.php';

$q = trim($_GET['q'] ?? '');
$dests = $pkgs = $hotels = [];
if ($q !== '') {
    $ql = strtolower($q);
    foreach (tp_destinations() as $n => $v) {
        if (strpos(strtolower($n), $ql) !== false || strpos(strtolower($v[1]), $ql) !== false || strpos(strtolower($v[0]), $ql) !== false || strpos(strtolower(implode(' ', $v[3])), $ql) !== false) $dests[] = $n;
    }
    $like = '%' . $q . '%';
    $a = $pdo->prepare("SELECT * FROM tour_packages WHERE package_name LIKE ? OR destination LIKE ? OR description LIKE ? ORDER BY package_id DESC"); $a->execute([$like,$like,$like]); $pkgs = $a->fetchAll();
    $b = $pdo->prepare("SELECT * FROM hotels WHERE (hotel_name LIKE ? OR location LIKE ? OR room_type LIKE ?) AND availability > 0 ORDER BY star_rating DESC"); $b->execute([$like,$like,$like]); $hotels = $b->fetchAll();
}
$popular = ['Goa','Kashmir','Jaipur','Kerala','Manali','Udaipur','Ladakh','Bali','Dubai','Paris','Maldives','Andaman'];
require_once __DIR__ . '/includes/header.php';
?>
<div class="lx-page">
  <div class="lx-pagehead">
    <span class="lx-kick" style="color:#6d28d9">Search</span>
    <h1>Find your next journey</h1>
    <p>Search by place, hotel, package or theme such as beach, mountain, heritage or honeymoon.</p>
  </div>
  <div class="lx-bar"><form method="GET" action="search.php">
    <label style="flex:3">What are you looking for?<input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Goa, beach, palace, honeymoon…" autofocus></label>
    <button type="submit" class="lx-btn">Search →</button>
  </form></div>
  <div class="lx-chipbar"><?php foreach ($popular as $c): ?><a href="search.php?q=<?php echo urlencode($c); ?>" class="<?php echo strcasecmp($c,$q)===0?'on':''; ?>"><?php echo $c; ?></a><?php endforeach; ?></div>

<?php if ($q === ''): ?>
  <section class="lx-more"><h2>Popular destinations</h2>
    <div class="lx-tiles four"><?php foreach (array_slice($popular, 0, 8) as $n) echo tp_destination_card($n); ?></div></section>
<?php else: $total = count($dests) + count($pkgs) + count($hotels); ?>
  <p class="lx-count"><?php echo $total; ?> result<?php echo $total==1?'':'s'; ?> for “<?php echo htmlspecialchars($q); ?>”</p>
  <?php if (!$total): ?><p class="lx-empty">Nothing found. Try a place name like “Goa”, or a word like “beach” or “palace”.</p><?php endif; ?>
  <?php if ($dests): ?><section class="lx-more" style="margin-top:10px"><h2>Destinations</h2><div class="lx-tiles four"><?php foreach (array_slice($dests,0,8) as $n) echo tp_destination_card($n); ?></div></section><?php endif; ?>
  <?php if ($pkgs): ?><section class="lx-more"><h2>Tour packages</h2><div class="lx-tiles"><?php foreach ($pkgs as $x) echo tp_package_card($x); ?></div></section><?php endif; ?>
  <?php if ($hotels): ?><section class="lx-more"><h2>Hotels</h2><div class="lx-tiles"><?php foreach ($hotels as $x) echo tp_hotel_card($x); ?></div></section><?php endif; ?>
<?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
