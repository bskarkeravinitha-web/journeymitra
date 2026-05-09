<?php
require_once '../config.php';
if(!is_admin_logged_in()) redirect('login.php');

// ── Date range helper ──────────────────────────────────────────────────
$period = isset($_GET['period']) ? $_GET['period'] : 'monthly';
$year   = isset($_GET['year'])   ? (int)$_GET['year']   : (int)date('Y');
$month  = isset($_GET['month'])  ? (int)$_GET['month']  : (int)date('m');
$week   = isset($_GET['week'])   ? (int)$_GET['week']   : (int)date('W');

switch ($period) {
    case 'weekly':
        // ISO week — Monday to Sunday
        $date_from = date('Y-m-d', strtotime($year.'W'.sprintf('%02d',$week).'1'));
        $date_to   = date('Y-m-d', strtotime($year.'W'.sprintf('%02d',$week).'7'));
        $label     = "Week $week, $year (".date('d M',strtotime($date_from))." – ".date('d M Y',strtotime($date_to)).")";
        break;
    case 'yearly':
        $date_from = "$year-01-01";
        $date_to   = "$year-12-31";
        $label     = "Year $year";
        break;
    default: // monthly
        $date_from = "$year-".sprintf('%02d',$month)."-01";
        $date_to   = date('Y-m-t', strtotime($date_from));
        $label     = date('F Y', strtotime($date_from));
        break;
}

$df = $date_from.' 00:00:00';
$dt = $date_to  .' 23:59:59';

// ── Stats ──────────────────────────────────────────────────────────────
$stats = [];

