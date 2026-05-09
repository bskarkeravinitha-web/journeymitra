<?php
require_once '../config.php';
require_customer();
$pkg = isset($_GET['package_id']) ? (int)$_GET['package_id'] : 0;
header("Location: my-reviews.php" . ($pkg ? "?write=$pkg" : ""));
exit;
