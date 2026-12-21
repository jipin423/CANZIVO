<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CANZIVO — College Staff Portal</title>
    <style>
        :root {
            --space: #060812;
            --glass: rgba(16, 22, 42, 0.74);
            --border: rgba(99, 102, 241, 0.28);
            --cyan: #06b6d4;
            --purple: #a855f7;
            --emerald: #10b981;
            --amber: #f59e0b;
            --rose: #f43f5e;
            --text: #f1f5f9;
            --sub: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', -apple-system, sans-serif; }
        body {
            background: var(--space);
            background-image:
                radial-gradient(circle at 12% 18%, rgba(168,85,247,0.16), transparent 40%),
                radial-gradient(circle at 88% 80%, rgba(6,182,212,0.14), transparent 45%);
            background-attachment: fixed; color: var(--text); padding: 24px; min-height: 100vh;
        }
        header {
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;
            border-bottom: 1px solid var(--border); padding-bottom: 14px; margin-bottom: 24px;
        }
        h1 { font-size: 1.55rem; background: linear-gradient(135deg,#38bdf8,#c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .who { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--sub); }
        .desig-badge {
            padding: 4px 11px; border-radius: 20px; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;
            background: rgba(168,85,247,0.22); color: #e9d5ff; border: 1px solid rgba(168,85,247,0.45);
        }
        .layout { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; }
        @media (max-width: 850px) { .layout { grid-template-columns: 1fr; } }
        .panel {
            background: var(--glass); border: 1px solid var(--border); border-radius: 18px;
            padding: 20px; backdrop-filter: blur(14px); box-shadow: 0 12px 35px rgba(0,0,0,0.5);
        }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-top: 16px; }
        .item-card {
            background: rgba(10, 14, 30, 0.78); border: 1px solid rgba(99,102,241,0.22);
            border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 6px;
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .item-card:hover { transform: translateY(-6px); border-color: rgba(6,182,212,0.55); box-shadow: 0 12px 24px rgba(6,182,212,0.18); }
        .price { color: var(--cyan); font-weight: 800; font-size: 1.05rem; margin: 4px 0; }
        input[type="text"] {
            width: 100%; padding: 10px 12px; margin-top: 10px; border-radius: 9px;
            border: 1px solid rgba(255,255,255,0.14); background: rgba(6,8,18,0.8); color: #fff; outline: none; font-size: 0.88rem;
        }
        input[type="text"]:focus { border-color: var(--cyan); }
        .check-row {
            display: flex; align-items: center; gap: 8px; margin-top: 10px; font-size: 0.86rem; color: #fde68a;
        }
        button { padding: 9px 12px; border: none; border-radius: 9px; cursor: pointer; font-weight: 600; color: #fff; background: linear-gradient(135deg,#0284c7,#7c3aed); transition: 0.2s; }
        button:hover { filter: brightness(1.15); transform: translateY(-1px); }
        .btn-out { background: rgba(244,63,94,0.2); border: 1px solid rgba(244,63,94,0.45); color: #fda4af; }
        .btn-sm { padding: 5px 9px; font-size: 0.76rem; }
        .btn-green { width: 100%; margin-top: 12px; padding: 12px; background: linear-gradient(135deg,#059669,#10b981); box-shadow: 0 6px 18px rgba(16,185,129,0.3); }
        .row { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 0.9rem; flex-wrap: wrap; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; }
        .Pending { background: rgba(245,158,11,0.18); color: var(--amber); border: 1px solid rgba(245,158,11,0.4); }
        .In-Preparation { background: rgba(6,182,212,0.18); color: var(--cyan); border: 1px solid rgba(6,182,212,0.4); }
        .Ready-for-Pickup { background: rgba(16,185,129,0.18); color: var(--emerald); border: 1px solid rgba(16,185,129,0.4); }
        .Completed { background: rgba(148,163,184,0.18); color: var(--sub); }
        .Cancelled { background: rgba(244,63,94,0.18); color: #fda4af; border: 1px solid rgba(244,63,94,0.4); }
        .prio { padding: 2px 7px; border-radius: 12px; font-size: 0.68rem; font-weight: 700; background: rgba(245,158,11,0.22); color: #fcd34d; border: 1px solid rgba(245,158,11,0.45); margin-left: 6px; }
        .pay-paid { background: rgba(16,185,129,0.2); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.45); }
        .pay-unpaid { background: rgba(245,158,11,0.18); color: #fde68a; border: 1px solid rgba(245,158,11,0.4); }
        .modal-bg { position: fixed; inset: 0; background: rgba(3,5,14,0.8); backdrop-filter: blur(8px); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 99; }
        .modal-bg.open { display: flex; }
        .modal { width: 100%; max-width: 400px; background: rgba(16,22,42,0.96); border: 1px solid var(--border); border-radius: 20px; padding: 24px; text-align: center; box-shadow: 0 24px 60px rgba(0,0,0,0.75); }
        .qr-box { background: #fff; padding: 10px; border-radius: 14px; display: inline-block; margin: 14px 0; }
        .qr-box img { display: block; width: 180px; height: 180px; }
        .upi-row { display: flex; justify-content: space-between; align-items: center; gap: 8px; background: rgba(6,8,18,0.8); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 9px 12px; font-size: 0.86rem; margin-bottom: 10px; }
        .upi-input { width: 100%; padding: 11px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.14); background: rgba(6,8,18,0.85); color: #fff; margin-bottom: 10px; outline: none; }
        .upi-link { display: block; width: 100%; padding: 10px; border-radius: 10px; text-decoration: none; font-weight: 700; color: #fff; background: linear-gradient(135deg,#0284c7,#7c3aed); margin-bottom: 10px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <header>
        <div>
            <h1>CANZIVO — College Staff Portal</h1>
            <div class="who" id="staffInfo">Loading profile...</div>
        </div>
        <button class="btn-out" onclick="logout()">Logout</button>
    </header>

    <div class="layout">
        <div class="panel">
            <h3>Live Canteen Menu</h3>
            <div id="menu" class="menu-grid"></div>
        </div>
        <div class="panel">
            <h3>Staff Order Cart</h3>
            <div id="cart" style="margin:12px 0;color:var(--sub);">Cart is empty</div>
            <strong id="total" style="color:var(--cyan);">Total: ₹0.00</strong>
            <input type="text" id="deliveryNote" placeholder="Delivery / Cabin note (e.g. Principal Office, Main Gate)">
            <label class="check-row">
                <input type="checkbox" id="priorityOrder" checked>
                Mark as Priority Staff Order
            </label>
            <button class="btn-green" onclick="placeOrder()">Place Staff Order</button>
            <div id="msg" style="margin-top:10px;font-size:0.85rem;"></div>
        </div>
    </div>

    <div class="panel" style="margin-top:24px;">
        <h3>My Orders (Live Status)</h3>
        <div id="orders" style="margin-top:10px;"></div>
    </div>

    <!-- UPI Payment Modal -->
    <div class="modal-bg" id="upiModal">
        <div class="modal">
            <h3>Pay via UPI</h3>
            <div style="color:var(--sub);font-size:0.86rem;">Token <strong id="mToken" style="color:#fff;">#—</strong> • Amount <strong id="mAmt" style="color:var(--cyan);">₹0.00</strong></div>
            <div class="qr-box"><img id="mQr" alt="UPI QR Code"></div>
            <div class="upi-row">
                <span id="mUpiId" style="color:#e2e8f0;font-weight:600;">canzivo@upi</span>
                <button type="button" class="btn-sm" onclick="copyUpi()">Copy</button>
            </div>
            <a id="mUpiLink" class="upi-link" href="#">Open UPI App (GPay / PhonePe / Paytm)</a>
            <button type="button" class="btn-green" style="margin-top:0;" onclick="confirmUpi()">Confirm Payment</button>
            <button type="button" class="btn-out" style="width:100%;margin-top:8px;background:rgba(245,158,11,0.18);border-color:rgba(245,158,11,0.45);color:#fde68a;" onclick="selectCash()">Mode: Cash (Pay at Canteen)</button>
            <div id="mMsg" style="margin-top:8px;font-size:0.82rem;"></div>
        </div>
    </div>

    <script>
        let menu = [], cart = {}, upiCfg = { upi_id: 'canzivo@upi', payee_name: 'CANZIVO College Canteen' }, activePayOrder = null;

        function esc(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        }

        async function init() {
            const r = await fetch('api/auth.php?action=me');
            if (!r.ok) return location.href = 'login.php';
            const d = await r.json();
            if (!d.success || !['college_staff', 'admin'].includes(d.user.role)) {
                return location.href = 'login.php';
            }
            const u = d.user;
            const desig = u.designation || (u.role === 'admin' ? 'Admin' : 'Staff');
            document.getElementById('staffInfo').innerHTML =
                `<span>${esc(u.name)}</span>` +
                `<span class="desig-badge">${esc(desig)}</span>` +
                (u.department ? `<span>${esc(u.department)}</span>` : '');
            try {
                const uc = await (await fetch('api/student_orders.php?action=upi_config')).json();
                if (uc.success) upiCfg = uc;
            } catch {}
            loadMenu();
            loadOrders();
            setInterval(loadOrders, 4000);
        }

        async function loadMenu() {
            const d = await (await fetch('api/student_orders.php?action=menu')).json();
            menu = d.menu || [];
            document.getElementById('menu').innerHTML = menu.map(i =>
                `<div class="item-card"><strong>${esc(i.name)}</strong><small style="color:var(--sub);">${esc(i.category)}</small><div class="price">₹${Number(i.price).toFixed(2)}</div><button onclick="add(${i.item_id})">Add to Cart</button></div>`
            ).join('') || 'No items available.';
        }

        function add(id) { cart[id] = (cart[id] || 0) + 1; drawCart(); }
        function dec(id) {
            if (!cart[id]) return;
            cart[id] -= 1;
            if (cart[id] <= 0) delete cart[id];
            drawCart();
        }

        function drawCart() {
            const keys = Object.keys(cart);
            let t = 0;
            document.getElementById('cart').innerHTML = keys.map(id => {
                const i = menu.find(x => x.item_id == id);
                if (!i) return '';
                t += i.price * cart[id];
                return `<div class="row"><span>${esc(i.name)} x${cart[id]}</span><span style="display:flex;align-items:center;gap:6px;">₹${(i.price*cart[id]).toFixed(2)} <button class="btn-sm btn-out" onclick="dec(${i.item_id})">-</button></span></div>`;
            }).join('') || 'Cart is empty';
            document.getElementById('total').textContent = `Total: ₹${t.toFixed(2)}`;
        }

        async function placeOrder() {
            const items = Object.keys(cart).map(id => ({ item_id: +id, quantity: cart[id] }));
            const msg = document.getElementById('msg');
            if (!items.length) {
                msg.style.color = '#fda4af';
                msg.textContent = 'Add at least one item first.';
                return;
            }
            const d = await (await fetch('api/student_orders.php?action=place_order', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    items,
                    delivery_note: document.getElementById('deliveryNote').value.trim(),
                    priority: document.getElementById('priorityOrder').checked
                })
            })).json();
            msg.style.color = d.success ? '#6ee7b7' : '#fda4af';
            msg.textContent = d.success ? `Order placed! Token #${d.token_number}` : (d.error || 'Order failed');
            if (d.success) {
                cart = {};
                document.getElementById('deliveryNote').value = '';
                drawCart();
                loadOrders();
                openUpi(d.order_id, d.token_number, d.total_amount);
            }
        }

        async function cancelOrder(id) {
            const d = await (await fetch('api/student_orders.php?action=cancel_order', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: id })
            })).json();
            if (d.success) loadOrders();
        }

        async function loadOrders() {
            const d = await (await fetch('api/student_orders.php?action=my_orders')).json();
            document.getElementById('orders').innerHTML = (d.orders || []).map(o => {
                const isPaid = o.payment_status === 'Paid';
                const isCash = o.payment_method === 'Cash' && !isPaid;
                const payLabel = isPaid ? `PAID (${o.payment_method || 'UPI'})` : isCash ? 'CASH AT CANTEEN' : 'UNPAID';
                const payBadge = o.status === 'Cancelled' ? '' : `<span class="badge ${isPaid ? 'pay-paid' : 'pay-unpaid'}">${payLabel}</span>`;
                const payBtn = (!isPaid && o.status !== 'Cancelled') ? `<button class="btn-sm" onclick="openUpi(${o.order_id},${o.token_number},${Number(o.total_amount)})">Pay UPI</button>` : '';
                return `
                <div class="row">
                    <div>
                        <strong>#${o.token_number}</strong> ${esc(o.item_summary || '')} <small style="color:var(--sub);">• ₹${Number(o.total_amount).toFixed(2)}</small>
                        ${o.priority ? '<span class="prio">Priority</span>' : ''}
                        ${o.delivery_note ? `<div style="font-size:0.78rem;color:var(--sub);margin-top:3px;">Location: ${esc(o.delivery_note)}</div>` : ''}
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                        ${payBadge}${payBtn}
                        <span class="badge ${o.status.replace(/\s+/g,'-')}">${esc(o.status)}</span>
                        ${o.status === 'Pending' ? `<button class="btn-sm btn-out" onclick="cancelOrder(${o.order_id})">Cancel</button>` : ''}
                    </div>
                </div>`;
            }).join('') || 'No orders yet.';
        }

        function openUpi(orderId, token, amount) {
            activePayOrder = orderId;
            const amt = Number(amount).toFixed(2);
            const upiUri = `upi://pay?pa=${encodeURIComponent(upiCfg.upi_id)}&pn=${encodeURIComponent(upiCfg.payee_name)}&am=${amt}&cu=INR&tn=${encodeURIComponent('CANZIVO Order #' + token)}`;
            document.getElementById('mToken').textContent = `#${token}`;
            document.getElementById('mAmt').textContent = `₹${amt}`;
            document.getElementById('mUpiId').textContent = upiCfg.upi_id;
            document.getElementById('mUpiLink').href = upiUri;
            document.getElementById('mQr').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(upiUri)}`;
            document.getElementById('mMsg').textContent = '';
            document.getElementById('upiModal').classList.add('open');
        }
        function closeUpi() { document.getElementById('upiModal').classList.remove('open'); }
        async function selectCash() {
            const mMsg = document.getElementById('mMsg');
            const d = await (await fetch('api/student_orders.php?action=pay_cash', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: activePayOrder })
            })).json();
            if (d.success) {
                mMsg.style.color = '#fde68a';
                mMsg.textContent = 'Cash mode selected — pay canteen staff on pickup!';
                loadOrders();
                setTimeout(closeUpi, 1000);
            } else {
                mMsg.style.color = '#fda4af';
                mMsg.textContent = d.error || 'Could not select cash mode';
            }
        }
        function copyUpi() {
            navigator.clipboard?.writeText(upiCfg.upi_id);
            document.getElementById('mMsg').style.color = '#67e8f9';
            document.getElementById('mMsg').textContent = 'UPI ID copied!';
        }
        async function confirmUpi() {
            const mMsg = document.getElementById('mMsg');
            const d = await (await fetch('api/student_orders.php?action=pay_upi', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: activePayOrder })
            })).json();
            if (d.success) {
                mMsg.style.color = '#6ee7b7';
                mMsg.textContent = 'Payment confirmed!';
                loadOrders();
                setTimeout(closeUpi, 900);
            } else {
                mMsg.style.color = '#fda4af';
                mMsg.textContent = d.error || 'Payment failed';
            }
        }

        async function logout() {
            await fetch('api/auth.php?action=logout', { method: 'POST' });
            location.href = 'login.php';
        }

        init();
    </script>
</body>
</html>

