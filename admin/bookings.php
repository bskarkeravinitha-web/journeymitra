<?php
require_once '../config.php';

if(!is_admin_logged_in()) {
    redirect('login.php');
}

// Add cancellation_reason column if not exists (safe to run multiple times)
$conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS cancellation_reason TEXT NULL DEFAULT NULL");

// ── Handle CONFIRM (GET) ───────────────────────────────────────────────────
if(isset($_GET['action']) && $_GET['action'] == 'confirm' && isset($_GET['id'])) {
    $booking_id = (int)$_GET['id'];
    $conn->query("UPDATE bookings SET status='confirmed', cancellation_reason=NULL WHERE id=$booking_id");
    $_SESSION['success'] = "Booking #$booking_id has been confirmed!";
    redirect('bookings.php');
}

// ── Handle CANCEL with reason (POST) ──────────────────────────────────────
if(isset($_POST['action']) && $_POST['action'] == 'cancel' && isset($_POST['booking_id'])) {
    $booking_id = (int)$_POST['booking_id'];
    $reason     = trim(mysqli_real_escape_string($conn, $_POST['cancellation_reason'] ?? ''));
    if(!$reason) $reason = 'No reason provided';
    $conn->query("UPDATE bookings SET status='cancelled', cancellation_reason='$reason' WHERE id=$booking_id");
    $_SESSION['success'] = "Booking #$booking_id has been cancelled.";
    redirect('bookings.php');
}

// ── Filter ─────────────────────────────────────────────────────────────────
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : 'all';

$query = "SELECT b.*, p.package_name, p.place_name, p.state, c.name as customer_name 
          FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          LEFT JOIN customers c ON b.customer_id = c.id 
          WHERE 1=1";

