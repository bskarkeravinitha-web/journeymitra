
// ── Password Eye Toggle (global) ────────────────────────────
function toggleEye(inputId, btn) {
    var inp = document.getElementById(inputId);
    if (!inp) return;
    var icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
    } else {
        inp.type = 'password';
        if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
    }
}
// ── Customer Sidebar (Mobile) ──────────────────────────────
function openSidebar() {
    var sb = document.getElementById('customerSidebar');
    var ov = document.getElementById('sidebarOverlay');
    if (sb) sb.classList.add('active');
    if (ov) ov.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    var sb = document.getElementById('customerSidebar');
    var ov = document.getElementById('sidebarOverlay');
    if (sb) sb.classList.remove('active');
    if (ov) ov.classList.remove('active');
    document.body.style.overflow = '';
}

// Mobile Menu Toggle
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

if (hamburger && navMenu) {
    // Toggle menu on hamburger click + animate bars
    function closeNav() {
        navMenu.classList.remove('active');
        hamburger.classList.remove('open');
        document.body.classList.remove('nav-open');
    }

    hamburger.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = navMenu.classList.toggle('active');
        hamburger.classList.toggle('open', isOpen);
        document.body.classList.toggle('nav-open', isOpen);
    });

    // Close menu when any nav link is clicked (mobile)
    navMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeNav);
    });

    // Close menu when clicking outside (on the dim overlay)
    document.addEventListener('click', (e) => {
        if (!navMenu.contains(e.target) && !hamburger.contains(e.target)) {
            closeNav();
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeNav();
    });
}

// ── Hero Slider ─────────────────────────────────────────────
(function() {
    var cur = 0;
    var slides = document.querySelectorAll('.slide');
    var dots   = document.querySelectorAll('.slider-dot');
    if (!slides.length) return;

    function goTo(n) {
        slides[cur].classList.remove('active');
        if (dots[cur]) dots[cur].classList.remove('active');
        cur = (n + slides.length) % slides.length;
        slides[cur].classList.add('active');
        if (dots[cur]) dots[cur].classList.add('active');
    }
    function next() { goTo(cur + 1); }
    function prev() { goTo(cur - 1); }

    // Global for inline onclick
    window.showSlide = goTo;

    // Auto advance every 5 seconds
    var timer = setInterval(next, 5000);

    var pb = document.querySelector('.slider-btn.prev');
    var nb = document.querySelector('.slider-btn.next');
    if (pb) pb.addEventListener('click', function(){ clearInterval(timer); prev(); timer = setInterval(next,5000); });
    if (nb) nb.addEventListener('click', function(){ clearInterval(timer); next(); timer = setInterval(next,5000); });

    // Touch swipe support
    var tx = 0;
    var el = document.querySelector('.hero-slider');
    if (el) {
        el.addEventListener('touchstart', function(e){ tx = e.touches[0].clientX; }, {passive:true});
        el.addEventListener('touchend',   function(e){
            var d = tx - e.changedTouches[0].clientX;
            if (Math.abs(d) > 50) { clearInterval(timer); d > 0 ? next() : prev(); timer = setInterval(next,5000); }
        });
    }
})();

// Search Form - Dynamic Dropdowns
const statesByRegion = window.serverStatesByRegion || {
    'West India': ['Gujarat', 'Rajasthan', 'Maharashtra', 'Goa'],
    'North India': ['Punjab', 'Haryana', 'Uttar Pradesh', 'Himachal Pradesh', 'Uttarakhand', 'Jammu and Kashmir'],
    'South India': ['Tamil Nadu', 'Karnataka', 'Kerala', 'Andhra Pradesh', 'Telangana'],
    'East India': ['Odisha', 'West Bengal', 'Bihar', 'Assam', 'Sikkim']
};

const placeCategories = [
    'Ancient Temples',
    'Historical',
    'Coastal Getaways',
    'Wildlife',
    'Natural Beauty',
    'Culture',
    'Mountains',
    'Beaches'
];

