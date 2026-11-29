<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/cards.php';
$featured = $pdo->query("SELECT * FROM tour_packages ORDER BY package_id DESC LIMIT 6")->fetchAll();
require_once __DIR__ . '/includes/header.php';
$destinations = [
 ['Goa','Beach escapes, sunsets & coastal stays',tp_destination_photo('Goa'),'Beach favourite'],
 ['Kashmir','Alpine lakes and breathtaking mountains',tp_destination_photo('Kashmir'),'Nature & calm'],
 ['Jaipur','Hawa Mahal, royal forts and colourful bazaars',tp_destination_photo('Jaipur'),'Royal heritage'],
 ['Manali','Mountain air, scenic roads and adventure',tp_destination_photo('Manali'),'Mountain escape'],
 ['Bali','Tropical hideaways and island experiences',tp_destination_photo('Bali'),'Island retreat'],
 ['Switzerland','Lakeside villages and dramatic peaks',tp_destination_photo('Switzerland'),'Scenic journey'],
 ['Agra','The iconic Taj Mahal and Mughal history',tp_destination_photo('Agra'),'Iconic landmark'],
 ['Kerala','Serene backwaters, tea gardens and palms',tp_destination_photo('Kerala'),'Backwater bliss'],
 ['Ladakh','High mountain passes and blue alpine lakes',tp_destination_photo('Ladakh'),'High-altitude escape'],
 ['Udaipur','Lake palaces and romantic sunset views',tp_destination_photo('Udaipur'),'City of lakes'],
 ['Andaman','Clear turquoise water and quiet beaches',tp_destination_photo('Andaman'),'Island adventure'],
 ['Dubai','Skyline views, desert adventures and luxury',tp_destination_photo('Dubai'),'Modern wonder'],
 ['Singapore','Gardens, waterfront sights and city lights',tp_destination_photo('Singapore'),'City discovery'],
 ['Paris','Cafés, art and romantic streets',tp_destination_photo('Paris'),'European romance'],
 ['London','Historic landmarks and lively neighbourhoods',tp_destination_photo('London'),'Classic city break'],
 ['Tokyo','Neon streets, temples and modern culture',tp_destination_photo('Tokyo'),'Culture & contrast'],
 ['Istanbul','Mosques, bazaars and Bosphorus views',tp_destination_photo('Istanbul'),'Crossroads of culture'],
 ['Nepal','Himalayan trails and peaceful mountain towns',tp_destination_photo('Nepal'),'Himalayan journey'],
 ['Maldives','Overwater villas and crystal-clear lagoons',tp_destination_photo('Maldives'),'Tropical luxury'],
 ['Varanasi','Ganga ghats, evening aarti and ancient lanes',tp_destination_photo('Varanasi'),'Spiritual India'],
 ['Rishikesh','River rafting, yoga and Himalayan foothills',tp_destination_photo('Rishikesh'),'Adventure & wellness'],
 ['Darjeeling','Tea estates and sunrise over Kanchenjunga',tp_destination_photo('Darjeeling'),'Hill-station charm'],
 ['Santorini','Whitewashed villages above the Aegean',tp_destination_photo('Santorini'),'Greek island dream'],
 ['Thailand','Island beaches, temples and street food',tp_destination_photo('Thailand'),'Tropical escape'],
 ['Jaisalmer','The golden city in the Thar desert',tp_destination_photo('Jaisalmer'),'Desert & forts'],
 ['Amritsar','Golden Temple glow and Punjabi flavour',tp_destination_photo('Amritsar'),'Spiritual & soulful'],
 ['Kutch','White salt desert and handicraft villages',tp_destination_photo('Kutch'),'Gujarat gem'],
 ['Sikkim','Monasteries, snow peaks and high lakes',tp_destination_photo('Sikkim'),'Eastern Himalaya'],
 ['Meghalaya','Living root bridges, waterfalls and clouds',tp_destination_photo('Meghalaya'),'Abode of clouds'],
 ['Coorg','Coffee estates, mist and waterfalls',tp_destination_photo('Coorg'),'Coffee country'],
 ['Pondicherry','French Quarter lanes and seaside cafés',tp_destination_photo('Pondicherry'),'Little France'],
 ['Mysore','Royal palaces and silk-scented streets',tp_destination_photo('Mysore'),'Palace city'],
 ['Hampi','Boulder landscapes and ruins of an empire',tp_destination_photo('Hampi'),'Ancient ruins'],
 ['Ooty','Blue-hill tea gardens and toy train rides',tp_destination_photo('Ooty'),'Queen of hills'],
 ['Gir','Home of the Asiatic lion',tp_destination_photo('Gir'),'Wildlife safari'],
 ['Mumbai','Sea-facing city of cinema and street food',tp_destination_photo('Mumbai'),'City that never sleeps'],
];
?>
<section class="lux-hero">
  <img class="lux-hero-image" src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=2200&q=88" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg" alt="Beautiful mountain lake destination" fetchpriority="high">
  <div class="lux-hero-shade"></div>
  <div class="lux-hero-content">
    <span class="lux-kicker"><span></span> SMART TOURS &amp; TRAVELS</span>
    <h1>Collect moments.<br><em>Not just miles.</em></h1>
    <p>Thoughtfully planned journeys, remarkable stays, and the freedom to explore your way.</p>
    <div class="lux-hero-actions"><a class="btn btn-gold" href="modules/packages/browse.php">Explore journeys <span>↗</span></a><a class="lux-text-link" href="modules/trip_planner.php">Build my trip <span>→</span></a></div>
    <form method="GET" action="search.php" class="lux-search">
      <label><span>YOUR NEXT DESTINATION</span><input type="text" name="q" placeholder="Where would you like to go?" required></label>
      <button type="submit" aria-label="Start planning">Find your trip <span>→</span></button>
    </form>
  </div>
  <div class="lux-hero-note"><span>✦</span> Your journey, beautifully arranged</div>
