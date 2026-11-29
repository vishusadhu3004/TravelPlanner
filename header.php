<?php
require_once __DIR__ . '/config.php';
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b21b6">
    <meta name="description" content="Discover thoughtful tour packages, beautiful stays and personalised travel planning with Smart Tours & Travels.">
    <title>Smart Tours &amp; Travels | Journeys worth taking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="stylesheet" href="/TravelPlanner1/assets/css/style.css?v=aurora1">
</head>
<body>
<header class="site-header">
    <div class="logo"><a href="/TravelPlanner1/index.php">Smart Tours <span style="color:#8b5cf6">&amp;</span> Travels</a></div>
    <input type="checkbox" id="nav-toggle" class="nav-toggle-checkbox">
    <label for="nav-toggle" class="nav-toggle-label" aria-label="Menu">
        <span></span><span></span><span></span>
    </label>
    <nav>
        <a href="/TravelPlanner1/index.php">Home</a>
        <a href="/TravelPlanner1/modules/trip_planner.php">Plan a Trip</a>
        <a href="/TravelPlanner1/modules/hotels/browse.php">Hotels</a>
        <a href="/TravelPlanner1/modules/transport/browse.php">Transport</a>
        <a href="/TravelPlanner1/modules/local_travel/browse.php">Local Travel</a>
        <a href="/TravelPlanner1/modules/packages/browse.php">Packages</a>
        <a href="/TravelPlanner1/search.php">🔍 Search</a>
        <?php if ($loggedIn): ?>
            <a href="/TravelPlanner1/bookings/history.php">My Bookings</a>
            <a href="/TravelPlanner1/account/profile.php">Profile</a>
            <a href="/TravelPlanner1/auth/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
        <?php else: ?>
            <a href="/TravelPlanner1/auth/login.php">Login</a>
            <a href="/TravelPlanner1/auth/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main>