const regionSelect = document.getElementById('region');
const stateSelect = document.getElementById('state');
const placeSelect = document.getElementById('place');

if(regionSelect) {
    regionSelect.addEventListener('change', function() {
        const selectedRegion = this.value;
        // Reset dependent dropdowns
        stateSelect.innerHTML = '<option value="">All States</option>';
        placeSelect.innerHTML = '<option value="">All Categories</option>';

        const step2 = document.getElementById('step2-badge');
        const step3 = document.getElementById('step3-badge');

        if (selectedRegion) {
            if (step2) step2.classList.remove('step-inactive');
            if (step3) step3.classList.add('step-inactive');
            const states = (window.serverStatesByRegion && window.serverStatesByRegion[selectedRegion]) || statesByRegion[selectedRegion] || [];
            states.forEach(function(state) {
                const opt = document.createElement('option');
                opt.value = state; opt.textContent = state;
                stateSelect.appendChild(opt);
            });
        } else {
            if (step2) step2.classList.add('step-inactive');
            if (step3) step3.classList.add('step-inactive');
        }
    });
}

if(stateSelect) {
    stateSelect.addEventListener('change', function() {
        const selectedState = this.value;
        const selectedRegion = regionSelect ? regionSelect.value : '';
        if (placeSelect) {
            placeSelect.disabled = !selectedState;
            if (!selectedState) {
                placeSelect.innerHTML = '<option value="">First select state</option>';
                return;
            }
            // Collect categories: try exact match first, then case-insensitive, then all for region
            let cats = [];
            if (window.serverPlaceCats) {
                // Try exact region+state match
                if (window.serverPlaceCats[selectedRegion] && window.serverPlaceCats[selectedRegion][selectedState]) {
                    cats = window.serverPlaceCats[selectedRegion][selectedState];
                } else {
                    // Try case-insensitive state match
                    const regObj = window.serverPlaceCats[selectedRegion] || {};
                    Object.keys(regObj).forEach(function(k) {
                        if (k.toLowerCase() === selectedState.toLowerCase()) {
                            cats = regObj[k];
                        }
                    });
                    // Fallback: all categories for this region
                    if (!cats.length) {
                        const allCats = new Set();
                        Object.values(regObj).forEach(function(arr) {
                            arr.forEach(function(c){ allCats.add(c); });
                        });
                        cats = Array.from(allCats).sort();
                    }
                }
            }
            placeSelect.innerHTML = '<option value="">All Categories</option>';
            cats.forEach(function(cat) {
                const opt = document.createElement('option');
                opt.value = cat; opt.textContent = cat;
                placeSelect.appendChild(opt);
            });
        }
    });}

// Restore initial selections if provided by server
if (window.__initialFilters && regionSelect) {
    const init = window.__initialFilters;
    if (init.region) {
        regionSelect.value = init.region;
        regionSelect.dispatchEvent(new Event('change'));
    }

    // wait for states to populate
    setTimeout(() => {
        if (init.state && stateSelect) {
            stateSelect.value = init.state;
            stateSelect.dispatchEvent(new Event('change'));
        }

        setTimeout(() => {
            if (init.place && placeSelect) {
                placeSelect.value = init.place;
            }
        }, 50);
    }, 50);
}

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if(!form) return true;
    
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if(!input.value.trim()) {
            isValid = false;
            input.style.borderColor = 'red';
        } else {
            input.style.borderColor = '#ddd';
        }
        
        // Email validation
        if(input.type === 'email' && input.value) {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailPattern.test(input.value)) {
                isValid = false;
                input.style.borderColor = 'red';
            }
        }
        
        // Phone validation (10 digits)
        if(input.type === 'tel' && input.value) {
            const phonePattern = /^[0-9]{10}$/;
            if(!phonePattern.test(input.value)) {
                isValid = false;
                input.style.borderColor = 'red';
            }
        }
    });
    
    return isValid;
}

// Number input validation
document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
    });
});

// Success message auto-hide
const successMsg = document.querySelector('.success-message');
if(successMsg) {
    setTimeout(() => {
        successMsg.style.display = 'none';
    }, 5000);
}

