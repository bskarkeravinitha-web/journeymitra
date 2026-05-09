<?php 
require_once 'config.php';

// This file is identical to packages.php but handles search from homepage
// Get search parameters
$region = isset($_GET['region']) ? sanitize_input($_GET['region']) : '';
$state = isset($_GET['state']) ? sanitize_input($_GET['state']) : '';
$place = isset($_GET['place']) ? sanitize_input($_GET['place']) : '';

// Build query
$query = "SELECT * FROM packages WHERE status='active'";
$conditions = [];

if($region) {
    $conditions[] = "region = '$region'";
}
if($state) {
    $conditions[] = "state = '$state'";
}
if($place) {
    $conditions[] = "place_category = '$place'";
}

if(count($conditions) > 0) {
    $query .= " AND " . implode(" AND ", $conditions);
}

$query .= " ORDER BY created_at DESC";
$result = $conn->query($query);

// Redirect to packages.php with same filters
$url = "packages.php?";
if($region) $url .= "region=" . urlencode($region) . "&";
if($state) $url .= "state=" . urlencode($state) . "&";
if($place) $url .= "place=" . urlencode($place);

redirect($url);
?>