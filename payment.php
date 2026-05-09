<?php
require_once 'config.php';
require_customer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('packages.php');
}

// Collect booking form data passed through
$package_id       = (int)($_POST['package_id'] ?? 0);
$name             = trim($_POST['name'] ?? '');
$email            = trim($_POST['email'] ?? '');
$phone            = trim($_POST['phone'] ?? '');
$travel_date      = trim($_POST['travel_date'] ?? '');
$num_adults       = max(1, (int)($_POST['num_adults'] ?? 1));
$num_children     = max(0, (int)($_POST['num_children'] ?? 0));
$special_requests = trim($_POST['special_requests'] ?? '');

// Validate
if (!$package_id || !$name || !$email || !$phone || !$travel_date) {
    $_SESSION['error'] = 'Please fill in all required fields.';
    redirect("package-details.php?id=$package_id");
}

// Get package
$pkg = $conn->query("SELECT * FROM packages WHERE id=$package_id AND status='active'");
if (!$pkg || $pkg->num_rows === 0) {
    redirect('packages.php');
}
$package      = $pkg->fetch_assoc();
$price        = (float)$package['price'];
$total_amount = $price * $num_adults;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment — JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: #f0f2f7; font-family: 'Segoe UI', system-ui, sans-serif; min-height: 100vh; }

    .pay-page {
        max-width: 960px;
        margin: 0 auto;
        padding: 30px 16px 60px;
    }

    /* Back link */
    .pay-back {
        display: inline-flex; align-items: center; gap: 6px;
        color: #666; font-size: 13px; text-decoration: none;
        margin-bottom: 24px; transition: color .2s;
    }
    .pay-back:hover { color: #FF6B35; }

    .pay-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
        align-items: start;
    }
    @media(max-width:768px){ .pay-grid { grid-template-columns: 1fr; } }

    .pay-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(0,0,0,.08);
        overflow: hidden;
    }
    .pay-card-head {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        padding: 20px 24px;
        display: flex; align-items: center; gap: 10px;
        color: #fff; font-size: 16px; font-weight: 700;
    }
    .pay-card-head i { color: #FF6B35; font-size: 18px; }
    .pay-card-body { padding: 24px; }

    /* Order summary */
    .summary-row {
        display: flex; justify-content: space-between;
        padding: 10px 0; border-bottom: 1px solid #f5f5f5;
        font-size: 14px; color: #555;
    }
    .summary-row:last-child { border: none; }
    .summary-row strong { color: #1a1a2e; }
    .summary-total {
        display: flex; justify-content: space-between; align-items: center;
        margin-top: 16px; padding: 16px;
        background: linear-gradient(135deg, #fff8f4, #fff3ec);
        border-radius: 10px;
        border: 1.5px solid rgba(255,107,53,.2);
    }
    .summary-total span { font-size: 13px; color: #666; }
    .summary-total .amount { font-size: 26px; font-weight: 800; color: #FF6B35; }

    /* Payment method tabs */
    .pay-tabs {
        display: flex; gap: 0;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px; overflow: hidden;
        margin-bottom: 24px;
    }
    .pay-tab {
        flex: 1; padding: 12px;
        text-align: center; cursor: pointer;
        font-size: 13px; font-weight: 600; color: #666;
        background: #f9fafb;
        border: none; transition: all .2s;
        display: flex; flex-direction: column; align-items: center; gap: 5px;
    }
    .pay-tab i { font-size: 20px; }
    .pay-tab.active { background: #FF6B35; color: #fff; }
    .pay-tab:not(.active):hover { background: #fff8f4; color: #FF6B35; }

    /* Payment panels */
    .pay-panel { display: none; }
    .pay-panel.active { display: block; }

    /* Form inputs */
    .fg { margin-bottom: 16px; }
    .fg label { display: block; font-size: 12px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 6px; }
    .fg input, .fg select {
        width: 100%; padding: 12px 14px;
        border: 1.5px solid #e5e7eb; border-radius: 10px;
        font-size: 14px; color: #1f2937; background: #f9fafb;
        transition: border-color .2s, box-shadow .2s;
        outline: none;
    }
    .fg input:focus, .fg select:focus {
        border-color: #FF6B35;
        box-shadow: 0 0 0 3px rgba(255,107,53,.1);
        background: #fff;
    }
    .fg-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* Card preview */
    .card-preview {
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        border-radius: 14px; padding: 20px 22px;
        margin-bottom: 20px; color: #fff;
        position: relative; overflow: hidden;
        min-height: 120px;
    }
    .card-preview::after {
        content: '';
        position: absolute; right: -30px; top: -30px;
        width: 140px; height: 140px; border-radius: 50%;
        background: rgba(255,107,53,.15);
    }
    .card-chip { 
        width: 34px; height: 26px;
        background: linear-gradient(135deg, #f7a240, #FF6B35);
        border-radius: 5px; margin-bottom: 16px;
    }
    .card-num { font-size: 17px; letter-spacing: 3px; margin-bottom: 12px; font-family: monospace; }
    .card-meta { display: flex; justify-content: space-between; font-size: 12px; opacity: .7; }
    .card-brand { position: absolute; right: 20px; top: 16px; font-size: 28px; opacity: .5; }

    /* UPI section */
    .upi-box {
        text-align: center; padding: 20px;
        border: 2px dashed #e5e7eb; border-radius: 12px;
        margin-bottom: 16px; background: #f9fafb;
    }
    .upi-box img { width: 80px; margin-bottom: 10px; opacity: .8; }
    .upi-apps { display: flex; justify-content: center; gap: 12px; margin: 12px 0; }
    .upi-app {
        width: 52px; height: 52px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; border: 1.5px solid #e5e7eb; background: #fff;
        cursor: pointer; transition: transform .15s, border-color .15s;
    }
    .upi-app:hover { transform: translateY(-2px); border-color: #FF6B35; }

    /* Net banking */
    .bank-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 8px; margin-bottom: 16px; }
    .bank-card {
        border: 1.5px solid #e5e7eb; border-radius: 8px;
        padding: 10px; text-align: center; cursor: pointer;
        transition: all .2s; background: #fff;
    }
    .bank-card:hover { border-color: #FF6B35; background: #fff8f4; }
    .bank-card.selected { border-color: #FF6B35; background: #fff8f4; }
    .bank-card i { font-size: 22px; color: #FF6B35; display: block; margin-bottom: 4px; }
    .bank-card span { font-size: 11px; font-weight: 600; color: #444; }

    /* Security badge */
    .secure-badge {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 14px; background: #f0fdf4;
        border-radius: 8px; font-size: 12px; color: #15803d;
        border: 1px solid #bbf7d0; margin-bottom: 16px;
    }

    /* Pay button */
    .btn-pay {
        width: 100%; padding: 15px;
        background: linear-gradient(135deg, #FF6B35, #f7a240);
        color: #fff; border: none; border-radius: 12px;
        font-size: 16px; font-weight: 800; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: transform .2s, box-shadow .2s;
        letter-spacing: .3px;
    }
    .btn-pay:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(255,107,53,.45); }
    .btn-pay:active { transform: translateY(0); }

    /* Processing overlay */
    .pay-processing {
        display: none;
        position: fixed; inset: 0; z-index: 9999;
        background: rgba(0,0,0,.6);
        backdrop-filter: blur(4px);
        align-items: center; justify-content: center;
        flex-direction: column; gap: 16px;
    }
    .pay-processing.show { display: flex; }
    .spinner {
        width: 56px; height: 56px; border-radius: 50%;
        border: 5px solid rgba(255,255,255,.2);
        border-top-color: #FF6B35;
        animation: spin .8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .pay-processing p { color: #fff; font-size: 16px; font-weight: 600; }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="pay-page">
    <a href="package-details.php?id=<?= $package_id ?>" class="pay-back">
        <i class="fas fa-arrow-left"></i> Back to Package
    </a>

    <div class="pay-grid">

        <!-- LEFT: Payment form -->
        <div>
            <div class="pay-card">
                <div class="pay-card-head">
                    <i class="fas fa-lock"></i> Secure Payment
                </div>
                <div class="pay-card-body">

                    <div class="secure-badge">
                        <i class="fas fa-shield-alt"></i>
                        256-bit SSL encrypted &nbsp;·&nbsp; Powered by JourneyMitra Pay
                    </div>

                    <!-- Method tabs -->
                    <div class="pay-tabs">
                        <button class="pay-tab active" onclick="switchTab('card',this)">
                            <i class="fas fa-credit-card"></i> Card
                        </button>
                        <button class="pay-tab" onclick="switchTab('upi',this)">
                            <i class="fas fa-mobile-alt"></i> UPI
                        </button>
                        <button class="pay-tab" onclick="switchTab('netbanking',this)">
                            <i class="fas fa-university"></i> Net Banking
                        </button>
                        <button class="pay-tab" onclick="switchTab('wallet',this)">
                            <i class="fas fa-wallet"></i> Wallet
                        </button>
                    </div>

                    <!-- CARD Panel -->
                    <div class="pay-panel active" id="panel-card">
                        <div class="card-preview" id="cardPreview">
                            <span class="card-brand"><i class="fas fa-credit-card"></i></span>
                            <div class="card-chip"></div>
                            <div class="card-num" id="previewNum">•••• •••• •••• ••••</div>
                            <div class="card-meta">
                                <div>
                                    <div style="font-size:9px;opacity:.5;margin-bottom:2px;">CARD HOLDER</div>
                                    <div id="previewName">YOUR NAME</div>
                                </div>
                                <div>
                                    <div style="font-size:9px;opacity:.5;margin-bottom:2px;">EXPIRES</div>
                                    <div id="previewExp">MM/YY</div>
                                </div>
                            </div>
                        </div>

                        <div class="fg">
                            <label>Card Number</label>
                            <input type="text" id="cardNum" maxlength="19" placeholder="1234 5678 9012 3456"
                                oninput="formatCard(this)" style="font-family:monospace;letter-spacing:2px;">
                        </div>
                        <div class="fg">
                            <label>Cardholder Name</label>
                            <input type="text" id="cardName" placeholder="Name as on card"
                                oninput="document.getElementById('previewName').textContent=this.value.toUpperCase()||'YOUR NAME'">
                        </div>
                        <div class="fg-row">
                            <div class="fg">
                                <label>Expiry Date</label>
                                <input type="text" id="cardExp" maxlength="5" placeholder="MM/YY"
                                    oninput="formatExpiry(this)">
                            </div>
                            <div class="fg">
                                <label>CVV</label>
                                <input type="password" id="cardCvv" maxlength="4" placeholder="•••">
                            </div>
                        </div>
                    </div>

                    <!-- UPI Panel -->
                    <div class="pay-panel" id="panel-upi">
                        <div class="upi-box">
                            <div style="font-size:32px;margin-bottom:8px;">📱</div>
                            <p style="font-weight:700;color:#1a1a2e;margin-bottom:4px;">Pay via UPI</p>
                            <p style="font-size:13px;color:#888;">Choose your preferred UPI app</p>
                            <div class="upi-apps">
                                <div class="upi-app" title="Google Pay">💸</div>
                                <div class="upi-app" title="PhonePe">📲</div>
                                <div class="upi-app" title="Paytm">🏦</div>
                                <div class="upi-app" title="BHIM">🇮🇳</div>
                            </div>
                        </div>
                        <div class="fg">
                            <label>Enter UPI ID</label>
                            <input type="text" placeholder="yourname@upi" style="text-align:center;font-size:15px;">
                        </div>
                    </div>

                    <!-- Net Banking Panel -->
                    <div class="pay-panel" id="panel-netbanking">
                        <div class="bank-grid">
                            <?php
                            $banks = [
                                ['fas fa-piggy-bank','SBI'],['fas fa-landmark','HDFC'],
                                ['fas fa-building','ICICI'],['fas fa-university','Axis'],
                                ['fas fa-coins','PNB'],['fas fa-money-bill','Kotak'],
                            ];
                            foreach($banks as $b): ?>
                            <div class="bank-card" onclick="selectBank(this)">
                                <i class="<?= $b[0] ?>"></i>
                                <span><?= $b[1] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="fg">
                            <label>Or select another bank</label>
                            <select><option>-- Select Bank --</option>
                                <option>State Bank of India</option>
                                <option>HDFC Bank</option>
                                <option>ICICI Bank</option>
                                <option>Axis Bank</option>
                                <option>Punjab National Bank</option>
                                <option>Kotak Mahindra Bank</option>
                                <option>Bank of Baroda</option>
                                <option>Canara Bank</option>
                                <option>Union Bank of India</option>
                            </select>
                        </div>
                    </div>

                    <!-- Wallet Panel -->
                    <div class="pay-panel" id="panel-wallet">
                        <div class="bank-grid">
                            <?php
                            $wallets = [
                                ['💰','Paytm'],['📱','PhonePe'],['💳','Amazon Pay'],
                                ['🏦','Mobikwik'],['💸','Freecharge'],['🎯','Ola Money'],
                            ];
                            foreach($wallets as $w): ?>
                            <div class="bank-card" onclick="selectBank(this)">
                                <span style="font-size:24px;display:block;margin-bottom:4px;"><?= $w[0] ?></span>
                                <span><?= $w[1] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Pay button (submits to process-payment.php) -->
                    <form method="POST" action="process-payment.php" id="payForm">
                        <!-- Pass all booking data -->
                        <input type="hidden" name="package_id"       value="<?= $package_id ?>">
                        <input type="hidden" name="name"             value="<?= htmlspecialchars($name) ?>">
                        <input type="hidden" name="email"            value="<?= htmlspecialchars($email) ?>">
                        <input type="hidden" name="phone"            value="<?= htmlspecialchars($phone) ?>">
                        <input type="hidden" name="travel_date"      value="<?= htmlspecialchars($travel_date) ?>">
                        <input type="hidden" name="num_adults"       value="<?= $num_adults ?>">
                        <input type="hidden" name="num_children"     value="<?= $num_children ?>">
                        <input type="hidden" name="special_requests" value="<?= htmlspecialchars($special_requests) ?>">
                        <input type="hidden" name="total_amount"     value="<?= $total_amount ?>">
                        <input type="hidden" name="payment_method"   id="payMethod" value="card">

                        <button type="button" class="btn-pay" onclick="initiatePayment()">
                            <i class="fas fa-lock"></i>
                            Pay ₹<?= number_format($total_amount) ?> Securely
                        </button>
                    </form>

                    <p style="text-align:center;font-size:11px;color:#aaa;margin-top:12px;">
                        <i class="fas fa-shield-alt"></i> Your payment information is encrypted and secure
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT: Order summary -->
        <div>
            <div class="pay-card">
                <div class="pay-card-head">
                    <i class="fas fa-receipt"></i> Order Summary
                </div>
                <div class="pay-card-body">
                    <?php if(!empty($package['image'])): ?>
                    <img src="images/packages/<?= str_replace(' ','%20',$package['image']) ?>"
                         onerror="this.style.display='none'"
                         style="width:100%;height:160px;object-fit:cover;border-radius:10px;margin-bottom:16px;">
                    <?php endif; ?>

                    <div style="font-size:16px;font-weight:800;color:#1a1a2e;margin-bottom:4px;">
                        <?= htmlspecialchars($package['package_name']) ?>
                    </div>
                    <div style="font-size:13px;color:#888;margin-bottom:16px;">
                        <i class="fas fa-map-marker-alt" style="color:#FF6B35;"></i>
                        <?= htmlspecialchars($package['place_name']) ?>, <?= htmlspecialchars($package['state']) ?>
                        &nbsp;·&nbsp;
                        <i class="fas fa-clock"></i> <?= htmlspecialchars($package['duration']) ?>
                    </div>

                    <div class="summary-row"><span>Traveller</span><strong><?= htmlspecialchars($name) ?></strong></div>
                    <div class="summary-row"><span>Travel Date</span><strong><?= date('d M Y', strtotime($travel_date)) ?></strong></div>
                    <div class="summary-row"><span>Adults</span><strong><?= $num_adults ?></strong></div>
                    <?php if($num_children > 0): ?>
                    <div class="summary-row"><span>Children</span><strong><?= $num_children ?></strong></div>
                    <?php endif; ?>
                    <div class="summary-row"><span>Price/Adult</span><strong>₹<?= number_format($price) ?></strong></div>

                    <div class="summary-total">
                        <span>Total Amount</span>
                        <span class="amount">₹<?= number_format($total_amount) ?></span>
                    </div>

                    <div style="margin-top:16px;padding:12px;background:#f8f9fb;border-radius:8px;font-size:12px;color:#666;line-height:1.6;">
                        <i class="fas fa-info-circle" style="color:#FF6B35;"></i>
                        Booking confirmation will be sent to <strong><?= htmlspecialchars($email) ?></strong> within 24 hours.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Processing overlay -->
<div class="pay-processing" id="processingOverlay">
    <div class="spinner"></div>
    <p id="processingText">Processing Payment...</p>
</div>

<script>
// Tab switching
function switchTab(tab, btn) {
    document.querySelectorAll('.pay-tab').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.pay-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
    document.getElementById('payMethod').value = tab;
}

// Bank/wallet selection
function selectBank(el) {
    el.closest('.bank-grid').querySelectorAll('.bank-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
}

// Card number formatting
function formatCard(el) {
    let v = el.value.replace(/\D/g,'').substring(0,16);
    el.value = v.replace(/(.{4})/g,'$1 ').trim();
    // Update preview
    let display = v.padEnd(16,'•');
    document.getElementById('previewNum').textContent =
        display.substring(0,4)+' '+display.substring(4,8)+' '+display.substring(8,12)+' '+display.substring(12,16);
    // Detect card type
    let brand = document.querySelector('.card-brand i');
    if (/^4/.test(v)) { brand.className = 'fab fa-cc-visa'; }
    else if (/^5[1-5]/.test(v)) { brand.className = 'fab fa-cc-mastercard'; }
    else if (/^3[47]/.test(v)) { brand.className = 'fab fa-cc-amex'; }
    else { brand.className = 'fas fa-credit-card'; }
}

// Expiry formatting
function formatExpiry(el) {
    let v = el.value.replace(/\D/g,'');
    if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2,4);
    el.value = v;
    document.getElementById('previewExp').textContent = v || 'MM/YY';
}

// Initiate payment with animation
function initiatePayment() {
    const method = document.getElementById('payMethod').value;
    const msgs = {
        card: 'Processing card payment...',
        upi: 'Connecting to UPI...',
        netbanking: 'Redirecting to bank...',
        wallet: 'Processing wallet payment...'
    };
    const overlay = document.getElementById('processingOverlay');
    document.getElementById('processingText').textContent = msgs[method] || 'Processing...';
    overlay.classList.add('show');

    // Simulate 2.5 second gateway delay then submit
    setTimeout(function() {
        document.getElementById('processingText').textContent = 'Verifying payment...';
        setTimeout(function() {
            document.getElementById('payForm').submit();
        }, 1200);
    }, 1500);
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
