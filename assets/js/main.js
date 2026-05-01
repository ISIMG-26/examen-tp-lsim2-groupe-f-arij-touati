'use strict';

const BASE = document.querySelector('meta[name="base"]')?.content || '/TastyGo';

/* =========================================================
   TOAST
========================================================= */
function showToast(msg, type = 'default') {
    const toast = document.getElementById('toast');
    if (!toast) return;

    toast.textContent = msg;
    toast.className = 'toast ' + type;
    toast.classList.remove('hidden');

    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => {
        toast.classList.add('hidden');
    }, 2500);
}

/* =========================================================
   VALIDATION HELPERS
========================================================= */
function showErr(input, msg) {
    clearErr(input);

    input.style.borderColor = '#EF4444';

    const err = document.createElement('span');
    err.className = 'form-error js-error';
    err.textContent = msg;

    input.parentNode.appendChild(err);
}

function clearErr(input) {
    input.style.borderColor = '';
    input.parentNode.querySelector('.js-error')?.remove();
}

const validEmail = value =>
    /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());

const validPass = value =>
    value.length >= 4;

function checkField(input, label) {
    if (!input.value.trim()) {
        showErr(input, label + ' is required.');
        return false;
    }

    clearErr(input);
    return true;
}

/* =========================================================
   FORM VALIDATION
========================================================= */
function validateLogin(form) {
    const email = form.querySelector('[name="email"]');
    const pass  = form.querySelector('[name="password"]');

    let ok = true;

    if (!checkField(email, 'Email')) ok = false;
    else if (!validEmail(email.value)) {
        showErr(email, 'Invalid email format.');
        ok = false;
    }

    if (!checkField(pass, 'Password')) ok = false;
    else if (!validPass(pass.value)) {
        showErr(pass, 'Minimum 4 characters.');
        ok = false;
    }

    return ok;
}

function validateRegister(form) {
    const name  = form.querySelector('[name="name"]');
    const email = form.querySelector('[name="email"]');
    const pass  = form.querySelector('[name="password"]');
    const pass2 = form.querySelector('[name="password2"]');

    let ok = true;

    if (!checkField(name, 'Name')) ok = false;

    if (!checkField(email, 'Email')) ok = false;
    else if (!validEmail(email.value)) {
        showErr(email, 'Invalid email format.');
        ok = false;
    }

    if (!checkField(pass, 'Password')) ok = false;
    else if (!validPass(pass.value)) {
        showErr(pass, 'Minimum 4 characters.');
        ok = false;
    }

    if (pass2 && pass.value !== pass2.value) {
        showErr(pass2, 'Passwords do not match.');
        ok = false;
    }

    return ok;
}

function validateOrder(form) {
    return checkField(
        form.querySelector('[name="address"]'),
        'Delivery address'
    );
}

function validateProfile(form) {
    return checkField(
        form.querySelector('[name="name"]'),
        'Full name'
    );
}

/* =========================================================
   SUBMIT LISTENER
========================================================= */
document.addEventListener('submit', function (e) {

    const form = e.target;

    const hasPass2  = !!form.querySelector('[name="password2"]');
    const hasPass   = !!form.querySelector('[name="password"]');

    const isLogin   = hasPass && !hasPass2 && !form.querySelector('[name="name"]');
    const isOrder   = form.classList.contains('order-form');
    const isProfile = !!form.querySelector('[name="update_profile"]');

    let ok = true;

    if (isLogin) ok = validateLogin(form);
    else if (hasPass2) ok = validateRegister(form);
    else if (isOrder) ok = validateOrder(form);
    else if (isProfile) ok = validateProfile(form);

    if (!ok) {
        e.preventDefault();
        form.querySelector('.js-error')?.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
});

/* Clear errors live */
document.addEventListener('input', function (e) {
    if (e.target.value.trim()) {
        clearErr(e.target);
    }
});

/* =========================================================
   AJAX HELPER
========================================================= */
function ajaxCart(action, body, callback) {

    fetch(`${BASE}/ajax/main.php?action=${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body
    })
    .then(res => res.json())
    .then(callback)
    .catch(() => {
        showToast('Network error', 'error');
    });
}

/* =========================================================
   ADD TO CART
========================================================= */
function addToCart(id) {

    ajaxCart('add_cart', `product_id=${id}`, data => {

        if (data.status === 'success') {
            updateBadge(1);
            showToast('Added to cart!', 'success');
        } else {
            showToast(data.msg || 'Login required', 'error');
        }

    });
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-add]');
    if (btn) addToCart(btn.dataset.add);
});

/* =========================================================
   CART BADGE
========================================================= */
function updateBadge(delta) {

    const badge = document.querySelector('.cart-badge');
    if (!badge) return;

    let count = parseInt(badge.textContent) || 0;
    count += delta;

    if (count <= 0) badge.remove();
    else badge.textContent = count;
}

/* =========================================================
   UPDATE QUANTITY (ANTI BUG)
========================================================= */
function updateCartQty(cartId, delta) {

    const row = document.getElementById('cart-row-' + cartId);
    if (!row || row.dataset.loading === '1') return;

    row.dataset.loading = '1';

    const qtyEl = row.querySelector('.qty-display');

    const currentQty = parseInt(qtyEl.textContent);
    const newQty = Math.max(1, currentQty + delta);

    ajaxCart(
        'update_cart',
        `cart_id=${cartId}&qty=${newQty}`,
        data => {

            row.dataset.loading = '0';

            if (data.status !== 'success') return;

            qtyEl.textContent = newQty;

            const price = parseFloat(
                row.querySelector('.cart-item-unit')
                   .textContent.match(/[\d.]+/)[0]
            );

            row.querySelector('.item-total').textContent =
                (price * newQty).toFixed(2) + ' DT';

            recalcSummary();

            showToast('Quantity updated', 'success');
        }
    );
}

/* =========================================================
   REMOVE ITEM
========================================================= */
function removeCartItem(cartId) {

    const row = document.getElementById('cart-row-' + cartId);
    if (!row) return;

    ajaxCart(
        'delete_cart',
        `cart_id=${cartId}`,
        data => {

            if (data.status !== 'success') return;

            row.style.opacity = '0';
            row.style.transition = 'opacity .3s';

            setTimeout(() => {

                row.remove();

                updateBadge(-1);
                recalcSummary();

                if (!document.querySelector('.cart-item')) {

                    document.querySelector('.cart-items').innerHTML =
                        `<div class="empty-cart">
                            <div class="empty-icon">🛒</div>
                            <h3>Your cart is empty</h3>
                        </div>`;

                    document.querySelector('.cart-sidebar')?.remove();
                }

            }, 300);

            showToast('Item removed', 'success');
        }
    );
}

/* =========================================================
   RECALCULATE TOTAL
========================================================= */
function recalcSummary() {

    let subtotal = 0;

    document.querySelectorAll('.item-total').forEach(el => {
        const match = el.textContent.match(/[\d.]+/);
        if (match) subtotal += parseFloat(match[0]);
    });

    let fee = 0;

    const feeEl = document.getElementById('deliveryFee');

    if (feeEl) {
        const match = feeEl.textContent.match(/[\d.]+/);
        if (match) fee = parseFloat(match[0]);
    }

    const total = subtotal + fee;

    document.getElementById('summarySubtotal').textContent =
        subtotal.toFixed(2) + ' DT';

    document.getElementById('summaryTotal').textContent =
        total.toFixed(2) + ' DT';

    const btn = document.querySelector('.btn-confirm');

    if (btn) {
        btn.textContent =
            'Confirm Order – ' + total.toFixed(2) + ' DT';
    }
}