<?php
require_once __DIR__ . '/photos.php';
require_once __DIR__ . '/destinations.php';

function tp_imgtag($id, $w, $alt, $lazy = true) {
    return '<img src="' . htmlspecialchars(tp_img($id,$w,80)) . '" data-backup="' . htmlspecialchars(tp_backup_url($id,$w)) .
           '" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg" alt="' . htmlspecialchars($alt) . '"' . ($lazy ? ' loading="lazy"' : '') . '>';
}
function tp_short($t, $n) { $t = (string)$t; if (function_exists('mb_strlen')) { return mb_strlen($t) > $n ? rtrim(mb_substr($t, 0, $n - 1)) . '…' : $t; } return strlen($t) > $n ? rtrim(substr($t, 0, $n - 1)) . '...' : $t; }
function tp_pkg_final($p) { return (float)$p['package_price'] * (1 - (float)$p['discount'] / 100); }

function tp_package_card($p) {
    $photo = tp_package_photo($p['destination'], $p['package_name']);
    $url = '/TravelPlanner1/modules/packages/details.php?id=' . (int)$p['package_id'];
    ob_start(); ?>
    <a class="lx-tile" href="<?php echo $url; ?>">
      <div class="ph"><?php echo tp_imgtag($photo, 700, $p['package_name']); ?>
        <span class="badge"><?php echo (int)$p['days']; ?> days</span>
        <?php if ($p['discount'] > 0): ?><span class="badge gold"><?php echo (float)$p['discount']; ?>% OFF</span><?php endif; ?>
      </div>
      <div class="bd">
        <small class="where">⌖ <?php echo htmlspecialchars($p['destination']); ?></small>
        <h3><?php echo htmlspecialchars($p['package_name']); ?></h3>
        <p><?php echo htmlspecialchars(tp_short($p['description'], 105)); ?></p>
        <div class="foot"><div><small>From</small> <strong>₹<?php echo number_format(tp_pkg_final($p), 0); ?></strong> <small>/ person</small></div><span class="go">View details →</span></div>
      </div>
    </a>
    <?php return ob_get_clean();
}

function tp_hotel_card($h) {
    $photo = tp_hotel_photo($h['hotel_name'], $h['location'], $h['room_type']);
    $url = '/TravelPlanner1/modules/hotels/details.php?id=' . (int)$h['hotel_id'];
    ob_start(); ?>
    <a class="lx-tile" href="<?php echo $url; ?>">
      <div class="ph"><?php echo tp_imgtag($photo, 700, $h['hotel_name']); ?>
        <span class="badge"><?php echo str_repeat('★', (int)$h['star_rating']); ?></span>
      </div>
      <div class="bd">
        <small class="where">⌖ <?php echo htmlspecialchars($h['location']); ?></small>
        <h3><?php echo htmlspecialchars($h['hotel_name']); ?></h3>
        <p><?php echo htmlspecialchars($h['room_type']); ?> · <?php echo (int)$h['availability']; ?> rooms left</p>
        <div class="foot"><div><strong>₹<?php echo number_format($h['price_per_night'], 0); ?></strong> <small>/ night</small></div><span class="go">View details →</span></div>
      </div>
    </a>
    <?php return ob_get_clean();
}

function tp_destination_card($name) {
    $info = tp_dest_info($name);
    $photo = tp_destination_photo($name);
    $url = '/TravelPlanner1/modules/destination.php?name=' . urlencode($name);
    ob_start(); ?>
    <a class="lx-tile dest" href="<?php echo $url; ?>">
      <div class="ph tall"><?php echo tp_imgtag($photo, 700, $name); ?>
        <span class="badge gold"><?php echo htmlspecialchars($info['region']); ?></span></div>
      <div class="bd"><h3><?php echo htmlspecialchars($name); ?></h3><p><?php echo htmlspecialchars($info['tagline']); ?></p>
        <div class="foot"><span class="go">Explore →</span></div></div>
    </a>
    <?php return ob_get_clean();
}