</section>

<section class="trust-strip" aria-label="Travel benefits">
 <div><span class="trust-icon">✧</span><p><strong>Made for you</strong><small>Trips that fit your style</small></p></div>
 <div><span class="trust-icon">◇</span><p><strong>Clear pricing</strong><small>Plan with confidence</small></p></div>
 <div><span class="trust-icon">⌁</span><p><strong>One easy place</strong><small>Stays, travel and tours</small></p></div>
 <div><span class="trust-icon">♡</span><p><strong>Memories first</strong><small>Experiences worth keeping</small></p></div>
</section>

<section class="lux-section destinations-section">
 <div class="lux-section-head"><div><span class="lux-kicker dark-kicker">A WORLD OF POSSIBILITIES</span><h2>Where will you <em>wander?</em></h2><p>From slow beach mornings to mountain adventures, find a place that feels like you.</p></div><a class="lux-arrow-link" href="modules/packages/browse.php">Discover all destinations <span>↗</span></a></div>
 <div class="destination-grid">
 <?php foreach ($destinations as $i => $d): ?>
  <a class="destination-card dest-card-<?php echo $i+1; ?>" href="modules/destination.php?name=<?php echo urlencode($d[0]); ?>">
   <img src="<?php echo htmlspecialchars(tp_img($d[2],1000,82)); ?>" data-backup="<?php echo htmlspecialchars(tp_backup_url($d[2],1000)); ?>" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg" alt="Travel destination: <?php echo htmlspecialchars($d[0]); ?>" loading="lazy">
   <span class="destination-overlay"></span><span class="destination-label"><small><?php echo htmlspecialchars($d[3]); ?></small><strong><?php echo htmlspecialchars($d[0]); ?></strong><span class="destination-arrow">↗</span></span>
  </a>
 <?php endforeach; ?>
 </div>
</section>

<section class="experience-band">
 <div class="experience-photo"><img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1200&q=85" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg" alt="Travellers exploring a scenic destination" loading="lazy"><span class="photo-caption">GO BEYOND THE ORDINARY</span></div>
 <div class="experience-copy"><span class="lux-kicker dark-kicker">TRAVEL, YOUR WAY</span><h2>More than a trip.<br><em>A story to tell.</em></h2><p>Choose a ready-made escape or shape your own itinerary. Compare stays, transport and local rides, then keep your plans and bookings together in one place.</p><ul><li><span>✓</span> Flexible trip planning for your budget</li><li><span>✓</span> Tour packages for every kind of traveller</li><li><span>✓</span> Booking history and trip details in one account</li></ul><a class="btn btn-dark" href="modules/trip_planner.php">Plan your escape <span>→</span></a></div>
