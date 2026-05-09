/* ============================================================
   JourneyMitra — Central Form Validation
   Covers: login, register, booking, enquiry, contact, profile
   ============================================================ */

/* ── Shared CSS injected once ── */
(function injectCSS() {
  if (document.getElementById('jm-val-css')) return;
  const s = document.createElement('style');
  s.id = 'jm-val-css';
  s.textContent = `
    /* Phone wrapper with +91 prefix */
    .phone-wrapper {
      display: flex;
      align-items: stretch;
      border: 2px solid #ddd;
      border-radius: 8px;
      overflow: hidden;
      transition: border-color .25s;
      background: #fff;
    }
    .phone-wrapper:focus-within { border-color: var(--primary-color,#ff6b35); box-shadow: 0 0 0 3px rgba(255,107,53,.12); }
    .phone-wrapper.is-error  { border-color: #dc3545 !important; }
    .phone-wrapper.is-ok     { border-color: #28a745 !important; }
    .phone-prefix {
      background: #f0f0f0;
      color: #333;
      font-weight: 700;
      font-size: 14px;
      padding: 0 12px;
      display: flex;
      align-items: center;
      gap: 5px;
      white-space: nowrap;
      border-right: 1px solid #ddd;
      user-select: none;
      flex-shrink: 0;
    }
    .phone-prefix .fi { font-size: 18px; }
    .phone-wrapper input[type=tel] {
      border: none !important;
      outline: none !important;
      box-shadow: none !important;
      flex: 1;
      min-width: 0;
      padding: 11px 12px;
      font-size: 15px;
      background: transparent;
    }

    /* Field feedback states */
    .jm-field-wrap { position: relative; }
    input.is-error, textarea.is-error, select.is-error {
      border-color: #dc3545 !important;
      box-shadow: 0 0 0 3px rgba(220,53,69,.1) !important;
    }
    input.is-ok, textarea.is-ok, select.is-ok {
      border-color: #28a745 !important;
      box-shadow: 0 0 0 3px rgba(40,167,69,.08) !important;
    }
    .field-msg {
      font-size: 12px;
      margin-top: 4px;
      display: block;
      min-height: 16px;
      transition: color .2s;
    }
    .field-msg.err { color: #dc3545; }
    .field-msg.ok  { color: #28a745; }

    /* Password strength bar */
    .pwd-strength-bar {
      height: 4px;
      border-radius: 2px;
      margin-top: 6px;
      background: #eee;
      overflow: hidden;
    }
    .pwd-strength-bar span {
      display: block;
      height: 100%;
      border-radius: 2px;
      width: 0;
      transition: width .35s, background .35s;
    }
    .pwd-strength-label { font-size: 11px; color: #888; margin-top: 3px; }

    /* Eye toggle */
    .pwd-wrap { position: relative; }
    .pwd-wrap input { padding-right: 42px !important; }
    .pwd-eye {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #aaa;
      font-size: 15px;
      background: none;
      border: none;
      padding: 0;
    }
    .pwd-eye:hover { color: #555; }
  `;
  document.head.appendChild(s);
})();

/* ── Helpers ── */
const INDIAN_PHONE = /^[6-9]\d{9}$/;
const EMAIL_RE     = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

function fieldMsg(el) {
  let m = el.parentElement.querySelector('.field-msg');
  if (!m) { m = document.createElement('span'); m.className = 'field-msg'; el.parentElement.appendChild(m); }
  return m;
}
function setOk(el, msg = '') {
  el.classList.remove('is-error'); el.classList.add('is-ok');
  const w = el.closest('.phone-wrapper');
  if (w) { w.classList.remove('is-error'); w.classList.add('is-ok'); }
  const m = fieldMsg(el.closest('.phone-wrapper') || el);
  m.textContent = msg; m.className = 'field-msg ok';
}
function setErr(el, msg) {
  el.classList.remove('is-ok'); el.classList.add('is-error');
  const w = el.closest('.phone-wrapper');
  if (w) { w.classList.remove('is-ok'); w.classList.add('is-error'); }
  const m = fieldMsg(el.closest('.phone-wrapper') || el);
  m.textContent = msg; m.className = 'field-msg err';
}
function clearState(el) {
  el.classList.remove('is-ok','is-error');
  const w = el.closest('.phone-wrapper');
  if (w) w.classList.remove('is-ok','is-error');
  const m = fieldMsg(el.closest('.phone-wrapper') || el);
  m.textContent = ''; m.className = 'field-msg';
}

