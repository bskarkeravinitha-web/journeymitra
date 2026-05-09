<?php
require_once 'config.php';
require_customer();

$booking_id  = (int)($_GET['booking_id'] ?? 0);
$customer_id = $_SESSION['customer_id'];

// Fetch the confirmed booking
$b = $conn->query("SELECT b.*, p.package_name, p.place_name, p.state, p.duration, p.image
    FROM bookings b JOIN packages p ON b.package_id=p.id
    WHERE b.id=$booking_id AND b.customer_id=$customer_id AND b.status='confirmed'");

if (!$b || $b->num_rows === 0) {
    $_SESSION['error'] = 'Booking not found or not yet confirmed by admin.';
    redirect('customer/my-bookings.php');
}
$booking = $b->fetch_assoc();

// Already paid?
if (!empty($booking['payment_txn'])) {
    redirect('customer/my-bookings.php');
}

$total_amount = (float)$booking['total_amount'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment — JourneyMitra</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: #f0f2f7; font-family: 'Segoe UI', system-ui, sans-serif; }
    .pay-page { max-width: 960px; margin: 0 auto; padding: 30px 16px 60px; }
    .pay-back { display:inline-flex;align-items:center;gap:6px;color:#666;font-size:13px;text-decoration:none;margin-bottom:24px;transition:color .2s; }
    .pay-back:hover { color:#FF6B35; }
    .pay-grid { display:grid; grid-template-columns:1fr 360px; gap:24px; align-items:start; }
    @media(max-width:768px){ .pay-grid{grid-template-columns:1fr;} }
    .pay-card { background:#fff; border-radius:16px; box-shadow:0 2px 20px rgba(0,0,0,.08); overflow:hidden; }
    .pay-card-head { background:linear-gradient(135deg,#1a1a2e,#16213e); padding:20px 24px; display:flex; align-items:center; gap:10px; color:#fff; font-size:16px; font-weight:700; }
    .pay-card-head i { color:#FF6B35; }
    .pay-card-body { padding:24px; }
    .confirmed-badge { display:flex; align-items:center; gap:10px; padding:14px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; margin-bottom:20px; font-size:13px; color:#15803d; font-weight:600; }
    .pay-tabs { display:flex; border:1.5px solid #e5e7eb; border-radius:10px; overflow:hidden; margin-bottom:22px; }
    .pay-tab { flex:1; padding:11px 8px; text-align:center; cursor:pointer; font-size:12px; font-weight:600; color:#666; background:#f9fafb; border:none; transition:all .2s; display:flex; flex-direction:column; align-items:center; gap:4px; }
    .pay-tab i { font-size:18px; }
    .pay-tab.active { background:#FF6B35; color:#fff; }
    .pay-tab:not(.active):hover { background:#fff8f4; color:#FF6B35; }
    .pay-panel { display:none; }
    .pay-panel.active { display:block; }
    .fg { margin-bottom:14px; }
    .fg label { display:block; font-size:11px; font-weight:700; color:#374151; text-transform:uppercase; letter-spacing:.4px; margin-bottom:5px; }
    .fg input,.fg select { width:100%; padding:11px 13px; border:1.5px solid #e5e7eb; border-radius:9px; font-size:14px; color:#1f2937; background:#f9fafb; transition:border-color .2s; outline:none; }
    .fg input:focus,.fg select:focus { border-color:#FF6B35; box-shadow:0 0 0 3px rgba(255,107,53,.1); background:#fff; }
    .fg-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
    .card-preview { background:linear-gradient(135deg,#1a1a2e,#0f3460); border-radius:12px; padding:18px 20px; margin-bottom:18px; color:#fff; position:relative; overflow:hidden; }
    .card-preview::after { content:''; position:absolute; right:-20px; top:-20px; width:120px; height:120px; border-radius:50%; background:rgba(255,107,53,.12); }
    .card-chip { width:30px; height:22px; background:linear-gradient(135deg,#f7a240,#FF6B35); border-radius:4px; margin-bottom:12px; }
    .card-num { font-size:15px; letter-spacing:3px; margin-bottom:10px; font-family:monospace; }
    .card-meta { display:flex; justify-content:space-between; font-size:11px; opacity:.7; }
    .card-brand { position:absolute; right:16px; top:14px; font-size:24px; opacity:.5; }
    .upi-box { text-align:center; padding:18px; border:2px dashed #e5e7eb; border-radius:10px; margin-bottom:14px; background:#f9fafb; }
    .upi-apps { display:flex; justify-content:center; gap:10px; margin:10px 0; }
    .upi-app { width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; border:1.5px solid #e5e7eb; background:#fff; cursor:pointer; transition:transform .15s,border-color .15s; }
    .upi-app:hover { transform:translateY(-2px); border-color:#FF6B35; }
    .bank-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-bottom:14px; }
    .bank-card { border:1.5px solid #e5e7eb; border-radius:7px; padding:9px; text-align:center; cursor:pointer; transition:all .2s; background:#fff; }
    .bank-card:hover,.bank-card.selected { border-color:#FF6B35; background:#fff8f4; }
    .bank-card i { font-size:20px; color:#FF6B35; display:block; margin-bottom:3px; }
    .bank-card span { font-size:10px; font-weight:600; color:#444; }
    .secure-badge { display:flex; align-items:center; gap:7px; padding:9px 12px; background:#f0fdf4; border-radius:7px; font-size:11px; color:#15803d; border:1px solid #bbf7d0; margin-bottom:14px; }
    .btn-pay { width:100%; padding:14px; background:linear-gradient(135deg,#FF6B35,#f7a240); color:#fff; border:none; border-radius:10px; font-size:15px; font-weight:800; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; transition:transform .2s,box-shadow .2s; }
    .btn-pay:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(255,107,53,.45); }
    .summary-row { display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid #f5f5f5; font-size:13px; color:#555; }
    .summary-row:last-child { border:none; }
    .summary-total { display:flex; justify-content:space-between; align-items:center; margin-top:14px; padding:14px; background:linear-gradient(135deg,#fff8f4,#fff3ec); border-radius:9px; border:1.5px solid rgba(255,107,53,.2); }
    .summary-total .amount { font-size:24px; font-weight:800; color:#FF6B35; }
    .pay-processing { display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,.6); backdrop-filter:blur(4px); align-items:center; justify-content:center; flex-direction:column; gap:14px; }
    .pay-processing.show { display:flex; }
    .spinner { width:52px; height:52px; border-radius:50%; border:5px solid rgba(255,255,255,.2); border-top-color:#FF6B35; animation:spin .8s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }
    .pay-processing p { color:#fff; font-size:15px; font-weight:600; }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="pay-page">
    <a href="customer/my-bookings.php" class="pay-back"><i class="fas fa-arrow-left"></i> Back to My Bookings</a>

    <div class="pay-grid">
        <!-- Payment Form -->
        <div>
            <div class="pay-card">
                <div class="pay-card-head"><i class="fas fa-lock"></i> Complete Your Payment</div>
                <div class="pay-card-body">
                    <div class="confirmed-badge">
                        <i class="fas fa-check-circle" style="font-size:20px;"></i>
                        Your booking has been confirmed by admin! Please complete payment to finalise.
                    </div>
                    <div class="secure-badge"><i class="fas fa-shield-alt"></i> 256-bit SSL encrypted · JourneyMitra Pay</div>

                    <div class="pay-tabs">
                        <button class="pay-tab active" onclick="switchTab('card',this)"><i class="fas fa-credit-card"></i>Card</button>
                        <button class="pay-tab" onclick="switchTab('upi',this)"><i class="fas fa-mobile-alt"></i>UPI</button>
                        <button class="pay-tab" onclick="switchTab('netbanking',this)"><i class="fas fa-university"></i>Net Banking</button>
                        <button class="pay-tab" onclick="switchTab('wallet',this)"><i class="fas fa-wallet"></i>Wallet</button>
                    </div>

                    <!-- Card -->
                    <div class="pay-panel active" id="panel-card">
                        <div class="card-preview">
                            <span class="card-brand"><i class="fas fa-credit-card"></i></span>
                            <div class="card-chip"></div>
                            <div class="card-num" id="previewNum">•••• •••• •••• ••••</div>
                            <div class="card-meta">
                                <div><div style="font-size:9px;opacity:.5;">CARD HOLDER</div><div id="previewName">YOUR NAME</div></div>
                                <div><div style="font-size:9px;opacity:.5;">EXPIRES</div><div id="previewExp">MM/YY</div></div>
                            </div>
                        </div>
                        <div class="fg"><label>Card Number</label><input type="text" id="cardNum" maxlength="19" placeholder="1234 5678 9012 3456" oninput="formatCard(this)" style="font-family:monospace;letter-spacing:2px;"></div>
                        <div class="fg"><label>Cardholder Name</label><input type="text" id="cardName" placeholder="Name as on card" oninput="document.getElementById('previewName').textContent=this.value.toUpperCase()||'YOUR NAME'"></div>
                        <div class="fg-row">
                            <div class="fg"><label>Expiry Date</label><input type="text" id="cardExp" maxlength="5" placeholder="MM/YY" oninput="formatExpiry(this)"></div>
                            <div class="fg"><label>CVV</label><input type="password" id="cardCvv" maxlength="4" placeholder="•••"></div>
                        </div>
                    </div>

                    <!-- UPI -->
                    <div class="pay-panel" id="panel-upi">
                        <div class="upi-box">
                            <div style="font-size:28px;margin-bottom:8px;">📱</div>
                            <p style="font-weight:700;color:#1a1a2e;margin-bottom:4px;">Pay via UPI</p>
                            <div class="upi-apps">
                                <div class="upi-app" title="Google Pay">💸</div>
                                <div class="upi-app" title="PhonePe">📲</div>
                                <div class="upi-app" title="Paytm">🏦</div>
                                <div class="upi-app" title="BHIM">🇮🇳</div>
                            </div>
                        </div>
                        <div class="fg"><label>UPI ID</label><input type="text" placeholder="yourname@upi" style="text-align:center;font-size:15px;"></div>
                    </div>

                    <!-- Net Banking -->
                    <div class="pay-panel" id="panel-netbanking">
                        <div class="bank-grid">
                            <?php foreach([['fas fa-piggy-bank','SBI'],['fas fa-landmark','HDFC'],['fas fa-building','ICICI'],['fas fa-university','Axis'],['fas fa-coins','PNB'],['fas fa-money-bill','Kotak']] as $b): ?>
                            <div class="bank-card" onclick="selectBank(this)"><i class="<?=$b[0]?>"></i><span><?=$b[1]?></span></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="fg"><label>Or choose bank</label>
                            <select><option>-- Select Bank --</option>
                                <option>State Bank of India</option><option>HDFC Bank</option><option>ICICI Bank</option>
                                <option>Axis Bank</option><option>Punjab National Bank</option><option>Kotak Mahindra Bank</option>
                            </select>
                        </div>
                    </div>

                    <!-- Wallet -->
                    <div class="pay-panel" id="panel-wallet">
                        <div class="bank-grid">
                            <?php foreach([['💰','Paytm'],['📱','PhonePe'],['💳','Amazon Pay'],['🏦','Mobikwik'],['💸','Freecharge'],['🎯','Ola Money']] as $w): ?>
                            <div class="bank-card" onclick="selectBank(this)"><span style="font-size:22px;display:block;margin-bottom:3px;"><?=$w[0]?></span><span><?=$w[1]?></span></div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <form method="POST" action="process-payment-booking.php" id="payForm">
                        <input type="hidden" name="booking_id"     value="<?= $booking_id ?>">
                        <input type="hidden" name="payment_method" id="payMethod" value="card">
                        <button type="button" class="btn-pay" onclick="initiatePayment()">
                            <i class="fas fa-lock"></i> Pay ₹<?= number_format($total_amount) ?> Now
                        </button>
                    </form>
                    <p style="text-align:center;font-size:11px;color:#aaa;margin-top:10px;"><i class="fas fa-shield-alt"></i> Secured & Encrypted</p>
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div>
            <div class="pay-card">
                <div class="pay-card-head"><i class="fas fa-receipt"></i> Booking Summary</div>
                <div class="pay-card-body">
                    <?php if(!empty($booking['image'])): ?>
                    <img src="images/packages/<?= str_replace(' ','%20',$booking['image']) ?>" onerror="this.style.display='none'" style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:14px;">
                    <?php endif; ?>
                    <div style="font-size:15px;font-weight:800;color:#1a1a2e;margin-bottom:4px;"><?= htmlspecialchars($booking['package_name']) ?></div>
                    <div style="font-size:12px;color:#888;margin-bottom:14px;"><i class="fas fa-map-marker-alt" style="color:#FF6B35;"></i> <?= htmlspecialchars($booking['place_name']) ?>, <?= htmlspecialchars($booking['state']) ?></div>
                    <div class="summary-row"><span>Booking #</span><strong>#<?= $booking_id ?></strong></div>
                    <div class="summary-row"><span>Traveller</span><strong><?= htmlspecialchars($booking['name']) ?></strong></div>
                    <div class="summary-row"><span>Travel Date</span><strong><?= date('d M Y', strtotime($booking['travel_date'])) ?></strong></div>
                    <div class="summary-row"><span>Adults</span><strong><?= $booking['num_adults'] ?></strong></div>
                    <div class="summary-total"><span>Total Amount</span><span class="amount">₹<?= number_format($total_amount) ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="pay-processing" id="processingOverlay">
    <div class="spinner"></div>
    <p id="processingText">Processing Payment...</p>
</div>

<script>
function switchTab(t,btn){
    document.querySelectorAll('.pay-tab').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.pay-panel').forEach(p=>p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-'+t).classList.add('active');
    document.getElementById('payMethod').value=t;
}
function selectBank(el){ el.closest('.bank-grid').querySelectorAll('.bank-card').forEach(c=>c.classList.remove('selected')); el.classList.add('selected'); }
function formatCard(el){ let v=el.value.replace(/\D/g,'').substring(0,16); el.value=v.replace(/(.{4})/g,'$1 ').trim(); let d=v.padEnd(16,'•'); document.getElementById('previewNum').textContent=d.substring(0,4)+' '+d.substring(4,8)+' '+d.substring(8,12)+' '+d.substring(12,16); let b=document.querySelector('.card-brand i'); if(/^4/.test(v))b.className='fab fa-cc-visa'; else if(/^5[1-5]/.test(v))b.className='fab fa-cc-mastercard'; else b.className='fas fa-credit-card'; }
function formatExpiry(el){ let v=el.value.replace(/\D/g,''); if(v.length>=2)v=v.substring(0,2)+'/'+v.substring(2,4); el.value=v; document.getElementById('previewExp').textContent=v||'MM/YY'; }
function initiatePayment(){
    var msgs={card:'Processing card...',upi:'Connecting UPI...',netbanking:'Redirecting to bank...',wallet:'Processing wallet...'};
    var m=document.getElementById('payMethod').value;
    document.getElementById('processingText').textContent=msgs[m]||'Processing...';
    document.getElementById('processingOverlay').classList.add('show');
    setTimeout(function(){ document.getElementById('processingText').textContent='Verifying...'; setTimeout(function(){ document.getElementById('payForm').submit(); },1200); },1500);
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
