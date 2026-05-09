<?php
require_once 'config.php';

header('Content-Type: application/json');

$search = trim($_GET['search'] ?? $_GET['email'] ?? '');
$safe   = $search ? mysqli_real_escape_string($conn, $search) : '';
$data   = [];

// ── Logged-in user: find by customer_id first, then also by email/phone ──
if (is_logged_in()) {
    $cid   = (int)$_SESSION['customer_id'];
    $cemail = mysqli_real_escape_string($conn, $_SESSION['customer_email'] ?? '');

    // Build combined query: customer_id match OR email match OR phone match
    $where = "customer_id = $cid";
    if ($cemail) {
        $where .= " OR customer_email = '$cemail' OR (contact_type='email' AND contact='$cemail')";
    }
    if ($safe) {
        $isPhone = preg_match('/^[0-9]{10}$/', $search);
        if ($isPhone) {
            $where .= " OR (contact_type='phone' AND (contact='$safe' OR contact='+91$safe'))";
        } else {
            $where .= " OR customer_email='$safe' OR (contact_type='email' AND contact='$safe')";
        }
    }

    $result = $conn->query(
        "SELECT id, message, admin_response, status, created_at, contact, contact_type
         FROM enquiries
         WHERE $where
         ORDER BY created_at DESC LIMIT 15"
    );
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = formatRow($row);
        }
    }
    echo json_encode(array_values(array_unique($data, SORT_REGULAR)));
    exit;
}

// ── Guest: must provide search term ──
if (empty($search)) {
    echo json_encode([]);
    exit;
}

$isPhone = preg_match('/^[0-9]{10}$/', $search);

if ($isPhone) {
    $result = $conn->query(
        "SELECT id, message, admin_response, status, created_at, contact, contact_type
         FROM enquiries
         WHERE contact_type='phone' AND (contact='$safe' OR contact='+91$safe')
         ORDER BY created_at DESC LIMIT 10"
    );
} else {
    $result = $conn->query(
        "SELECT id, message, admin_response, status, created_at, contact, contact_type
         FROM enquiries
         WHERE customer_email='$safe'
            OR (contact_type='email' AND contact='$safe')
         ORDER BY created_at DESC LIMIT 10"
    );
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = formatRow($row);
    }
}

echo json_encode($data);

function formatRow($row) {
    return [
        'id'             => $row['id'],
        'message'        => htmlspecialchars(substr($row['message'] ?? '', 0, 150)),
        'admin_response' => htmlspecialchars($row['admin_response'] ?? ''),
        'status'         => $row['status'],
        'created_at'     => date('d M, Y h:i A', strtotime($row['created_at'])),
        'contact'        => htmlspecialchars($row['contact'] ?? ''),
        'contact_type'   => $row['contact_type'] ?? '',
    ];
}