</section>

<section class="lux-section package-section">
 <div class="lux-section-head"><div><span class="lux-kicker dark-kicker">CURATED FOR YOUR NEXT CHAPTER</span><h2>Journeys worth <em>taking.</em></h2><p>Explore hand-picked ideas for your next getaway.</p></div><a class="lux-arrow-link" href="modules/packages/browse.php">View all packages <span>↗</span></a></div>
 <?php if (!$featured): ?><div class="empty-packages"><p>New journeys are being prepared. Explore destinations or create a custom trip in the meantime.</p><a class="btn btn-dark" href="modules/trip_planner.php">Build a trip</a></div>
 <?php else: ?><div class="lux-package-grid">
 <?php foreach ($featured as $i => $p): $finalPrice = (float)$p['package_price'] * (1 - (float)$p['discount'] / 100); $destinationName = strtolower((string)$p['destination']);
    $imgId = tp_package_photo($p['destination'], $p['package_name']); ?>
  <article class="lux-package-card"><a class="lux-package-image" href="modules/packages/details.php?id=<?php echo (int)$p['package_id']; ?>"><img src="<?php echo htmlspecialchars(tp_img($imgId,900,82)); ?>" data-backup="<?php echo htmlspecialchars(tp_backup_url($imgId,900)); ?>" data-fallback="/TravelPlanner1/assets/images/destination-fallback.svg" alt="<?php echo htmlspecialchars($p['destination']); ?> tour" loading="lazy"><span><?php echo (int)$p['days']; ?> days / <?php echo max(0,(int)$p['days']-1); ?> nights</span></a><div class="lux-package-body"><div class="lux-package-destination">⌖ <?php echo htmlspecialchars($p['destination']); ?></div><h3><?php echo htmlspecialchars($p['package_name']); ?></h3><p><?php echo htmlspecialchars($p['description']); ?></p><div class="lux-package-bottom"><div><small>Starting from</small><strong>₹<?php echo number_format($finalPrice, 0); ?></strong><small>/ person</small></div><?php if ((float)$p['discount'] > 0): ?><span class="lux-discount"><?php echo (float)$p['discount']; ?>% OFF</span><?php endif; ?></div><a class="lux-card-link" href="modules/packages/details.php?id=<?php echo (int)$p['package_id']; ?>">Explore package <span>→</span></a></div></article>
 <?php endforeach; ?></div><?php endif; ?>
</section>

<section class="service-section"><div class="lux-section-head"><div><span class="lux-kicker">EVERY DETAIL, THOUGHTFULLY CONNECTED</span><h2>All your travel essentials.</h2></div></div><div class="service-grid">
 <a href="modules/hotels/browse.php" class="service-card"><span class="service-symbol">⌂</span><h3>Beautiful stays</h3><p>Find hotels and rooms for restful nights.</p><span class="service-go">Explore hotels ↗</span></a>
 <a href="modules/transport/browse.php" class="service-card"><span class="service-symbol">✈</span><h3>Getting there</h3><p>Compare available transport options for your journey.</p><span class="service-go">Find transport ↗</span></a>
 <a href="modules/local_travel/browse.php" class="service-card"><span class="service-symbol">⌁</span><h3>Explore locally</h3><p>Arrange a vehicle for your destination.</p><span class="service-go">Browse local travel ↗</span></a>
 <a href="modules/trip_planner.php" class="service-card"><span class="service-symbol">✧</span><h3>Your trip planner</h3><p>Bring your destination and budget together.</p><span class="service-go">Start planning ↗</span></a>
 </div></section>

<section class="lux-quote"><span class="quote-mark">“</span><p>The best journeys answer questions you never thought to ask.</p><span class="quote-rule"></span><small>MAKE ROOM FOR WONDER</small></section>
<section class="lux-cta"><div><span class="lux-kicker">THE WORLD IS WAITING</span><h2>Shall we make it <em>unforgettable?</em></h2><p>Your next favourite memory is one thoughtful plan away.</p></div><a class="btn btn-gold" href="modules/trip_planner.php">Start planning <span>→</span></a></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
