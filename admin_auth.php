<?php
// Include this at the top of every admin page (after config.php)
// Blocks access unless an admin is logged in.
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