// Confirm dialog for deletions
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this?');
}

// Image preview for file upload
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Simple packages slider
function initPackageSliders() {
    const sliders = document.querySelectorAll('.packages-slider');
    sliders.forEach(slider => {
        const prevBtn = slider.parentElement.querySelector('.prev');
        const nextBtn = slider.parentElement.querySelector('.next');
        let scrollAmount = 0;

        const card = slider.querySelector('.package-card');
        const cardWidth = card ? card.getBoundingClientRect().width + 20 : 320; // gap

        if(prevBtn) prevBtn.addEventListener('click', () => {
            slider.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });

        if(nextBtn) nextBtn.addEventListener('click', () => {
            slider.scrollBy({ left: cardWidth, behavior: 'smooth' });
        });
    });
}

document.addEventListener('DOMContentLoaded', initPackageSliders);

// Carousel Initialization with Dots and Mouse Wheel Support
function initCarousels() {
    const carousels = document.querySelectorAll('.carousel-container');
    
    carousels.forEach(carousel => {
        const packagesGrid = carousel.querySelector('.region-packages');
        const dotsContainer = carousel.querySelector('.carousel-dots');
        
        if (!packagesGrid || !dotsContainer) return;
        
        const cards = packagesGrid.querySelectorAll('.package-card, .view-more-card');
        const cardCount = cards.length;
        
        // Create dots
        for (let i = 0; i < cardCount; i++) {
            const dot = document.createElement('div');
            dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
            dot.addEventListener('click', () => {
                const scrollAmount = cards[i].offsetLeft - 20;
                packagesGrid.scrollTo({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            });
            dotsContainer.appendChild(dot);
        }
        
        // Update dots on scroll
        packagesGrid.addEventListener('scroll', () => {
            const scrollLeft = packagesGrid.scrollLeft;
            const cardWidth = cards[0].offsetWidth + 28; // card width + gap
            const activeIndex = Math.round(scrollLeft / cardWidth);
            
            const dots = dotsContainer.querySelectorAll('.carousel-dot');
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === activeIndex);
            });
        });
        
        // Mouse wheel horizontal scroll
        packagesGrid.addEventListener('wheel', (e) => {
            if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                e.preventDefault();
                packagesGrid.scrollBy({
                    left: e.deltaY > 0 ? 100 : -100,
                    behavior: 'smooth'
                });
            }
        }, { passive: false });
        
        // Touch scroll support (already native, but ensure smooth behavior)
        let isScrolling = false;
        packagesGrid.addEventListener('touchstart', () => {
            isScrolling = true;
        });
        packagesGrid.addEventListener('touchend', () => {
            isScrolling = false;
        });
    });
}

document.addEventListener('DOMContentLoaded', initCarousels);

// Carousel Scroll Function (Legacy - kept for backward compatibility)
function scrollCarousel(button, direction) {
    const wrapper = button.parentElement;
    const carousel = wrapper.querySelector('.region-packages');
    
    if (!carousel) return;
    
    const scrollAmount = 350;
    carousel.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}



