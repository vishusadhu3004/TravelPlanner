<?php
require_once __DIR__ . '/config.php';

// Guard: every admin page includes this after checking admin session
if (!isset($_SESSION['admin_id'])) {
    header("Location: /TravelPlanner1/admin/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Travel Planner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="/TravelPlanner1/assets/css/style.css">
    <link rel="stylesheet" href="/TravelPlanner1/assets/css/admin.css">
</head>
<body>
<header class="site-header">
    <div class="logo"><a href="/TravelPlanner1/admin/dashboard.php">Travel Planner — Admin</a></div>
    <input type="checkbox" id="nav-toggle" class="nav-toggle-checkbox">
    <label for="nav-toggle" class="nav-toggle-label" aria-label="Menu">
        <span></span><span></span><span></span>
    </label>
    <nav>
        <a href="/TravelPlanner1/admin/dashboard.php">Dashboard</a>
        <a href="/TravelPlanner1/admin/manage_users.php">Users</a>
        <a href="/TravelPlanner1/admin/manage_hotels.php">Hotels</a>
        <a href="/TravelPlanner1/admin/manage_transport.php">Transport</a>
        <a href="/TravelPlanner1/admin/manage_packages.php">Packages</a>
        <a href="/TravelPlanner1/admin/manage_bookings.php">Bookings</a>
        <a href="/TravelPlanner1/admin/manage_local_travel.php">Local Travel</a>
        <a href="/TravelPlanner1/admin/manage_feedback.php">Feedback</a>
        <a href="/TravelPlanner1/admin/reports.php">Reports</a>
        <a href="/TravelPlanner1/admin/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a>
    </nav>
</header>
<main class="site-main page-wide">

