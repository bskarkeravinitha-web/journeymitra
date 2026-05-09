<?php
require_once '../config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Get all packages
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$region_filter = isset($_GET['region']) ? sanitize_input($_GET['region']) : '';

$query = "SELECT * FROM packages WHERE 1=1";

if($search) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $query .= " AND (package_name LIKE '%$search_safe%' OR place_name LIKE '%$search_safe%' OR state LIKE '%$search_safe%')";
}

if($region_filter) {
    $region_safe = mysqli_real_escape_string($conn, $region_filter);
    $query .= " AND region = '$region_safe'";
}

$query .= " ORDER BY created_at DESC";
$packages = $conn->query($query);

if (!$packages) {
    die("Database error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    .admin-container { display: flex; height: 100vh; overflow: hidden; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; min-height: 100vh; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .admin-header { padding: 25px 20px; background: rgba(255,107,53,0.1); border-bottom: 2px solid var(--primary-color); }
    .admin-menu { list-style: none; padding: 20px 0; }
    .admin-menu li a { display: block; padding: 15px 25px; color: #fff; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
    .admin-menu li a:hover, .admin-menu li a.active { background: rgba(255,107,53,0.1); border-left-color: var(--primary-color); }
    .admin-menu li a i { margin-right: 10px; width: 20px; }
    .admin-content { flex: 1; background: #f5f6fa; overflow-y: auto; height: 100vh; }
    .admin-topbar { background: #fff; padding: 20px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
    .admin-main { padding: 30px; }
    .search-bar { display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap; }
    .search-bar input, .search-bar select { padding: 12px; border: 1px solid #ddd; border-radius: 5px; }
    .data-table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
    .table-header { background: var(--dark-color); color: #fff; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8f9fa; padding: 15px; text-align: left; font-weight: 600; color: var(--dark-color); }
    td { padding: 15px; border-bottom: 1px solid #eee; }
    .package-thumb { width: 80px; height: 60px; object-fit: cover; border-radius: 5px; }
    .badge { padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; }
    .badge-active { background: #d4edda; color: #155724; }
    .badge-inactive { background: #f8d7da; color: #721c24; }
    .action-btns { display: flex; gap: 8px; }
    .btn-sm { padding: 6px 12px; font-size: 13px; border-radius: 4px; text-decoration: none; display: inline-block; transition: all 0.3s; }
    .btn-edit { background: #17a2b8; color: #fff; }
    .btn-delete { background: #dc3545; color: #fff; }
    .btn-edit:hover { background: #138496; }
    .btn-delete:hover { background: #c82333; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>

        <div class="admin-content">
            <div class="admin-topbar">
                <h2>Manage Packages</h2>
                <div>
                    <span style="color: #666;">Welcome, </span>
                    <strong><?= $_SESSION['admin_username'] ?></strong>
                </div>
            </div>

            <div class="admin-main">
                <!-- Search Bar -->
                <div class="search-bar">
                    <input type="text" placeholder="Search packages..." value="<?= htmlspecialchars($search) ?>" onkeyup="searchPackages(this.value)">
                    <select onchange="filterRegion(this.value)">
                        <option value="">All Regions</option>
                        <option value="West India" <?= $region_filter == 'West India' ? 'selected' : '' ?>>West India</option>
                        <option value="North India" <?= $region_filter == 'North India' ? 'selected' : '' ?>>North India</option>
                        <option value="South India" <?= $region_filter == 'South India' ? 'selected' : '' ?>>South India</option>
                        <option value="East India" <?= $region_filter == 'East India' ? 'selected' : '' ?>>East India</option>
                    </select>
                    <a href="add-package.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Package
                    </a>
                </div>

                <!-- Packages Table -->
                <div class="data-table">
                    <div class="table-header">
                        <span><i class="fas fa-box"></i> All Packages (<?= $packages->num_rows ?>)</span>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Package Name</th>
                                <th>Destination</th>
                                <th>Region</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($package = $packages->fetch_assoc()): ?>
                            <tr>
                                <td><img src="../images/packages/<?= $package['image'] ?>" class="package-thumb" onerror="this.src='../images/packages/default.jpg'" loading="lazy" decoding="async"></td>
                                <td><strong><?= htmlspecialchars($package['package_name']) ?></strong></td>
                                <td><?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?></td>
                                <td><?= htmlspecialchars($package['region']) ?></td>
                                <td><?= htmlspecialchars($package['duration']) ?></td>
                                <td><strong>₹<?= number_format($package['price']) ?></strong></td>
                                <td><span class="badge badge-<?= $package['status'] ?>"><?= ucfirst($package['status']) ?></span></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="edit-package.php?id=<?= $package['id'] ?>" class="btn-sm btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete-package.php?id=<?= $package['id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this package?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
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

    <script>
    function searchPackages(query) {
        window.location.href = 'packages.php?search=' + encodeURIComponent(query);
    }
    
    function filterRegion(region) {
        window.location.href = 'packages.php?region=' + encodeURIComponent(region);
    }
    </script>
</body>
</html>