// ============================================================
//  REVIEWS CAROUSEL — 3-card stacked (center large)
// ============================================================
(function () {
    const stage = document.getElementById('reviewsStage');
    const dotsWrap = document.getElementById('reviewsDots');
    const prevBtn = document.querySelector('.reviews-nav.prev');
    const nextBtn = document.querySelector('.reviews-nav.next');

    if (!stage) return;

    const data = (typeof reviewsData !== 'undefined' && reviewsData.length)
        ? reviewsData
        : [];
    const total = data.length;
    const celebRatings = [5, 4, 5, 3, 4];
    let cur = 0;
    let isAnim = false;

    function buildStars(rating) {
        const safe = Math.max(3, Math.min(5, rating || 5));
        return Array.from({ length: 5 }, (_, i) =>
            `<i class="fas fa-star" style="color:${i < safe ? '#f5c542' : 'rgba(255,255,255,0.2)'};"></i>`
        ).join('');
    }

    function cardHtml(r, idx) {
        const name = (r.display_name || 'Traveler').trim();
        const initial = name ? name[0].toUpperCase() : 'T';
        const displayRating = r.is_celeb
            ? celebRatings[idx % celebRatings.length]
            : Math.max(3, Math.min(5, r.rating || 5));
        const pkgName = r.package_name || '';

        return `<div class="rv-card">
            <div class="rv-avatar">${initial}</div>
            <div class="rv-name">${name}</div>
            ${pkgName ? `<div class="rv-role">${pkgName}</div>` : ''}
            <p class="rv-text">${r.review}</p>
            <div class="rv-stars">${buildStars(displayRating)}</div>
        </div>`;
    }

    function render() {
        if (!total) {
            stage.innerHTML = '<p style="text-align:center;color:#bcbcbc;padding:30px;">No reviews yet. Be the first to share your experience!</p>';
            if (dotsWrap) dotsWrap.innerHTML = '';
            return;
        }
        const prev = (cur - 1 + total) % total;
        const next = (cur + 1) % total;

        stage.querySelectorAll('.rv-slot').forEach(el => el.remove());

        const left = document.createElement('div');
        left.className = 'rv-slot rv-slot-left';
        left.innerHTML = cardHtml(data[prev], prev);
        left.addEventListener('click', () => nav(-1));

        const center = document.createElement('div');
        center.className = 'rv-slot rv-slot-center';
        center.innerHTML = cardHtml(data[cur], cur);

        const right = document.createElement('div');
        right.className = 'rv-slot rv-slot-right';
        right.innerHTML = cardHtml(data[next], next);
        right.addEventListener('click', () => nav(1));

        stage.appendChild(left);
        stage.appendChild(center);
        stage.appendChild(right);

        updateDots();
    }

    function updateDots() {
        if (!dotsWrap) return;
        dotsWrap.innerHTML = '';
        const dotIndexes = [
            (cur - 1 + total) % total,
            cur,
            (cur + 1) % total
        ];
        dotIndexes.forEach((idx, pos) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = pos === 1 ? 'active' : '';
            dot.setAttribute('aria-label', 'Go to review ' + (idx + 1));
            dot.addEventListener('click', () => {
                if (idx === cur) return;
                cur = idx;
                render();
            });
            dotsWrap.appendChild(dot);
        });
    }

    function nav(dir) {
        if (isAnim) return;
        isAnim = true;
        cur = (cur + dir + total) % total;
        render();
        setTimeout(() => { isAnim = false; }, 300);
    }

    if (prevBtn) prevBtn.addEventListener('click', () => nav(-1));
    if (nextBtn) nextBtn.addEventListener('click', () => nav(1));

    render();
})();






/* ═══════════════════════════════════════════════════════════════
   JOURNEYMITRA — CENTRALISED FORM VALIDATION
   India phone: 10 digits, must start with 6/7/8/9
   Email: standard RFC-like regex
   Password: min 8 chars, at least 1 letter + 1 digit
═══════════════════════════════════════════════════════════════ */