/* ── Phone field builder ── */
function buildPhoneField(input) {
  if (input.dataset.phoneBuilt) return;
  input.dataset.phoneBuilt = '1';

  // Remove native pattern/placeholder
  input.removeAttribute('pattern');
  input.placeholder = 'Enter 10-digit mobile number';
  input.maxLength   = 10;
  input.inputMode   = 'numeric';

  // Wrap
  const wrap = document.createElement('div');
  wrap.className = 'phone-wrapper';
  input.parentNode.insertBefore(wrap, input);
  const prefix = document.createElement('span');
  prefix.className = 'phone-prefix';
  prefix.innerHTML = '🇮🇳 +91';
  wrap.appendChild(prefix);
  wrap.appendChild(input);

  // Allow only digits
  input.addEventListener('keypress', e => {
    if (!/[0-9]/.test(e.key)) e.preventDefault();
  });
  input.addEventListener('input', () => {
    input.value = input.value.replace(/\D/g,'').slice(0,10);
    validatePhone(input);
  });
  input.addEventListener('blur', () => validatePhone(input));
}

function validatePhone(input) {
  const v = input.value.trim();
  if (!v) { if (input.required) setErr(input,'Phone number is required'); else clearState(input); return false; }
  if (!/^[6-9]/.test(v)) { setErr(input,'Must start with 6, 7, 8 or 9'); return false; }
  if (v.length !== 10) { setErr(input,'Must be exactly 10 digits'); return false; }
  setOk(input,'✓ Valid Indian mobile number');
  return true;
}

/* ── Email validator ── */
function validateEmail(input) {
  const v = input.value.trim();
  if (!v) { setErr(input,'Email is required'); return false; }
  if (!EMAIL_RE.test(v)) { setErr(input,'Enter a valid email address'); return false; }
  setOk(input,'✓ Valid email');
  return true;
}

/* ── Password helpers ── */
function strengthScore(pwd) {
  let s = 0;
  if (pwd.length >= 6) s++;
  if (pwd.length >= 8) s++;
  if (/[A-Z]/.test(pwd)) s++;
  if (/[0-9]/.test(pwd)) s++;
  if (/[^A-Za-z0-9]/.test(pwd)) s++;
  return s;
}
const strengthLabels = ['','Weak','Fair','Good','Strong','Very Strong'];
const strengthColors = ['','#dc3545','#fd7e14','#ffc107','#28a745','#20c997'];

function attachPasswordStrength(input) {
  if (input.dataset.strengthBuilt) return;
  input.dataset.strengthBuilt = '1';

  // Eye toggle
  const wrap = document.createElement('div');
  wrap.className = 'pwd-wrap';
  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);
  const eye = document.createElement('button');
  eye.type = 'button'; eye.className = 'pwd-eye';
  eye.innerHTML = '<i class="fas fa-eye"></i>';
  eye.title = 'Show/hide password';
  wrap.appendChild(eye);
  eye.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    eye.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
  });

  // Strength bar
  const bar = document.createElement('div'); bar.className = 'pwd-strength-bar';
  const fill = document.createElement('span'); bar.appendChild(fill);
  const label = document.createElement('div'); label.className = 'pwd-strength-label';
  wrap.after(bar); bar.after(label);

  input.addEventListener('input', () => {
    const v = input.value;
    if (!v) { fill.style.width='0'; label.textContent=''; clearState(input); return; }
    const sc = strengthScore(v);
    fill.style.width = (sc*20)+'%';
    fill.style.background = strengthColors[sc];
    label.textContent = 'Strength: ' + (strengthLabels[sc]||'');
    label.style.color = strengthColors[sc];
    if (v.length < 6) setErr(input,'Minimum 6 characters required');
    else setOk(input);
  });
  input.addEventListener('blur', () => {
    if (input.value.length < 6) setErr(input,'Minimum 6 characters required');
  });
}

