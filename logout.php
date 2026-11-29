<?php
require_once __DIR__ . '/../includes/config.php';

// Destroy all session data
$_SESSION = [];
session_destroy();

header("Location: ../index.php");
exit;
