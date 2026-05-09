<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
            <a href="mailto:<?= COMPANY_EMAIL ?>"><i class="fas fa-envelope"></i> <?= COMPANY_EMAIL ?></a>
            <a href="tel:<?= COMPANY_PHONE ?>"><i class="fas fa-phone"></i> <?= COMPANY_PHONE ?></a>
        </div>
        <div class="top-bar-right">
            <button class="btn-enquiry" onclick="openEnquiryModal()">
                <i class="fas fa-question-circle"></i> Quick Enquiry
            </button>
            <?php
// Auto base path fix for customer/admin pages
$basePath = (strpos($_SERVER['PHP_SELF'], '/customer/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
 if(is_logged_in()): ?>
                <a href="<?= $basePath ?>customer/dashboard.php" class="user-link">
                    <i class="fas fa-user"></i> My Account
                </a>
                <!-- <a href="<?= $basePath ?>logout.php" class="user-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a> -->
            <?php
// Auto base path fix for customer/admin pages
$basePath = (strpos($_SERVER['PHP_SELF'], '/customer/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
 else: ?>
                <a href="<?= $basePath ?>customer-login.php" class="user-link">
                    <i class="fas fa-user"></i> Customer Login
                </a>
            <?php
// Auto base path fix for customer/admin pages
$basePath = (strpos($_SERVER['PHP_SELF'], '/customer/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
 endif; ?>
            <a href="<?= $basePath ?>admin/login.php" class="admin-link">
                <i class="fas fa-user-shield"></i> Admin Login
            </a>
        </div>
    </div>
</div>

<!-- Navigation -->
<?php
// Loader only shown on main public pages
$loader_pages = ['index.php', 'packages.php', 'about.php', 'contact.php'];
$current_page = basename($_SERVER['PHP_SELF']);
$show_loader  = in_array($current_page, $loader_pages);
?>
<?php if($show_loader): ?>
<!-- ═══════════════ JOURNEY MITRA LOADER ═══════════════ -->
<div id="jmLoader">
    <div id="jmLoaderInner">
        <div class="jm-loader-brand">
            <span class="jm-brand-icon"><i class="fas fa-globe-asia"></i></span>
            <span class="jm-brand-name">JourneyMitra</span>
        </div>
        <div class="jm-road">
            <div class="jm-road-line"></div>
            <div class="jm-vehicles" id="jmVehicles">
                <!-- Car -->
                <svg class="jm-vehicle" viewBox="0 0 64 28" xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="12" width="56" height="14" rx="4" fill="#FF6B35"/>
                    <path d="M12 12 L18 4 L46 4 L52 12Z" fill="#FF8C5A"/>
                    <circle cx="16" cy="26" r="4" fill="#222"/><circle cx="16" cy="26" r="2" fill="#777"/>
                    <circle cx="48" cy="26" r="4" fill="#222"/><circle cx="48" cy="26" r="2" fill="#777"/>
                    <rect x="20" y="5" width="9" height="6" rx="1" fill="#B3E5FC" opacity=".85"/>
                    <rect x="34" y="5" width="9" height="6" rx="1" fill="#B3E5FC" opacity=".85"/>
                    <circle cx="56" cy="16" r="2.5" fill="#FFD700"/>
                </svg>
                <!-- Bike -->
                <svg class="jm-vehicle" viewBox="0 0 56 30" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="24" r="6" fill="#333" stroke="#888" stroke-width="2"/>
                    <circle cx="44" cy="24" r="6" fill="#333" stroke="#888" stroke-width="2"/>
                    <circle cx="12" cy="24" r="2.5" fill="#888"/><circle cx="44" cy="24" r="2.5" fill="#888"/>
                    <path d="M12 24 L20 14 L36 14 L44 24" stroke="#FF6B35" stroke-width="3" fill="none" stroke-linecap="round"/>
                    <rect x="22" y="8" width="12" height="7" rx="2" fill="#FF6B35"/>
                    <rect x="26" y="5" width="4" height="4" rx="1" fill="#555"/>
                    <circle cx="48" cy="20" r="2" fill="#FFD700"/>
                </svg>
                <!-- Bus -->
                <svg class="jm-vehicle" viewBox="0 0 80 32" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="3" width="76" height="21" rx="3" fill="#1a1a2e"/>
                    <rect x="4" y="1" width="72" height="20" rx="2" fill="#2d3561"/>
                    <rect x="6" y="5" width="10" height="8" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="20" y="5" width="10" height="8" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="34" y="5" width="10" height="8" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="48" y="5" width="10" height="8" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="62" y="5" width="10" height="8" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <circle cx="18" cy="28" r="4" fill="#222"/><circle cx="18" cy="28" r="2" fill="#666"/>
                    <circle cx="62" cy="28" r="4" fill="#222"/><circle cx="62" cy="28" r="2" fill="#666"/>
                    <rect x="2" y="15" width="5" height="4" rx="1" fill="#FFD700" opacity=".9"/>
                    <rect x="73" y="15" width="5" height="4" rx="1" fill="#FF4444" opacity=".9"/>
                    <path d="M2 3 Q2 0 5 0 L75 0 Q78 0 78 3" fill="#cc3300"/>
                </svg>
                <!-- Airplane -->
                <svg class="jm-vehicle jm-plane" viewBox="0 0 80 36" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 18 L52 18 Q66 18 70 14 Q74 10 70 6 Q66 2 58 5 L8 18Z" fill="#FF6B35"/>
                    <path d="M8 18 L52 18 Q66 18 70 22 Q74 26 70 30 Q66 34 58 31 L8 18Z" fill="#FF8C5A"/>
                    <path d="M22 18 L36 8 L40 8 L30 18 L40 28 L36 28Z" fill="#1a1a2e"/>
                    <path d="M42 18 L52 12 L55 12 L50 18 L55 24 L52 24Z" fill="#1a1a2e"/>
                    <circle cx="64" cy="18" r="3" fill="#B3E5FC"/>
                    <circle cx="10" cy="18" r="2" fill="#FFD700"/>
                </svg>
                <!-- Train -->
                <svg class="jm-vehicle" viewBox="0 0 90 32" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="3" width="86" height="20" rx="3" fill="#FF6B35"/>
                    <rect x="4" y="5" width="12" height="9" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="20" y="5" width="12" height="9" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="36" y="5" width="12" height="9" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="52" y="5" width="12" height="9" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <rect x="68" y="5" width="14" height="9" rx="1" fill="#B3E5FC" opacity=".9"/>
                    <circle cx="14" cy="28" r="3" fill="#222"/><circle cx="14" cy="28" r="1.5" fill="#888"/>
                    <circle cx="30" cy="28" r="3" fill="#222"/><circle cx="30" cy="28" r="1.5" fill="#888"/>
                    <circle cx="60" cy="28" r="3" fill="#222"/><circle cx="60" cy="28" r="1.5" fill="#888"/>
                    <circle cx="76" cy="28" r="3" fill="#222"/><circle cx="76" cy="28" r="1.5" fill="#888"/>
                    <path d="M2 3 Q2 0 5 0 L85 0 Q88 0 88 3" fill="#cc4400"/>
                    <rect x="86" y="9" width="4" height="6" rx="1" fill="#FFD700"/>
                </svg>
            </div>
            <div class="jm-dust" id="jmDust"></div>
        </div>
        <div class="jm-progress-wrap"><div class="jm-progress-bar" id="jmProgressBar"></div></div>
        <p class="jm-tagline" id="jmTagline">Planning your perfect journey...</p>
    </div>
</div>

<style>
#jmLoader {
    position: fixed; inset: 0; z-index: 999999;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.78);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    transition: opacity .45s ease, visibility .45s;
}
#jmLoader.jm-hide { opacity: 0; visibility: hidden; pointer-events: none; }
#jmLoaderInner { text-align: center; width: 100%; max-width: 580px; padding: 24px 20px; }
.jm-loader-brand { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 28px; }
.jm-brand-icon { font-size: 38px; color: #FF6B35; }
.jm-brand-name { font-size: 30px; font-weight: 800; background: linear-gradient(135deg,#FF6B35,#f7a240); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
.jm-road { position: relative; width: 100%; height: 54px; background: #efefef; border-radius: 10px; overflow: hidden; margin-bottom: 22px; }
.jm-road-line { position: absolute; top: 50%; left: 0; width: 200%; height: 3px; background: repeating-linear-gradient(90deg,#ccc 0,#ccc 28px,transparent 28px,transparent 56px); animation: jmRoad .5s linear infinite; }
@keyframes jmRoad { to { transform: translateX(-56px); } }
.jm-vehicles { position: absolute; top: 50%; transform: translateY(-50%); display: flex; align-items: center; gap: 26px; animation: jmRide 3s linear forwards; }
@keyframes jmRide { 0%{left:-380px} 88%{left:calc(100% + 30px)} 100%{left:calc(100% + 30px)} }
.jm-vehicle { height: 30px; flex-shrink: 0; }
.jm-plane { height: 26px; transform: translateY(-5px); }
.jm-dust { position: absolute; bottom: 4px; left: 0; width: 100%; height: 20px; pointer-events: none; }
.jm-dp { position: absolute; bottom: 0; width: 4px; height: 4px; border-radius: 50%; background: #bbb; animation: jmDust .55s ease-out forwards; }
@keyframes jmDust { to { opacity: 0; transform: translate(var(--dx),- 14px) scale(.3); } }
.jm-progress-wrap { width: 100%; height: 5px; background: #e0e0e0; border-radius: 10px; overflow: hidden; margin-bottom: 12px; }
.jm-progress-bar { height: 100%; width: 0%; background: linear-gradient(90deg,#FF6B35,#f7a240); border-radius: 10px; }
.jm-tagline { font-size: 13px; color: #999; font-style: italic; transition: opacity .25s; }
</style>

<script>
(function(){
    var L  = document.getElementById('jmLoader');
    var PB = document.getElementById('jmProgressBar');
    var TL = document.getElementById('jmTagline');
    var DD = document.getElementById('jmDust');
    var TOTAL = 3000;
    var t0 = Date.now();
    var phrases = ['Planning your perfect journey...','Discovering hidden gems...','Mapping your route...','Packing your bags...'];
    var pi = 0;

    // Progress
    function rafProg(){
        var p = Math.min(100, (Date.now()-t0)/TOTAL*100);
        PB.style.width = p + '%';
        if(p<100) requestAnimationFrame(rafProg);
    }
    requestAnimationFrame(rafProg);

    // Taglines
    var tInt = setInterval(function(){
        TL.style.opacity=0;
        setTimeout(function(){ TL.textContent=phrases[++pi%phrases.length]; TL.style.opacity=1; },250);
    },900);

    // Dust
    var dInt = setInterval(function(){
        if(!DD) return;
        var d=document.createElement('div'); d.className='jm-dp';
        d.style.left=(20+Math.random()*40)+'%';
        d.style.setProperty('--dx',(Math.random()-0.6)*18+'px');
        DD.appendChild(d);
        setTimeout(function(){d.remove();},600);
    },110);

    function hide(){
        clearInterval(tInt); clearInterval(dInt);
        PB.style.transition='width .15s'; PB.style.width='100%';
        setTimeout(function(){ L.classList.add('jm-hide'); setTimeout(function(){L.remove();},460); },120);
    }

    var loaded=false, timed=false;
    setTimeout(function(){ timed=true; if(loaded) hide(); }, TOTAL);
    window.addEventListener('load', function(){ loaded=true; if(timed) hide(); });
})();
</script>
<?php endif; ?>

<nav class="navbar">
    <div class="container">
        <div class="logo">
            <a href="<?= $basePath ?>index.php" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                <img src="<?= $basePath ?>images/logo.jpg" alt="JourneyMitra" style="height:40px;width:40px;object-fit:contain;border-radius:6px;">
                <span class="logo-brand"><span class="logo-journey">Journey</span><span class="logo-mitra">Mitra</span></span>
            </a>
        </div>
        <ul class="nav-menu" id="navMenu">
            <li><a href="<?= $basePath ?>index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="<?= $basePath ?>packages.php" class="<?= basename($_SERVER['PHP_SELF']) == 'packages.php' ? 'active' : '' ?>">Packages</a></li>
            <li><a href="<?= $basePath ?>about.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">About Us</a></li>
            <li><a href="<?= $basePath ?>contact.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
        </ul>
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<!-- Enquiry Modal -->
<div id="enquiryModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeEnquiryModal()">&times;</span>

        <!-- Tab buttons -->
        <div class="enq-tabs">
            <button class="enq-tab active" id="tabSend" onclick="switchEnqTab('send')">
                <i class="fas fa-paper-plane"></i> Send Enquiry
            </button>
            <button class="enq-tab" id="tabCheck" onclick="switchEnqTab('check')">
                <i class="fas fa-search"></i> Check Response
            </button>
        </div>

        <!-- TAB 1: Send Enquiry -->
        <div id="panelSend">
            <form id="enquiryForm" method="POST" action="<?= $basePath ?>process-enquiry.php" novalidate>
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" id="enq_name" placeholder="Enter your name">
                    <div class="field-error" id="enq_name_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                </div>
                <div class="form-group">
                    <label>Contact Type *</label>
                    <select name="contact_type" id="contactType" onchange="toggleContact()">
                        <option value="">Select Type</option>
                        <option value="phone">Phone</option>
                        <option value="email">Email</option>
                    </select>
                    <div class="field-error" id="enq_type_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                </div>
                <div class="form-group" id="phoneGroup" style="display:none;">
                    <label>Phone Number *</label>
                    <div class="phone-wrap" id="enq_phone_wrap">
                        <span class="phone-prefix">🇮🇳 +91</span>
                        <input type="tel" name="phone" id="phoneInput" maxlength="10" placeholder="10-digit number">
                    </div>
                    <div class="field-error" id="enq_phone_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                </div>
                <div class="form-group" id="emailGroup" style="display:none;">
                    <label>Email Address *</label>
                    <input type="email" name="email" id="emailInput" placeholder="you@example.com">
                    <div class="field-error" id="enq_email_err"><i class="fas fa-exclamation-circle"></i> <span></span></div>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" id="enq_msg" rows="4" placeholder="Write your message..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-paper-plane"></i> Send Enquiry</button>
            </form>
        </div>

        <!-- TAB 2: Check Response -->
        <div id="panelCheck" style="display:none;">
            <?php if(is_logged_in()): ?>
            <!-- Logged-in: auto-load by customer_id -->
            <div id="enqCheckList" style="margin-top:4px;"></div>
            <div style="text-align:center;margin-top:12px;padding-top:12px;border-top:1px solid #eee;">
                <a href="<?= $basePath ?>customer/my-enquiries.php" style="color:var(--primary-color);font-weight:600;font-size:14px;">
                    <i class="fas fa-external-link-alt"></i> View All My Enquiries
                </a>
            </div>
            <?php else: ?>
            <!-- Guest: search by email or phone -->
            <div class="form-group">
                <label style="font-size:13px;font-weight:600;color:#444;margin-bottom:7px;display:block;">
                    <i class="fas fa-search" style="color:var(--primary-color);"></i>
                    Search by Email or Phone Number
                </label>
                <input type="text" id="checkSearch"
                    placeholder="your@email.com  or  10-digit phone"
                    style="width:100%;padding:11px 14px;border:2px solid #e8e8e8;border-radius:8px;font-size:14px;outline:none;transition:border-color .2s;"
                    onfocus="this.style.borderColor='var(--primary-color)'"
                    onblur="this.style.borderColor='#e8e8e8'"
                    onkeydown="if(event.key==='Enter')checkEnquiries()">
                <p style="font-size:11px;color:#aaa;margin-top:5px;"><i class="fas fa-info-circle"></i> Use the same email/phone you provided when sending the enquiry</p>
            </div>
            <button onclick="checkEnquiries()" class="btn btn-primary" style="width:100%;margin-bottom:14px;">
                <i class="fas fa-search"></i> Find My Enquiries
            </button>
            <div id="enqCheckList"></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function openEnquiryModal() {
    document.getElementById('enquiryModal').style.display = 'block';
}
// Set basePath for AJAX calls
window._basePath = '<?= $basePath ?>';

function closeEnquiryModal() {
    document.getElementById('enquiryModal').style.display = 'none';
}

function toggleContact() {
    const type = document.getElementById('contactType').value;
    const phoneGroup = document.getElementById('phoneGroup');
    const emailGroup = document.getElementById('emailGroup');
    const phoneInput = document.getElementById('phoneInput');
    const emailInput = document.getElementById('emailInput');
    
    if(type === 'phone') {
        phoneGroup.style.display = 'block';
        emailGroup.style.display = 'none';
        phoneInput.required = true;
        emailInput.required = false;
    } else if(type === 'email') {
        emailGroup.style.display = 'block';
        phoneGroup.style.display = 'none';
        emailInput.required = true;
        phoneInput.required = false;
    } else {
        phoneGroup.style.display = 'none';
        emailGroup.style.display = 'none';
        phoneInput.required = false;
        emailInput.required = false;
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('enquiryModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

function switchEnqTab(tab) {
    document.getElementById('panelSend').style.display  = tab === 'send'  ? 'block' : 'none';
    document.getElementById('panelCheck').style.display = tab === 'check' ? 'block' : 'none';
    document.getElementById('tabSend').classList.toggle('active',  tab === 'send');
    document.getElementById('tabCheck').classList.toggle('active', tab === 'check');
    if (tab === 'check') {
        // Auto-load for logged-in users (no search input in DOM)
        const searchEl = document.getElementById('checkSearch');
        if (!searchEl) { checkEnquiries(); return; }
        searchEl.focus();
    }
}

function checkEnquiries() {
    const list = document.getElementById('enqCheckList');
    // Logged-in users: no search input, use customer_id via session
    const searchEl = document.getElementById('checkSearch');
    const search = searchEl ? searchEl.value.trim() : '';

    if (searchEl && !search) {
        list.innerHTML = '<p style="color:#e74c3c;font-size:13px;padding:8px 0;"><i class="fas fa-exclamation-circle"></i> Please enter your email or phone number.</p>';
        return;
    }

    list.innerHTML = '<p style="color:#888;font-size:13px;padding:12px 0;"><i class="fas fa-spinner fa-spin"></i> Searching...</p>';

    const param = search ? encodeURIComponent(search) : '';
    fetch((window._basePath||'') + 'check-enquiry.php?search=' + param)
        .then(r => r.json())
        .then(data => {
            if (!data.length) {
                list.innerHTML = '<div style="text-align:center;padding:20px;color:#888;font-size:14px;"><i class="fas fa-inbox" style="font-size:36px;display:block;margin-bottom:10px;color:#ddd;"></i>No enquiries found for this email.</div>';
                return;
            }
            let html = `<div style="font-size:12px;color:#888;margin-bottom:10px;">${data.length} enquiry(s) found:</div>`;
            data.forEach(e => {
                const statusColors = {new:'#856404',responded:'#155724',closed:'#721c24'};
                const statusBg    = {new:'#fff3cd',responded:'#d4edda',closed:'#f8d7da'};
                const sc = statusColors[e.status] || '#666';
                const sb = statusBg[e.status] || '#eee';
                html += `<div style="background:#fff;border:1px solid #e8e8e8;border-radius:10px;padding:14px;margin-bottom:10px;border-left:3px solid var(--primary-color);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <span style="font-weight:600;font-size:13px;color:#1a1a2e;">Enquiry #${e.id}</span>
                        <span style="background:${sb};color:${sc};font-size:11px;padding:3px 10px;border-radius:12px;font-weight:700;">${e.status.charAt(0).toUpperCase()+e.status.slice(1)}</span>
                    </div>
                    <p style="font-size:13px;color:#666;margin-bottom:8px;">${e.message || 'No message'}</p>
                    ${e.admin_response
                        ? `<div style="background:#eaf4ff;border-left:3px solid #3498db;padding:10px 12px;border-radius:6px;font-size:13px;color:#1a1a2e;margin-top:6px;">
                               <div style="font-size:10px;font-weight:700;color:#3498db;text-transform:uppercase;margin-bottom:4px;"><i class="fas fa-reply"></i> Admin Response</div>
                               ${e.admin_response}
                           </div>`
                        : `<div style="background:#fff8e1;border-left:3px solid #ffc107;padding:8px 12px;border-radius:6px;font-size:12px;color:#856404;margin-top:6px;"><i class="fas fa-hourglass-half"></i> Awaiting admin response</div>`
                    }
                    <div style="font-size:11px;color:#aaa;margin-top:8px;"><i class="fas fa-clock"></i> ${e.created_at}</div>
                </div>`;
            });
            list.innerHTML = html;
        })
        .catch(() => {
            list.innerHTML = '<p style="color:#e74c3c;font-size:13px;padding:8px 0;"><i class="fas fa-exclamation-triangle"></i> Error loading enquiries. Please try again.</p>';
        });
}

// Show enquiry toast if session flash exists
<?php if (!empty($_SESSION['enq_success'])): ?>
showToast('<?= addslashes($_SESSION['enq_success']) ?>', 'success');
<?php unset($_SESSION['enq_success']); endif; ?>
<?php if (!empty($_SESSION['enq_error'])): ?>
showToast('<?= addslashes($_SESSION['enq_error']) ?>', 'error');
<?php unset($_SESSION['enq_error']); endif; ?>

function showToast(msg, type) {
    const t = document.createElement('div');
    t.className = 'enq-toast enq-toast-' + type;
    t.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' + msg;
    document.body.appendChild(t);
    setTimeout(() => t.classList.add('enq-toast-show'), 50);
    setTimeout(() => { t.classList.remove('enq-toast-show'); setTimeout(() => t.remove(), 400); }, 4500);
}
</script>

<!-- Scroll to Top Button -->
<button id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<style>
/* ── Enquiry toast notification ── */
.enq-toast {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%) translateY(30px);
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(10px);
    border-radius: 50px;
    padding: 14px 28px;
    font-size: 15px;
    font-weight: 600;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    z-index: 99999;
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
    display: flex;
    align-items: center;
    gap: 10px;
    white-space: nowrap;
}
.enq-toast-show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}
.enq-toast-success { color: #155724; border-left: 4px solid #28a745; }
.enq-toast-success i { color: #28a745; }
.enq-toast-error   { color: #721c24; border-left: 4px solid #dc3545; }
.enq-toast-error i { color: #dc3545; }

/* ── Scroll to top button ── */
#scrollTopBtn {
    position: fixed;
    bottom: 32px;
    right: 32px;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 1.5px solid rgba(180,180,180,0.5);
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: #888;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transform: translateY(12px);
    transition: opacity 0.3s, transform 0.3s, background 0.2s, color 0.2s;
    z-index: 9998;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}
#scrollTopBtn.visible {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}
#scrollTopBtn:hover {
    background: rgba(255,255,255,0.6);
    color: #555;
    border-color: rgba(150,150,150,0.6);
}
</style>

<script>
// Show/hide scroll-to-top button
const scrollBtn = document.getElementById('scrollTopBtn');
window.addEventListener('scroll', () => {
    scrollBtn.classList.toggle('visible', window.scrollY > 300);
}, { passive: true });
</script>