function attachConfirmPassword(pwdInput, confirmInput) {
  if (confirmInput.dataset.confirmBuilt) return;
  confirmInput.dataset.confirmBuilt = '1';
  // Eye toggle for confirm
  const wrap = document.createElement('div'); wrap.className = 'pwd-wrap';
  confirmInput.parentNode.insertBefore(wrap, confirmInput); wrap.appendChild(confirmInput);
  const eye = document.createElement('button'); eye.type='button'; eye.className='pwd-eye';
  eye.innerHTML='<i class="fas fa-eye"></i>';
  wrap.appendChild(eye);
  eye.addEventListener('click', () => {
    const show = confirmInput.type === 'password';
    confirmInput.type = show ? 'text' : 'password';
    eye.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
  });

  const check = () => {
    if (!confirmInput.value) { clearState(confirmInput); return; }
    if (confirmInput.value === pwdInput.value) setOk(confirmInput,'✓ Passwords match');
    else setErr(confirmInput,'Passwords do not match');
  };
  confirmInput.addEventListener('input', check);
  pwdInput.addEventListener('input', () => { if (confirmInput.value) check(); });
}

/* ── Auto-initialise all forms on DOM ready ── */
document.addEventListener('DOMContentLoaded', () => {

  /* Phone fields */
  document.querySelectorAll('input[type=tel]').forEach(buildPhoneField);

  /* Email fields — live validation */
  document.querySelectorAll('input[type=email]').forEach(el => {
    el.addEventListener('blur',  () => validateEmail(el));
    el.addEventListener('input', () => { if (el.classList.contains('is-error')) validateEmail(el); });
  });

  /* Password fields — skip confirm & admin fields */
  document.querySelectorAll('input[type=password][name=password]').forEach(attachPasswordStrength);

  /* Confirm password */
  const pwd = document.querySelector('input[name=password]');
  const cpwd = document.querySelector('input[name=confirm_password]');
  if (pwd && cpwd) attachConfirmPassword(pwd, cpwd);

  /* ── Per-form submit validation ── */

  /* Customer Login */
  const loginForm = document.getElementById('customerLoginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', e => {
      const email = loginForm.querySelector('[name=email]');
      const pass  = loginForm.querySelector('[name=password]');
      let ok = true;
      if (!validateEmail(email)) ok = false;
      if (!pass.value.trim()) { setErr(pass,'Password is required'); ok = false; }
      if (!ok) e.preventDefault();
    });
  }

  /* Register */
  const regForm = document.getElementById('registerForm');
  if (regForm) {
    regForm.addEventListener('submit', e => {
      let ok = true;
      const name = regForm.querySelector('[name=name]');
      const email = regForm.querySelector('[name=email]');
      const phone = regForm.querySelector('[name=phone]');
      const pass  = regForm.querySelector('[name=password]');
      const cpass = regForm.querySelector('[name=confirm_password]');
      const addr  = regForm.querySelector('[name=address]');
      if (!name.value.trim()) { setErr(name,'Full name is required'); ok=false; }
      else setOk(name);
      if (!validateEmail(email)) ok=false;
      if (!validatePhone(phone)) ok=false;
      if (!pass.value || pass.value.length<6) { setErr(pass,'Min 6 characters'); ok=false; }
      if (cpass.value !== pass.value) { setErr(cpass,'Passwords do not match'); ok=false; }
      if (!addr.value.trim()) { setErr(addr,'Address is required'); ok=false; }
      else setOk(addr);
      if (!ok) e.preventDefault();
    });
  }

  /* Booking form */
  const bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    bookingForm.addEventListener('submit', e => {
      let ok = true;
      const name  = bookingForm.querySelector('[name=name]');
      const email = bookingForm.querySelector('[name=email]');
      const phone = bookingForm.querySelector('[name=phone]');
      const date  = bookingForm.querySelector('[name=travel_date]');
      const adults= bookingForm.querySelector('[name=num_adults]');
      if (!name.value.trim()) { setErr(name,'Full name is required'); ok=false; }
      else setOk(name);
      if (!validateEmail(email)) ok=false;
      if (!validatePhone(phone)) ok=false;
      if (!date.value) { setErr(date,'Please select a travel date'); ok=false; }
      else setOk(date);
      if (!adults.value || parseInt(adults.value)<1) { setErr(adults,'At least 1 adult required'); ok=false; }
      else setOk(adults);
      if (!ok) e.preventDefault();
    });
  }

  /* Contact form */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', e => {
      let ok = true;
      const name    = contactForm.querySelector('[name=name]');
      const email   = contactForm.querySelector('[name=email]');
      const phone   = contactForm.querySelector('[name=phone]');
      const message = contactForm.querySelector('[name=message]');
      if (!name.value.trim()) { setErr(name,'Name is required'); ok=false; }
      else setOk(name);
      if (!validateEmail(email)) ok=false;
      if (phone && phone.value.trim() && !validatePhone(phone)) ok=false;
      if (!message.value.trim()) { setErr(message,'Message is required'); ok=false; }
      else setOk(message);
      if (!ok) e.preventDefault();
    });
  }

  /* Enquiry modal form */
  const enquiryForm = document.getElementById('enquiryForm');
  if (enquiryForm) {
    enquiryForm.addEventListener('submit', e => {
      let ok = true;
      const name  = enquiryForm.querySelector('[name=name]');
      const ctype = enquiryForm.querySelector('[name=contact_type]');
      const phone = enquiryForm.querySelector('[name=phone]');
      const email = enquiryForm.querySelector('[name=email]');
      if (!name.value.trim()) { setErr(name,'Name is required'); ok=false; }
      else setOk(name);
      if (!ctype.value) { setErr(ctype,'Please select a contact type'); ok=false; }
      else setOk(ctype);
      if (ctype.value === 'phone' && phone) { if (!validatePhone(phone)) ok=false; }
      if (ctype.value === 'email' && email) { if (!validateEmail(email)) ok=false; }
      if (!ok) e.preventDefault();
    });
  }

  /* Profile form */
  const profileForm = document.getElementById('profileForm');
  if (profileForm) {
    profileForm.addEventListener('submit', e => {
      let ok = true;
      const name  = profileForm.querySelector('[name=name]');
      const email = profileForm.querySelector('[name=email]');
      const phone = profileForm.querySelector('[name=phone]');
      if (!name.value.trim()) { setErr(name,'Name is required'); ok=false; }
      else setOk(name);
      if (!validateEmail(email)) ok=false;
      if (!validatePhone(phone)) ok=false;
      if (!ok) e.preventDefault();
    });
  }

  /* Admin login */
  const adminLoginForm = document.getElementById('adminLoginForm');
  if (adminLoginForm) {
    adminLoginForm.addEventListener('submit', e => {
      let ok = true;
      const user = adminLoginForm.querySelector('[name=username]');
      const pass = adminLoginForm.querySelector('[name=password]');
      if (!user.value.trim()) { setErr(user,'Username is required'); ok=false; }
      else setOk(user);
      if (!pass.value.trim()) { setErr(pass,'Password is required'); ok=false; }
      if (!ok) e.preventDefault();
    });
  }
});