// Bookings
$r = $conn->query("SELECT COUNT(*) c, SUM(total_amount) rev, status FROM bookings
                   WHERE created_at BETWEEN '$df' AND '$dt' GROUP BY status");
$stats['bookings'] = ['total'=>0,'confirmed'=>0,'pending'=>0,'cancelled'=>0,'revenue'=>0];
if($r) while($row=$r->fetch_assoc()) {
    $stats['bookings']['total'] += $row['c'];
    $stats['bookings'][$row['status']] = $row['c'];
    if($row['status']=='confirmed') $stats['bookings']['revenue'] = $row['rev'] ?? 0;
}

// New customers
$r2 = $conn->query("SELECT COUNT(*) c FROM customers WHERE created_at BETWEEN '$df' AND '$dt'");
$stats['new_customers'] = $r2 ? $r2->fetch_assoc()['c'] : 0;

// New enquiries
$r3 = $conn->query("SELECT COUNT(*) c FROM enquiries WHERE created_at BETWEEN '$df' AND '$dt'");
$stats['enquiries'] = $r3 ? $r3->fetch_assoc()['c'] : 0;

// New reviews
$r4 = $conn->query("SELECT COUNT(*) c FROM reviews WHERE created_at BETWEEN '$df' AND '$dt'");
$stats['reviews'] = $r4 ? $r4->fetch_assoc()['c'] : 0;

// Enquiries breakdown
$enq_by_status = $conn->query("SELECT status, COUNT(*) c FROM enquiries WHERE created_at BETWEEN '$df' AND '$dt' GROUP BY status");
$stats['enq_new'] = 0; $stats['enq_responded'] = 0;
if($enq_by_status) while($row=$enq_by_status->fetch_assoc()) {
    if($row['status']=='new') $stats['enq_new']=$row['c'];
    else $stats['enq_responded'] += $row['c'];
}

// Packages overview (total active, by region)
$pkg_stats = $conn->query("SELECT region, COUNT(*) c FROM packages WHERE status='active' GROUP BY region ORDER BY region");
$stats['packages_by_region'] = [];
if($pkg_stats) while($row=$pkg_stats->fetch_assoc()) $stats['packages_by_region'][$row['region']] = $row['c'];

// New contact messages
$r5 = $conn->query("SELECT COUNT(*) c FROM contact_messages WHERE created_at BETWEEN '$df' AND '$dt'" );
$stats['contact_msgs'] = $r5 ? $r5->fetch_assoc()['c'] : 0;

// Top states
$top_states = $conn->query("SELECT p.state, COUNT(b.id) cnt, SUM(b.total_amount) rev
    FROM bookings b JOIN packages p ON b.package_id=p.id
    WHERE b.created_at BETWEEN '$df' AND '$dt'
    GROUP BY p.state ORDER BY cnt DESC LIMIT 8");

// Revenue by booking status (all time in period)
$rev_breakdown = $conn->query("SELECT status, COUNT(*) c, COALESCE(SUM(total_amount),0) rev
    FROM bookings WHERE created_at BETWEEN '$df' AND '$dt' GROUP BY status");
$stats['rev_breakdown'] = [];
if($rev_breakdown) while($row=$rev_breakdown->fetch_assoc()) $stats['rev_breakdown'][$row['status']] = ['c'=>$row['c'], 'rev'=>$row['rev']];

// Top packages by bookings
$top_pkgs = $conn->query("SELECT p.package_name, p.region, COUNT(b.id) cnt, SUM(b.total_amount) rev
    FROM bookings b JOIN packages p ON b.package_id=p.id
    WHERE b.created_at BETWEEN '$df' AND '$dt'
    GROUP BY b.package_id ORDER BY cnt DESC LIMIT 10");

// Bookings by region
$by_region = $conn->query("SELECT p.region, COUNT(b.id) cnt, SUM(b.total_amount) rev
    FROM bookings b JOIN packages p ON b.package_id=p.id
    WHERE b.created_at BETWEEN '$df' AND '$dt'
    GROUP BY p.region ORDER BY cnt DESC");

// Daily/monthly booking chart data
if($period == 'monthly' || $period == 'weekly') {
    $chart_sql = "SELECT DATE(created_at) d, COUNT(*) c, SUM(total_amount) r
                  FROM bookings WHERE created_at BETWEEN '$df' AND '$dt'
                  GROUP BY DATE(created_at) ORDER BY d";
} else {
    $chart_sql = "SELECT DATE_FORMAT(created_at,'%Y-%m') d, COUNT(*) c, SUM(total_amount) r
                  FROM bookings WHERE created_at BETWEEN '$df' AND '$dt'
                  GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY d";
}
$chart_data = $conn->query($chart_sql);
$chart_labels = []; $chart_counts = []; $chart_rev = [];
if($chart_data) while($row=$chart_data->fetch_assoc()){
    $chart_labels[] = $row['d'];
    $chart_counts[] = (int)$row['c'];
    $chart_rev[]    = (float)$row['r'];
}

// Recent bookings in period
$recent = $conn->query("SELECT b.*, p.package_name, c.name cname, c.email cemail
    FROM bookings b
    JOIN packages p ON b.package_id=p.id
    LEFT JOIN customers c ON b.customer_id=c.id
    WHERE b.created_at BETWEEN '$df' AND '$dt'
    ORDER BY b.created_at DESC LIMIT 20");

// Year list for select
$yr_res = $conn->query("SELECT DISTINCT YEAR(created_at) yr FROM bookings ORDER BY yr DESC");
$years = [];
if($yr_res) while($row=$yr_res->fetch_assoc()) $years[]=$row['yr'];
if(!in_array($year,$years)) $years[] = date('Y');
sort($years); $years = array_reverse($years);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports — JourneyMitra Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    .admin-container { display: flex; height: 100vh; overflow: hidden; }
    .admin-sidebar { width: 250px; background: #1a1a2e; color: #fff; min-height: 100vh; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
    .admin-header { padding:25px 20px; background:rgba(255,107,53,.1); border-bottom:2px solid var(--primary-color); }
    .admin-header h3 { color:#fff; font-size:16px; }
    .admin-menu { list-style:none; padding:20px 0; }
    .admin-menu li a { display:flex; align-items:center; padding:15px 25px; color:#fff; text-decoration:none; transition:all .3s; border-left:3px solid transparent; font-size:14px; }
    .admin-menu li a:hover, .admin-menu li a.active { background:rgba(255,107,53,.1); border-left-color:var(--primary-color); color:#ff6b35; }
    .admin-menu li a i { margin-right:10px; width:20px; }
    .admin-content { flex: 1; background: #f5f6fa; overflow-y: auto; height: 100vh; }
    .admin-topbar { background:#fff; padding:20px 30px; box-shadow:0 2px 10px rgba(0,0,0,.08); display:flex; justify-content:space-between; align-items:center; }
    .admin-topbar h2 { font-size:20px; color:#1a1a2e; display:flex; align-items:center; gap:10px; }
    .admin-main { padding:28px 30px; }

    /* Filter bar */
    .rpt-filter {
        background:#fff; border-radius:12px; padding:20px 24px;
        box-shadow:0 2px 12px rgba(0,0,0,.07); margin-bottom:28px;
        display:flex; align-items:flex-end; gap:18px; flex-wrap:wrap;
    }
    .rpt-filter .fg { display:flex; flex-direction:column; gap:6px; }
    .rpt-filter label { font-size:12px; font-weight:600; color:#555; text-transform:uppercase; letter-spacing:.4px; }
    .rpt-filter select { padding:10px 14px; border:1.5px solid #e5e7eb; border-radius:8px; font-size:14px; color:#1a1a2e; background:#fff; cursor:pointer; }
    .rpt-filter select:focus { outline:none; border-color:#FF6B35; }
    .btn-filter { padding:10px 22px; background:#FF6B35; color:#fff; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; transition:.2s; }
    .btn-filter:hover { background:#e55a2b; }

    /* Download buttons */
    .rpt-actions { display:flex; gap:12px; margin-bottom:28px; flex-wrap:wrap; }
    .btn-dl { display:flex; align-items:center; gap:8px; padding:11px 22px; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; transition:.2s; }
    .btn-dl:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(0,0,0,.15); }
    .btn-pdf  { background:#e74c3c; color:#fff; }
    .period-badge { background:linear-gradient(135deg,#FF6B35,#f7a240); color:#fff; padding:6px 16px; border-radius:20px; font-size:13px; font-weight:600; }

    /* Stat cards */
    .rpt-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:18px; margin-bottom:28px; }
    .sc { background:#fff; border-radius:12px; padding:22px 20px; box-shadow:0 2px 12px rgba(0,0,0,.07); border-top:4px solid; position:relative; overflow:hidden; }
    .sc::after { content:''; position:absolute; right:-10px; bottom:-10px; width:70px; height:70px; border-radius:50%; opacity:.08; }
    .sc-orange { border-color:#FF6B35; } .sc-orange::after { background:#FF6B35; }
    .sc-green  { border-color:#27ae60; } .sc-green::after  { background:#27ae60; }
    .sc-blue   { border-color:#3498db; } .sc-blue::after   { background:#3498db; }
    .sc-purple { border-color:#9b59b6; } .sc-purple::after { background:#9b59b6; }
    .sc-red    { border-color:#e74c3c; } .sc-red::after    { background:#e74c3c; }
    .sc-teal   { border-color:#1abc9c; } .sc-teal::after   { background:#1abc9c; }
    .sc i { font-size:28px; opacity:.7; margin-bottom:12px; display:block; }
    .sc-orange i { color:#FF6B35; } .sc-green i { color:#27ae60; }
    .sc-blue i { color:#3498db; } .sc-purple i { color:#9b59b6; }
    .sc-red i { color:#e74c3c; } .sc-teal i { color:#1abc9c; }
    .sc h3 { font-size:30px; font-weight:800; color:#1a1a2e; margin-bottom:4px; }
    .sc p { font-size:13px; color:#888; }

    /* Charts */
    .charts-row { display:grid; grid-template-columns:2fr 1fr; gap:22px; margin-bottom:28px; }
    .chart-box { background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 12px rgba(0,0,0,.07); }
    .chart-box h4 { font-size:15px; color:#1a1a2e; font-weight:700; margin-bottom:18px; display:flex; align-items:center; gap:8px; }
    .chart-box h4 i { color:#FF6B35; }
    @media(max-width:900px){ .charts-row { grid-template-columns:1fr; } }

    /* Tables */
    .rpt-table-box { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,.07); margin-bottom:28px; }
    .rpt-table-head { background:#1a1a2e; color:#fff; padding:16px 22px; font-size:15px; font-weight:600; display:flex; align-items:center; gap:10px; }
    .rpt-table-head i { color:#FF6B35; }
    table { width:100%; border-collapse:collapse; }
    th { background:#f8f9fa; padding:13px 16px; text-align:left; font-size:13px; font-weight:700; color:#374151; white-space:nowrap; }
    td { padding:13px 16px; border-bottom:1px solid #f3f4f6; font-size:13.5px; color:#444; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#fafafa; }
    .badge { padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700; }
    .badge-confirmed { background:#d4edda; color:#155724; }
    .badge-pending   { background:#fff3cd; color:#856404; }
    .badge-cancelled { background:#f8d7da; color:#721c24; }
    .no-data { text-align:center; padding:40px; color:#aaa; font-size:14px; }
    </style>
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="admin-topbar">
            <h2><i class="fas fa-chart-line" style="color:#FF6B35;"></i> Reports & Analytics</h2>
            <div><span style="color:#666;">Welcome, </span><strong><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></strong></div>
        </div>

        <div class="admin-main" id="reportContent">

            <!-- Filter bar -->
            <form method="GET" class="rpt-filter" id="filterForm">
                <div class="fg">
                    <label>Report Period</label>
                    <select name="period" id="periodSel" onchange="togglePeriodFields()">
                        <option value="weekly"  <?= $period=='weekly' ?'selected':'' ?>>Weekly</option>
                        <option value="monthly" <?= $period=='monthly'?'selected':'' ?>>Monthly</option>
                        <option value="yearly"  <?= $period=='yearly' ?'selected':'' ?>>Yearly</option>
                    </select>
                </div>
                <div class="fg" id="yearField">
                    <label>Year</label>
                    <select name="year">
                        <?php foreach($years as $y): ?>
                        <option value="<?=$y?>" <?=$y==$year?'selected':''?>><?=$y?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fg" id="monthField" <?=$period=='weekly'||$period=='yearly'?'style="display:none"':''?>>
                    <label>Month</label>
                    <select name="month">
                        <?php for($m=1;$m<=12;$m++): ?>
                        <option value="<?=$m?>" <?=$m==$month?'selected':''?>><?=date('F',mktime(0,0,0,$m,1))?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="fg" id="weekField" <?=$period!='weekly'?'style="display:none"':''?>>
                    <label>Week No.</label>
                    <select name="week">
                        <?php for($wk=1;$wk<=52;$wk++): ?>
                        <option value="<?=$wk?>" <?=$wk==$week?'selected':''?>>Week <?=$wk?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Generate Report</button>
            </form>

            <!-- Period label + download buttons -->
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
                <div><span class="period-badge"><i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($label) ?></span></div>
                <div class="rpt-actions" style="margin-bottom:0;">
                    <button class="btn-dl btn-pdf" onclick="downloadPDF()"><i class="fas fa-file-pdf"></i> Download PDF Report</button>
                </div>
            </div>

            <!-- Stats cards -->
            <div class="rpt-stats">
                <div class="sc sc-orange">
                    <i class="fas fa-calendar-check"></i>
                    <h3><?= $stats['bookings']['total'] ?></h3>
                    <p>Total Bookings</p>
                </div>
                <div class="sc sc-green">
                    <i class="fas fa-rupee-sign"></i>
                    <h3>₹<?= number_format($stats['bookings']['revenue']) ?></h3>
                    <p>Revenue (Confirmed)</p>
                </div>
                <div class="sc sc-blue">
                    <i class="fas fa-check-circle"></i>
                    <h3><?= $stats['bookings']['confirmed'] ?? 0 ?></h3>
                    <p>Confirmed Bookings</p>
                </div>
                <div class="sc sc-red">
                    <i class="fas fa-clock"></i>
                    <h3><?= $stats['bookings']['pending'] ?? 0 ?></h3>
                    <p>Pending Bookings</p>
                </div>
                <div class="sc sc-purple">
                    <i class="fas fa-user-plus"></i>
                    <h3><?= $stats['new_customers'] ?></h3>
                    <p>New Customers</p>
                </div>
                <div class="sc sc-teal">
                    <i class="fas fa-question-circle"></i>
                    <h3><?= $stats['enquiries'] ?></h3>
                    <p>New Enquiries</p>
                </div>
            </div>

            <!-- Charts row -->
            <div class="charts-row">
                <div class="chart-box">
                    <h4><i class="fas fa-chart-bar"></i> Bookings Timeline</h4>
                    <canvas id="bookingChart" height="100"></canvas>
                </div>
                <div class="chart-box">
                    <h4><i class="fas fa-chart-pie"></i> Booking Status</h4>
                    <canvas id="statusChart" height="180"></canvas>
                </div>
            </div>

            <!-- Top packages -->
            <div class="rpt-table-box">
                <div class="rpt-table-head"><i class="fas fa-trophy"></i> Top Packages by Bookings</div>
                <?php if($top_pkgs && $top_pkgs->num_rows > 0): ?>
                <table id="topPkgTable">
                    <thead><tr>
                        <th>#</th><th>Package Name</th><th>Region</th>
                        <th>Bookings</th><th>Revenue</th>
                    </tr></thead>
                    <tbody>
                    <?php $i=1; while($r=$top_pkgs->fetch_assoc()): ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><strong><?= htmlspecialchars($r['package_name']) ?></strong></td>
                        <td><?= htmlspecialchars($r['region']) ?></td>
                        <td><?= $r['cnt'] ?></td>
                        <td>₹<?= number_format($r['rev'] ?? 0) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="no-data"><i class="fas fa-inbox"></i> No bookings in this period.</p>
                <?php endif; ?>
            </div>

            <!-- Region breakdown -->
            <div class="rpt-table-box">
                <div class="rpt-table-head"><i class="fas fa-map-marker-alt"></i> Bookings by Region</div>
                <?php if($by_region && $by_region->num_rows > 0): ?>
                <table id="regionTable">
                    <thead><tr><th>Region</th><th>Total Bookings</th><th>Revenue</th></tr></thead>
                    <tbody>
                    <?php while($r=$by_region->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['region']) ?></td>
                        <td><?= $r['cnt'] ?></td>
                        <td>₹<?= number_format($r['rev'] ?? 0) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="no-data"><i class="fas fa-inbox"></i> No regional data.</p>
                <?php endif; ?>
            </div>

            <!-- Top States -->
            <?php if(!empty($stats['packages_by_region'])): ?>
            <div class="rpt-table-box">
                <div class="rpt-table-head"><i class="fas fa-box"></i> Packages Overview (Active)</div>
                <table>
                    <thead><tr><th>Region</th><th>Active Packages</th></tr></thead>
                    <tbody>
                    <?php foreach($stats['packages_by_region'] as $reg=>$cnt): ?>
                    <tr><td><?=htmlspecialchars($reg)?></td><td><?=$cnt?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Enquiries + Contact Summary -->
            <div class="rpt-table-box">
                <div class="rpt-table-head"><i class="fas fa-question-circle"></i> Enquiries & Contact Messages</div>
                <table>
                    <thead><tr><th>Type</th><th>Count in Period</th></tr></thead>
                    <tbody>
                        <tr><td><span class="badge badge-pending">New Enquiries</span></td><td><?=$stats['enq_new']?></td></tr>
                        <tr><td><span class="badge badge-confirmed">Responded Enquiries</span></td><td><?=$stats['enq_responded']?></td></tr>
                        <tr><td><span class="badge" style="background:#d1ecf1;color:#0c5460;">Contact Messages</span></td><td><?=$stats['contact_msgs']?></td></tr>
                        <tr><td><strong>New Customer Reviews</strong></td><td><?=$stats['reviews']?></td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Revenue Breakdown -->
            <?php if(!empty($stats['rev_breakdown'])): ?>
            <div class="rpt-table-box">
                <div class="rpt-table-head"><i class="fas fa-rupee-sign"></i> Revenue Breakdown by Status</div>
                <table>
                    <thead><tr><th>Status</th><th>Count</th><th>Amount</th></tr></thead>
                    <tbody>
                    <?php foreach($stats['rev_breakdown'] as $st=>$d): ?>
                    <tr>
                        <td><span class="badge badge-<?=$st?>"><?=ucfirst($st)?></span></td>
                        <td><?=$d['c']?></td>
                        <td>₹<?=number_format($d['rev'])?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Recent bookings -->
            <div class="rpt-table-box">
                <div class="rpt-table-head"><i class="fas fa-list"></i> Bookings in Period (latest 20)</div>
                <?php if($recent && $recent->num_rows > 0): ?>
                <table id="recentTable">
                    <thead><tr>
                        <th>#</th><th>Customer</th><th>Package</th>
                        <th>Travel Date</th><th>Amount</th><th>Status</th><th>Booked On</th>
                    </tr></thead>
                    <tbody>
                    <?php $i=1; while($r=$recent->fetch_assoc()): ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td>
                            <strong><?= htmlspecialchars($r['cname'] ?: $r['name']) ?></strong><br>
                            <small style="color:#888;"><?= htmlspecialchars($r['cemail'] ?: $r['email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($r['package_name']) ?></td>
                        <td><?= date('d M Y', strtotime($r['travel_date'])) ?></td>
                        <td>₹<?= number_format($r['total_amount']) ?></td>
                        <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="no-data"><i class="fas fa-inbox"></i> No bookings in this period.</p>
                <?php endif; ?>
            </div>

        </div><!-- /admin-main -->
    </div>
</div>

<script>
// ── Period toggle ──────────────────────────────────────
function togglePeriodFields() {
    var p = document.getElementById('periodSel').value;
    document.getElementById('monthField').style.display = (p==='monthly') ? '' : 'none';
    document.getElementById('weekField').style.display  = (p==='weekly')  ? '' : 'none';
}

// ── Chart.js ───────────────────────────────────────────
var labels  = <?= json_encode($chart_labels) ?>;
var counts  = <?= json_encode($chart_counts) ?>;
var revs    = <?= json_encode($chart_rev) ?>;

// Bookings timeline
var ctx1 = document.getElementById('bookingChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Bookings',
                data: counts,
                backgroundColor: 'rgba(255,107,53,0.8)',
                borderRadius: 4,
                yAxisID: 'y'
            },
            {
                label: 'Revenue (₹)',
                data: revs,
                type: 'line',
                borderColor: '#27ae60',
                backgroundColor: 'rgba(39,174,96,0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top' } },
        scales: {
            y:  { type: 'linear', position: 'left',  beginAtZero: true, title: { display: true, text: 'Bookings' } },
            y1: { type: 'linear', position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, title: { display: true, text: 'Revenue ₹' } }
        }
    }
});

// Status donut
var ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Confirmed', 'Pending', 'Cancelled'],
        datasets: [{
            data: [<?= $stats['bookings']['confirmed']??0 ?>, <?= $stats['bookings']['pending']??0 ?>, <?= $stats['bookings']['cancelled']??0 ?>],
            backgroundColor: ['#27ae60','#f39c12','#e74c3c'],
            borderWidth: 3, borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: { callbacks: { label: function(c){ return c.label+': '+c.raw+' booking'+(c.raw!==1?'s':''); } } }
        }
    }
});

// ── PDF Download ───────────────────────────────────────
function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });
    const W = doc.internal.pageSize.getWidth();
    let y = 20;

    // Header
    doc.setFillColor(26, 26, 46);
    doc.rect(0, 0, W, 40, 'F');
    doc.setTextColor(255, 107, 53);
    doc.setFontSize(22); doc.setFont('helvetica','bold');
    doc.text('JourneyMitra', 14, 18);
    doc.setTextColor(255,255,255);
    doc.setFontSize(11); doc.setFont('helvetica','normal');
    doc.text('Admin Report — <?= addslashes($label) ?>', 14, 28);
    doc.text('Generated: ' + new Date().toLocaleDateString('en-IN',{day:'2-digit',month:'long',year:'numeric'}), W-14, 28, {align:'right'});
    doc.setTextColor(0,0,0);
    y = 52;

    // Stats summary boxes
    var statData = [
        ['Total Bookings',   '<?= $stats['bookings']['total'] ?>'],
        ['Revenue (Confirmed)', '₹<?= number_format($stats['bookings']['revenue']) ?>'],
        ['Confirmed',        '<?= $stats['bookings']['confirmed']??0 ?>'],
        ['Pending',          '<?= $stats['bookings']['pending']??0 ?>'],
        ['New Customers',    '<?= $stats['new_customers'] ?>'],
        ['New Enquiries',    '<?= $stats['enquiries'] ?>'],
    ];
    var cols = 3, bw = (W - 28 - (cols-1)*4) / cols, bh = 20;
    statData.forEach(function(s,i){
        var col = i % cols, row = Math.floor(i/cols);
        var bx = 14 + col*(bw+4), by = y + row*(bh+4);
        doc.setFillColor(245,246,250); doc.roundedRect(bx, by, bw, bh, 2, 2, 'F');
        doc.setFontSize(7); doc.setTextColor(136,136,136); doc.setFont('helvetica','normal');
        doc.text(s[0], bx+4, by+7);
        doc.setFontSize(12); doc.setTextColor(26,26,46); doc.setFont('helvetica','bold');
        doc.text(s[1], bx+4, by+16);
    });
    y += Math.ceil(statData.length/cols)*(bh+4) + 10;

    // Top packages table
    var topRows = [];
    document.querySelectorAll('#topPkgTable tbody tr').forEach(function(tr,i){
        var cells = tr.querySelectorAll('td');
        topRows.push([(i+1).toString(), cells[1].innerText.trim(), cells[2].innerText.trim(), cells[3].innerText.trim(), cells[4].innerText.trim()]);
    });
    if(topRows.length){
        doc.setFontSize(13); doc.setFont('helvetica','bold'); doc.setTextColor(26,26,46);
        doc.text('Top Packages', 14, y); y += 6;
        doc.autoTable({
            startY: y, margin: {left:14, right:14},
            head: [['#','Package','Region','Bookings','Revenue']],
            body: topRows,
            headStyles: { fillColor:[26,26,46], textColor:255, fontStyle:'bold', fontSize:9 },
            bodyStyles: { fontSize:9 },
            alternateRowStyles: { fillColor:[248,249,250] },
            styles: { cellPadding:3 }
        });
        y = doc.lastAutoTable.finalY + 10;
    }

    // Recent bookings table
    var recentRows = [];
    document.querySelectorAll('#recentTable tbody tr').forEach(function(tr){
        var cells = tr.querySelectorAll('td');
        recentRows.push([
            cells[1].querySelector('strong')?.innerText || cells[1].innerText,
            cells[2].innerText.trim(), cells[3].innerText.trim(),
            cells[4].innerText.trim(), cells[5].innerText.trim(), cells[6].innerText.trim()
        ]);
    });
    if(recentRows.length){
        if(y > 240){ doc.addPage(); y = 20; }
        doc.setFontSize(13); doc.setFont('helvetica','bold'); doc.setTextColor(26,26,46);
        doc.text('Bookings Detail', 14, y); y += 6;
        doc.autoTable({
            startY: y, margin: {left:14, right:14},
            head: [['Customer','Package','Travel Date','Amount','Status','Booked On']],
            body: recentRows,
            headStyles: { fillColor:[255,107,53], textColor:255, fontStyle:'bold', fontSize:8 },
            bodyStyles: { fontSize:8 },
            alternateRowStyles: { fillColor:[248,249,250] },
            styles: { cellPadding:2.5 },
            columnStyles: { 0:{cellWidth:32}, 1:{cellWidth:40} }
        });
    }

    // Enquiries & Contact table
    if(y > 230){ doc.addPage(); y = 20; }
    doc.setFontSize(13); doc.setFont('helvetica','bold'); doc.setTextColor(26,26,46);
    doc.text('Enquiries & Contact Summary', 14, y); y += 6;
    doc.autoTable({
        startY: y, margin: {left:14, right:14},
        head: [['Type', 'Count in Period']],
        body: [
            ['New Enquiries', '<?= $stats["enq_new"] ?>'],
            ['Responded Enquiries', '<?= $stats["enq_responded"] ?>'],
            ['Contact Messages', '<?= $stats["contact_msgs"] ?>'],
            ['New Customer Reviews', '<?= $stats["reviews"] ?>'],
        ],
        headStyles: { fillColor:[26,26,46], textColor:255, fontStyle:'bold', fontSize:9 },
        bodyStyles: { fontSize:9 }, alternateRowStyles: { fillColor:[248,249,250] },
        styles: { cellPadding:3 }
    });
    y = doc.lastAutoTable.finalY + 10;

    // Packages by region table
    if(y > 230){ doc.addPage(); y = 20; }
    var pkgRegRows = <?= json_encode(array_map(fn($r,$c)=>[$r,(string)$c], array_keys($stats['packages_by_region']), array_values($stats['packages_by_region']))) ?>;
    if(pkgRegRows.length){
        doc.setFontSize(13); doc.setFont('helvetica','bold'); doc.setTextColor(26,26,46);
        doc.text('Active Packages by Region', 14, y); y += 6;
        doc.autoTable({
            startY: y, margin: {left:14, right:14},
            head: [['Region', 'Active Packages']],
            body: pkgRegRows,
            headStyles: { fillColor:[39,174,96], textColor:255, fontStyle:'bold', fontSize:9 },
            bodyStyles: { fontSize:9 }, alternateRowStyles: { fillColor:[248,249,250] },
            styles: { cellPadding:3 }
        });
        y = doc.lastAutoTable.finalY + 10;
    }

    // Footer
    const totalPages = doc.getNumberOfPages();
    for(let pg=1;pg<=totalPages;pg++){
        doc.setPage(pg);
        doc.setFontSize(8); doc.setTextColor(180,180,180); doc.setFont('helvetica','normal');
        doc.text('JourneyMitra — Confidential Report', 14, 290);
        doc.text('Page '+pg+' of '+totalPages, W-14, 290, {align:'right'});
    }

    doc.save('JourneyMitra_Report_<?= str_replace([' ',','], ['_',''], $label) ?>.pdf');
}

</script>
</body>
</html>