(function () {
    'use strict';

    // ── Helpers ────────────────────────────────────────────────
    const PHONE_RE  = /^[6-9]\d{9}$/;
    const EMAIL_RE  = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const PASS_RE   = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;

    function showErr(errId, msg) {
        const el = document.getElementById(errId);
        if (!el) return;
        el.querySelector('span').textContent = msg;
        el.classList.add('visible');
    }
    function clearErr(errId) {
        const el = document.getElementById(errId);
        if (el) el.classList.remove('visible');
    }
    function markField(inputEl, ok) {
        if (!inputEl) return;
        inputEl.classList.toggle('input-error', !ok);
        inputEl.classList.toggle('input-ok',    ok);
        // also mark phone-wrap if inside one
        const wrap = inputEl.closest ? inputEl.closest('.phone-wrap') : null;
        if (wrap) {
            wrap.classList.toggle('input-error', !ok);
            wrap.classList.toggle('input-ok',    ok);
        }
    }

    function validateEmail(val) {
        if (!val) return 'Email is required.';
        if (!EMAIL_RE.test(val)) return 'Enter a valid email address (e.g. you@example.com).';
        return '';
    }
    function validatePhone(val) {
        if (!val) return 'Phone number is required.';
        if (!/^\d+$/.test(val)) return 'Phone must contain digits only.';
        if (val.length !== 10) return 'Phone must be exactly 10 digits.';
        if (!/^[6-9]/.test(val)) return 'Indian mobile numbers start with 6, 7, 8 or 9.';
        return '';
    }
    function validatePassword(val, label) {
        label = label || 'Password';
        if (!val) return label + ' is required.';
        if (val.length < 8) return label + ' must be at least 8 characters.';
        if (!PASS_RE.test(val)) return label + ' must include at least one letter and one number.';
        return '';
    }
    function validateRequired(val, label) {
        return val.trim() ? '' : (label || 'This field') + ' is required.';
    }
    function validateName(val, label) {
        label = label || 'Name';
        if (!val || !val.trim()) return label + ' is required.';
        if (/\d/.test(val)) return label + ' cannot contain numbers.';
        if (!/^[A-Za-z\s'.,-]+$/.test(val)) return label + ' can only contain letters.';
        return '';
    }

    // ── Live: block digits in name fields ─────────────────────
    function enforceNameField(input) {
        input.addEventListener('keypress', function (e) {
            if (/\d/.test(e.key)) e.preventDefault();
        });
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[0-9]/g, '');
        });
    }
    ['bk_name','reg_name','ct_name','pf_name','enq_name'].forEach(function(id) {
        const el = document.getElementById(id);
        if (el) enforceNameField(el);
    });

    // ── Password strength indicator ────────────────────────────
    function updateStrength(val, barId, labelId) {
        const bar   = document.getElementById(barId);
        const label = document.getElementById(labelId);
        if (!bar || !label) return;
        let score = 0;
        if (val.length >= 8)          score++;
        if (/[A-Z]/.test(val))        score++;
        if (/[0-9]/.test(val))        score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { w: '0%',   bg: '#e74c3c', txt: '' },
            { w: '25%',  bg: '#e74c3c', txt: 'Weak' },
            { w: '50%',  bg: '#f39c12', txt: 'Fair' },
            { w: '75%',  bg: '#3498db', txt: 'Good' },
            { w: '100%', bg: '#27ae60', txt: 'Strong' },
        ];
        const lv = levels[score];
        bar.style.width      = lv.w;
        bar.style.background = lv.bg;
        label.textContent    = lv.txt;
        label.style.color    = lv.bg;
    }

    // ── Live phone digit-only enforcement ──────────────────────
    function enforceTel(input) {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 10);
        });
    }
    document.querySelectorAll('input[type="tel"]').forEach(enforceTel);

    // ══════════════════════════════════════════════════════════
    //  1. CUSTOMER LOGIN FORM
    // ══════════════════════════════════════════════════════════
    const customerLoginForm = document.getElementById('customerLoginForm');
    if (customerLoginForm) {
        customerLoginForm.addEventListener('submit', function (e) {
            let ok = true;

            const email = document.getElementById('cl_email');
            const pass  = document.getElementById('cl_pass');

            const emailErr = validateEmail(email ? email.value.trim() : '');
            if (emailErr) { showErr('cl_email_err', emailErr); markField(email, false); ok = false; }
            else          { clearErr('cl_email_err'); markField(email, true); }

            const passErr = pass && !pass.value ? 'Password is required.' : '';
            if (passErr) { showErr('cl_pass_err', passErr); markField(pass, false); ok = false; }
            else         { clearErr('cl_pass_err'); markField(pass, true); }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  2. CUSTOMER REGISTER FORM
    // ══════════════════════════════════════════════════════════
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        // Password strength live
        const regPass = document.getElementById('reg_pass');
        if (regPass) {
            regPass.addEventListener('input', () => updateStrength(regPass.value, 'reg_pw_bar', 'reg_pw_label'));
        }

        registerForm.addEventListener('submit', function (e) {
            let ok = true;

            const name  = document.getElementById('reg_name');
            const email = document.getElementById('reg_email');
            const phone = document.getElementById('reg_phone');
            const pass  = document.getElementById('reg_pass');
            const cpass = document.getElementById('reg_cpass');
            const addr  = document.getElementById('reg_address');

            const nameErr = validateName(name ? name.value : '', 'Full name');
            if (nameErr) { showErr('reg_name_err', nameErr); markField(name, false); ok = false; }
            else         { clearErr('reg_name_err'); markField(name, true); }

            const emailErr = validateEmail(email ? email.value.trim() : '');
            if (emailErr) { showErr('reg_email_err', emailErr); markField(email, false); ok = false; }
            else          { clearErr('reg_email_err'); markField(email, true); }

            const phoneErr = validatePhone(phone ? phone.value.trim() : '');
            if (phoneErr) { showErr('reg_phone_err', phoneErr); markField(phone, false); ok = false; }
            else          { clearErr('reg_phone_err'); markField(phone, true); }

            const passErr = validatePassword(pass ? pass.value : '');
            if (passErr) { showErr('reg_pass_err', passErr); markField(pass, false); ok = false; }
            else         { clearErr('reg_pass_err'); markField(pass, true); }

            const cpVal   = cpass ? cpass.value : '';
            const passVal = pass  ? pass.value  : '';
            if (!cpVal) {
                showErr('reg_cpass_err', 'Please confirm your password.'); markField(cpass, false); ok = false;
            } else if (cpVal !== passVal) {
                showErr('reg_cpass_err', 'Passwords do not match.'); markField(cpass, false); ok = false;
            } else {
                clearErr('reg_cpass_err'); markField(cpass, true);
            }

            const addrErr = validateRequired(addr ? addr.value : '', 'Address');
            if (addrErr) { showErr('reg_addr_err', addrErr); markField(addr, false); ok = false; }
            else         { clearErr('reg_addr_err'); markField(addr, true); }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  3. ADMIN LOGIN FORM
    // ══════════════════════════════════════════════════════════
    const adminLoginForm = document.getElementById('adminLoginForm');
    if (adminLoginForm) {
        adminLoginForm.addEventListener('submit', function (e) {
            let ok = true;

            const user = document.getElementById('adm_user');
            const pass = document.getElementById('adm_pass');

            const userErr = validateRequired(user ? user.value : '', 'Username');
            if (userErr) { showErr('adm_user_err', userErr); markField(user, false); ok = false; }
            else         { clearErr('adm_user_err'); markField(user, true); }

            const passErr = pass && !pass.value ? 'Password is required.' : '';
            if (passErr) { showErr('adm_pass_err', passErr); markField(pass, false); ok = false; }
            else         { clearErr('adm_pass_err'); markField(pass, true); }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  4. ADMIN FORGOT-PASSWORD — STEP 1 (email)
    // ══════════════════════════════════════════════════════════
    const forgotStep1Form = document.getElementById('forgotStep1Form');
    if (forgotStep1Form) {
        forgotStep1Form.addEventListener('submit', function (e) {
            const email    = document.getElementById('fp_email');
            const emailErr = validateEmail(email ? email.value.trim() : '');
            if (emailErr) { showErr('fp_email_err', emailErr); markField(email, false); e.preventDefault(); }
            else          { clearErr('fp_email_err'); markField(email, true); }
        });
    }

    // ── STEP 2 (new password)
    const forgotStep2Form = document.getElementById('forgotStep2Form');
    if (forgotStep2Form) {
        const fpPass = document.getElementById('fp_newpass');
        if (fpPass) {
            fpPass.addEventListener('input', () => updateStrength(fpPass.value, 'fp_pw_bar', 'fp_pw_label'));
        }
        forgotStep2Form.addEventListener('submit', function (e) {
            let ok = true;

            const np   = document.getElementById('fp_newpass');
            const cp   = document.getElementById('fp_cpass');

            const npErr = validatePassword(np ? np.value : '', 'New password');
            if (npErr) { showErr('fp_newpass_err', npErr); markField(np, false); ok = false; }
            else       { clearErr('fp_newpass_err'); markField(np, true); }

            const cpVal = cp  ? cp.value  : '';
            const npVal = np  ? np.value  : '';
            if (!cpVal) {
                showErr('fp_cpass_err', 'Please confirm your password.'); markField(cp, false); ok = false;
            } else if (cpVal !== npVal) {
                showErr('fp_cpass_err', 'Passwords do not match.'); markField(cp, false); ok = false;
            } else {
                clearErr('fp_cpass_err'); markField(cp, true);
            }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  5. CONTACT FORM
    // ══════════════════════════════════════════════════════════
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            let ok = true;

            const name  = document.getElementById('ct_name');
            const email = document.getElementById('ct_email');
            const phone = document.getElementById('ct_phone');
            const msg   = document.getElementById('ct_message');

            const nameErr = validateName(name ? name.value : '', 'Full name');
            if (nameErr) { showErr('ct_name_err', nameErr); markField(name, false); ok = false; }
            else         { clearErr('ct_name_err'); markField(name, true); }

            const emailErr = validateEmail(email ? email.value.trim() : '');
            if (emailErr) { showErr('ct_email_err', emailErr); markField(email, false); ok = false; }
            else          { clearErr('ct_email_err'); markField(email, true); }

            // Phone is optional on contact form — only validate if filled
            if (phone && phone.value.trim()) {
                const phoneErr = validatePhone(phone.value.trim());
                if (phoneErr) { showErr('ct_phone_err', phoneErr); markField(phone, false); ok = false; }
                else          { clearErr('ct_phone_err'); markField(phone, true); }
            } else {
                clearErr('ct_phone_err'); markField(phone, true);
            }

            const msgErr = validateRequired(msg ? msg.value : '', 'Message');
            if (msgErr) { showErr('ct_msg_err', msgErr); markField(msg, false); ok = false; }
            else        { clearErr('ct_msg_err'); markField(msg, true); }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  6. BOOKING FORM (package-details.php)
    // ══════════════════════════════════════════════════════════
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            let ok = true;

            const name   = document.getElementById('bk_name');
            const email  = document.getElementById('bk_email');
            const phone  = document.getElementById('bk_phone');
            const date   = document.getElementById('bk_date');
            const adults = document.getElementById('bk_adults');

            const nameErr = validateName(name ? name.value : '', 'Full name');
            if (nameErr) { showErr('bk_name_err', nameErr); markField(name, false); ok = false; }
            else         { clearErr('bk_name_err'); markField(name, true); }

            const emailErr = validateEmail(email ? email.value.trim() : '');
            if (emailErr) { showErr('bk_email_err', emailErr); markField(email, false); ok = false; }
            else          { clearErr('bk_email_err'); markField(email, true); }

            const phoneErr = validatePhone(phone ? phone.value.trim() : '');
            if (phoneErr) { showErr('bk_phone_err', phoneErr); markField(phone, false); ok = false; }
            else          { clearErr('bk_phone_err'); markField(phone, true); }

            if (!date || !date.value) {
                showErr('bk_date_err', 'Please select a travel date.'); markField(date, false); ok = false;
            } else {
                clearErr('bk_date_err'); markField(date, true);
            }

            const adultVal = adults ? parseInt(adults.value) : 0;
            if (!adultVal || adultVal < 1) {
                showErr('bk_adults_err', 'At least 1 adult is required.'); markField(adults, false); ok = false;
            } else {
                clearErr('bk_adults_err'); markField(adults, true);
            }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  7. PROFILE FORM (customer/profile.php)
    // ══════════════════════════════════════════════════════════
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function (e) {
            let ok = true;

            const name  = document.getElementById('pf_name');
            const email = document.getElementById('pf_email');
            const phone = document.getElementById('pf_phone');

            const nameErr = validateName(name ? name.value : '', 'Full name');
            if (nameErr) { showErr('pf_name_err', nameErr); markField(name, false); ok = false; }
            else         { clearErr('pf_name_err'); markField(name, true); }

            const emailErr = validateEmail(email ? email.value.trim() : '');
            if (emailErr) { showErr('pf_email_err', emailErr); markField(email, false); ok = false; }
            else          { clearErr('pf_email_err'); markField(email, true); }

            const phoneErr = validatePhone(phone ? phone.value.trim() : '');
            if (phoneErr) { showErr('pf_phone_err', phoneErr); markField(phone, false); ok = false; }
            else          { clearErr('pf_phone_err'); markField(phone, true); }

            if (!ok) e.preventDefault();
        });
    }

    // ── CHANGE PASSWORD FORM
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        const pfNewPass = document.getElementById('pf_newpass');
        if (pfNewPass) {
            pfNewPass.addEventListener('input', () => updateStrength(pfNewPass.value, 'pf_pw_bar', 'pf_pw_label'));
        }
        passwordForm.addEventListener('submit', function (e) {
            let ok = true;

            const cur  = document.getElementById('pf_curpass');
            const np   = document.getElementById('pf_newpass');
            const cp   = document.getElementById('pf_cpass');

            if (!cur || !cur.value) {
                showErr('pf_curpass_err', 'Current password is required.'); markField(cur, false); ok = false;
            } else {
                clearErr('pf_curpass_err'); markField(cur, true);
            }

            const npErr = validatePassword(np ? np.value : '', 'New password');
            if (npErr) { showErr('pf_newpass_err', npErr); markField(np, false); ok = false; }
            else       { clearErr('pf_newpass_err'); markField(np, true); }

            const cpVal = cp ? cp.value : '';
            const npVal = np ? np.value : '';
            if (!cpVal) {
                showErr('pf_cpass_err', 'Please confirm your new password.'); markField(cp, false); ok = false;
            } else if (cpVal !== npVal) {
                showErr('pf_cpass_err', 'Passwords do not match.'); markField(cp, false); ok = false;
            } else {
                clearErr('pf_cpass_err'); markField(cp, true);
            }

            if (!ok) e.preventDefault();
        });
    }

    // ══════════════════════════════════════════════════════════
    //  8. ENQUIRY MODAL FORM (header.php)
    // ══════════════════════════════════════════════════════════
    const enquiryForm = document.getElementById('enquiryForm');
    if (enquiryForm) {
        enquiryForm.addEventListener('submit', function (e) {
            let ok = true;

            const name     = document.getElementById('enq_name');
            const type     = document.getElementById('contactType');
            const phone    = document.getElementById('phoneInput');
            const email    = document.getElementById('emailInput');

            const nameErr = validateName(name ? name.value : '', 'Name');
            if (nameErr) { showErr('enq_name_err', nameErr); markField(name, false); ok = false; }
            else         { clearErr('enq_name_err'); markField(name, true); }

            const typeVal = type ? type.value : '';
            if (!typeVal) {
                showErr('enq_type_err', 'Please select a contact type.'); ok = false;
            } else {
                clearErr('enq_type_err');

                if (typeVal === 'phone') {
                    const phoneErr = validatePhone(phone ? phone.value.trim() : '');
                    if (phoneErr) { showErr('enq_phone_err', phoneErr); markField(phone, false); ok = false; }
                    else          { clearErr('enq_phone_err'); markField(phone, true); }
                }

                if (typeVal === 'email') {
                    const emailErr = validateEmail(email ? email.value.trim() : '');
                    if (emailErr) { showErr('enq_email_err', emailErr); markField(email, false); ok = false; }
                    else          { clearErr('enq_email_err'); markField(email, true); }
                }
            }

            if (!ok) e.preventDefault();
        });
    }

})();

// ═══════════════════════════════════════════════════════════════
// Reviews: start immediately (no scroll-delay)
// ═══════════════════════════════════════════════════════════════
(function() {
    // Start autoplay right away
    if (typeof window._rvResetAuto === 'function') {
        window._rvResetAuto();
    }
})();