if($status_filter != 'all') {
    $query .= " AND b.status = '$status_filter'";
}
$query .= " ORDER BY b.created_at DESC";
$bookings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    .admin-container { display: flex; height: 100vh; overflow: hidden; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; min-height: 100vh; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .admin-header { padding: 25px 20px; background: rgba(255,107,53,0.1); border-bottom: 2px solid var(--primary-color); }
    .admin-header h3 { color: #fff; font-size: 18px; }
    .admin-menu { list-style: none; padding: 20px 0; }
    .admin-menu li a { display: block; padding: 15px 25px; color: #fff; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
    .admin-menu li a:hover, .admin-menu li a.active { background: rgba(255,107,53,0.1); border-left-color: var(--primary-color); color: #ff6b35; }
    .admin-menu li a i { margin-right: 10px; width: 20px; }
    .admin-content { flex: 1; background: #f5f6fa; overflow-y: auto; height: 100vh; }
    .admin-topbar { background: #fff; padding: 20px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
    .admin-main { padding: 30px; }
    .filter-tabs { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
    .filter-tab { padding: 10px 20px; background: #fff; border: 2px solid #eee; border-radius: 25px; text-decoration: none; color: var(--dark-color); transition: all 0.3s; }
    .filter-tab:hover, .filter-tab.active { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
    .data-table { background: #fff; border-radius: 10px; overflow-x: auto; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
    .table-header { background: var(--dark-color); color: #fff; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8f9fa; padding: 15px; text-align: left; font-weight: 600; color: var(--dark-color); white-space: nowrap; }
    td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; }
    .badge { padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
    .badge-pending  { background: #fff3cd; color: #856404; }
    .badge-confirmed { background: #d4edda; color: #155724; }
    .badge-cancelled { background: #f8d7da; color: #721c24; }
    .action-btns { display: flex; gap: 5px; flex-wrap: wrap; }
    .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; color: #fff; cursor: pointer; border: none; font-weight: 600; }
    .btn-success { background: #28a745; }
    .btn-danger  { background: #dc3545; }
    .btn-warning { background: #fd7e14; }
    .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    .cancel-reason-text { font-size: 12px; color: #dc3545; margin-top: 5px; font-style: italic; }

    /* ── Modal ── */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 9999; align-items: center; justify-content: center; }
    .modal-overlay.open { display: flex; }
    .modal-box { background: #fff; border-radius: 12px; padding: 32px; width: 460px; max-width: 95vw; box-shadow: 0 10px 40px rgba(0,0,0,0.2); animation: popIn .2s ease; }
    @keyframes popIn { from { transform: scale(.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .modal-box h3 { color: #dc3545; margin-bottom: 8px; display: flex; align-items: center; gap: 10px; }
    .modal-box p  { color: #555; margin-bottom: 18px; font-size: 14px; }
    .modal-box textarea { width: 100%; border: 2px solid #ddd; border-radius: 8px; padding: 12px; font-size: 14px; resize: vertical; min-height: 100px; outline: none; transition: border .2s; }
    .modal-box textarea:focus { border-color: #dc3545; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
    .btn-modal-cancel { padding: 10px 20px; background: #eee; color: #333; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
    .btn-modal-submit { padding: 10px 20px; background: #dc3545; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
    .btn-modal-submit:hover { background: #c82333; }
    </style>
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-topbar">
            <h2>Manage Bookings</h2>
            <div>
                <span style="color:#666;">Welcome, </span>
                <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
            </div>
        </div>

        <div class="admin-main">
            <?php if(isset($_SESSION['success'])): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); endif; ?>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="bookings.php?status=all"       class="filter-tab <?= $status_filter=='all'       ? 'active':'' ?>"><i class="fas fa-list"></i> All</a>
                <a href="bookings.php?status=pending"   class="filter-tab <?= $status_filter=='pending'   ? 'active':'' ?>"><i class="fas fa-clock"></i> Pending</a>
                <a href="bookings.php?status=confirmed" class="filter-tab <?= $status_filter=='confirmed' ? 'active':'' ?>"><i class="fas fa-check-circle"></i> Confirmed</a>
                <a href="bookings.php?status=cancelled" class="filter-tab <?= $status_filter=='cancelled' ? 'active':'' ?>"><i class="fas fa-times-circle"></i> Cancelled</a>
            </div>

            <!-- Bookings Table -->
            <div class="data-table">
                <div class="table-header">
                    <span><i class="fas fa-calendar-check"></i> Bookings (<?= $bookings->num_rows ?>)</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Destination</th>
                            <th>Travel Date</th>
                            <th>Travelers</th>
                            <th>Amount</th>
                            <th>Status / Reason</th>
                            <th>Booked On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($booking = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $booking['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($booking['name']) ?></strong><br>
                                <small><?= htmlspecialchars($booking['email']) ?></small><br>
                                <small><?= htmlspecialchars($booking['phone']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($booking['package_name']) ?></td>
                            <td><?= htmlspecialchars($booking['place_name']) ?>, <?= htmlspecialchars($booking['state']) ?></td>
                            <td><?= !empty($booking['travel_date']) ? date('d M, Y', strtotime($booking['travel_date'])) : '—' ?></td>
                            <td><?= $booking['num_adults'] ?> A, <?= $booking['num_children'] ?> C</td>
                            <td><strong>₹<?= number_format($booking['total_amount']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $booking['status'] ?>"><?= ucfirst($booking['status']) ?></span>
                                <?php if($booking['status'] == 'cancelled' && !empty($booking['cancellation_reason'])): ?>
                                <div class="cancel-reason-text">
                                    <i class="fas fa-comment-alt"></i>
                                    <?= htmlspecialchars($booking['cancellation_reason']) ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M, Y', strtotime($booking['created_at'])) ?></td>
                            <td>
                                <div class="action-btns">
                                    <?php if($booking['status'] == 'pending'): ?>
                                        <a href="bookings.php?action=confirm&id=<?= $booking['id'] ?>" class="btn-sm btn-success">
                                            <i class="fas fa-check"></i> Confirm
                                        </a>
                                        <button type="button" class="btn-sm btn-danger" onclick="openCancelModal(<?= $booking['id'] ?>, '<?= htmlspecialchars(addslashes($booking['name'])) ?>')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    <?php elseif($booking['status'] == 'confirmed'): ?>
                                        <button type="button" class="btn-sm btn-danger" onclick="openCancelModal(<?= $booking['id'] ?>, '<?= htmlspecialchars(addslashes($booking['name'])) ?>')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    <?php elseif($booking['status'] == 'cancelled'): ?>
                                        <a href="bookings.php?action=confirm&id=<?= $booking['id'] ?>" class="btn-sm btn-success">
                                            <i class="fas fa-redo"></i> Re-confirm
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ── Cancellation Reason Modal ── -->
<div class="modal-overlay" id="cancelModal">
    <div class="modal-box">
        <h3><i class="fas fa-ban"></i> Cancel Booking</h3>
        <p id="modalDesc">Please provide a reason for cancelling this booking. This will be shown to the customer.</p>
        <form method="POST" action="bookings.php">
            <input type="hidden" name="action" value="cancel">
            <input type="hidden" name="booking_id" id="modalBookingId" value="">
            <textarea name="cancellation_reason" id="cancelReasonText" placeholder="e.g. Package unavailable on selected date, Insufficient participants, etc." required></textarea>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal()">
                    <i class="fas fa-arrow-left"></i> Go Back
                </button>
                <button type="submit" class="btn-modal-submit">
                    <i class="fas fa-ban"></i> Cancel Booking
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCancelModal(bookingId, customerName) {
    document.getElementById('modalBookingId').value = bookingId;
    document.getElementById('modalDesc').textContent =
        'Booking #' + bookingId + ' — ' + customerName + '. Please give a reason for cancellation. This will be visible to the customer.';
    document.getElementById('cancelReasonText').value = '';
    document.getElementById('cancelModal').classList.add('open');
    document.getElementById('cancelReasonText').focus();
}
function closeModal() {
    document.getElementById('cancelModal').classList.remove('open');
}
// Close on outside click
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
</body>
</html>
