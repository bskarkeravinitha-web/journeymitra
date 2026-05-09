<?php
require_once '../config.php';
require_admin();

$customers = $conn->query("
    SELECT 
        c.id,
        c.name,
        c.email,
        c.phone,
        c.address,
        c.created_at,
        COUNT(b.id) AS total_bookings
    FROM customers c
    LEFT JOIN bookings b ON c.id = b.customer_id
    GROUP BY c.id
    ORDER BY c.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - Admin | JourneyMitra</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f6fa;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; min-height: 100vh; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        .admin-header { padding: 25px 20px; background: rgba(255,107,53,0.1); border-bottom: 2px solid var(--primary-color, #ff6b35); }
        .admin-header h3 { color: #fff; font-size: 18px; }
        .admin-menu { list-style: none; padding: 20px 0; }
        .admin-menu li a { display: block; padding: 15px 25px; color: #fff; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
        .admin-menu li a:hover, .admin-menu li a.active { background: rgba(255,107,53,0.1); border-left-color: #ff6b35; color: #ff6b35; }
        .admin-menu li a i { margin-right: 10px; width: 20px; }

        /* CONTENT AREA */
        .admin-content {
            flex: 1;
            background: #f5f6fa;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background: #fff;
            padding: 18px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-topbar h2 {
            font-size: 22px;
            color: #1a1a2e;
        }

        .admin-main {
            padding: 30px;
        }

        /* TABLE CARD */
        .data-table {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 25px;
            font-weight: 600;
            font-size: 16px;
            background: #1a1a2e;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #f1f3f6;
            padding: 14px 16px;
            font-size: 14px;
            color: #333;
            text-align: left;
        }

        tbody td {
            padding: 14px 16px;
            font-size: 14px;
            color: #444;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        td strong {
            color: #1a1a2e;
        }

        /* EMPTY STATE */
        .empty-state {
            padding: 50px;
            text-align: center;
            color: #777;
        }

        .empty-state i {
            margin-bottom: 10px;
            color: #bbb;
        }
    </style>
</head>

<body>

<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-topbar">
            <h2>Customers</h2>
            <div>
                <span style="color:#777;">Welcome, </span>
                <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
            </div>
        </div>

        <div class="admin-main">

            <div class="data-table">
                <div class="table-header">
                    <i class="fas fa-users"></i>
                    All Customers (<?= $customers->num_rows ?>)
                </div>

                <?php if ($customers->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Total Bookings</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = $customers->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $c['id'] ?></td>
                            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['phone']) ?></td>
                            <td><?= htmlspecialchars($c['address'] ?? '—') ?></td>
                            <td><?= $c['total_bookings'] ?></td>
                            <td><?= date('d M, Y', strtotime($c['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-user-slash fa-2x"></i>
                        <p>No customers found.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

</body>
</html>
