<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CANZIVO — Admin Command Center</title>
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
                radial-gradient(circle at 12% 15%, rgba(168, 85, 247, 0.16), transparent 40%),
                radial-gradient(circle at 88% 82%, rgba(6, 182, 212, 0.14), transparent 45%);
            background-attachment: fixed;
            color: var(--text);
            padding: 24px;
            min-height: 100vh;
        }
        header {
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;
            border-bottom: 1px solid var(--border); padding-bottom: 16px; margin-bottom: 24px;
        }
        h1 {
            font-size: 1.55rem; display: flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, #38bdf8, #c084fc);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .orb { width: 12px; height: 12px; border-radius: 50%; background: var(--purple); box-shadow: 0 0 12px var(--purple); }
        .nav-links { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .nav-links a { color: #38bdf8; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .nav-links a:hover { text-decoration: underline; }
        .stats {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px;
        }
        .stat-card {
            background: var(--glass); border: 1px solid var(--border); border-radius: 16px; padding: 18px;
            backdrop-filter: blur(14px); box-shadow: 0 10px 28px rgba(0,0,0,0.45);
        }
        .stat-label { font-size: 0.78rem; color: var(--sub); text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-value { font-size: 1.65rem; font-weight: 800; margin-top: 6px; color: var(--cyan); }
        .stat-sub { font-size: 0.78rem; color: var(--sub); margin-top: 4px; }
        .tabs {
            display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;
            background: rgba(6,8,18,0.65); padding: 6px; border-radius: 12px; width: fit-content;
            border: 1px solid rgba(99,102,241,0.2);
        }
        .tabs button {
            padding: 9px 18px; border-radius: 8px; border: none; background: transparent;
            color: var(--sub); font-weight: 600; cursor: pointer; transition: 0.2s;
        }
        .tabs button.active {
            background: linear-gradient(135deg, rgba(6,182,212,0.28), rgba(168,85,247,0.32));
            color: #fff; border: 1px solid var(--border);
        }
        .panel {
            background: var(--glass); border: 1px solid var(--border); border-radius: 18px;
            padding: 20px; backdrop-filter: blur(14px); margin-bottom: 20px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.5);
        }
        .panel h3 { margin-bottom: 14px; font-size: 1.05rem; }
        .form-row { display: flex; flex-wrap: wrap; gap: 10px; }
        input, select {
            padding: 10px 12px; border-radius: 9px; border: 1px solid rgba(255,255,255,0.14);
            background: rgba(6,8,18,0.8); color: #fff; outline: none; font-size: 0.9rem;
        }
        .form-row input, .form-row select { flex: 1; min-width: 140px; }
        input:focus, select:focus { border-color: var(--cyan); }
        button {
            padding: 9px 14px; border: none; border-radius: 9px; cursor: pointer;
            font-weight: 600; color: #fff; background: linear-gradient(135deg, #0284c7, #7c3aed);
            transition: 0.2s; font-size: 0.85rem;
        }
        button:hover { filter: brightness(1.14); transform: translateY(-1px); }
        .btn-sm { padding: 6px 10px; font-size: 0.78rem; }
        .btn-warn { background: rgba(245,158,11,0.2); border: 1px solid rgba(245,158,11,0.45); color: #fcd34d; }
        .btn-green { background: linear-gradient(135deg, #059669, #10b981); }
        .btn-del { background: rgba(244,63,94,0.22); border: 1px solid rgba(244,63,94,0.45); color: #fda4af; }
        .btn-out { background: rgba(244,63,94,0.2); border: 1px solid rgba(244,63,94,0.45); color: #fda4af; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 680px; }
        th, td { text-align: left; padding: 11px 10px; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 0.88rem; }
        th { color: var(--sub); font-weight: 600; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .badge { padding: 3px 9px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; }
        .role-admin { background: rgba(168,85,247,0.22); color: #d8b4fe; border: 1px solid rgba(168,85,247,0.45); }
        .role-staff { background: rgba(6,182,212,0.18); color: #67e8f9; border: 1px solid rgba(6,182,212,0.4); }
        .role-college_staff { background: rgba(245,158,11,0.2); color: #fde68a; border: 1px solid rgba(245,158,11,0.45); }
        .role-student { background: rgba(16,185,129,0.18); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.4); }
        .hidden { display: none; }
        #toast {
            position: fixed; bottom: 22px; right: 22px; padding: 12px 18px; border-radius: 10px;
            background: rgba(16, 22, 42, 0.95); border: 1px solid var(--cyan); color: #fff;
            font-size: 0.88rem; box-shadow: 0 12px 30px rgba(0,0,0,0.6); opacity: 0;
            pointer-events: none; transition: opacity 0.25s;
        }
        #toast.show { opacity: 1; }
    </style>
</head>
<body>
    <header>
        <h1><span class="orb"></span> CANZIVO — Admin Panel</h1>
        <div class="nav-links">
            <span id="adminWho" style="color:var(--sub);font-size:0.85rem;"></span>
            <a href="kitchen_dashboard.php">Kitchen Live</a>
            <a href="menu_admin.php">Menu Admin</a>
            <a href="college_staff.php">College Staff</a>
            <a href="student_menu.php">Student View</a>
            <button class="btn-out btn-sm" onclick="logout()">Logout</button>
        </div>
    </header>

    <div class="stats" id="stats"></div>

    <div class="tabs">
        <button id="tab-users" class="active" onclick="switchTab('users')">Users & Roles</button>
        <button id="tab-orders" onclick="switchTab('orders')">All Orders</button>
        <button id="tab-menu" onclick="switchTab('menu')">Menu Control</button>
        <button id="tab-upi" onclick="switchTab('upi')">UPI Settings</button>
    </div>

    <!-- USERS TAB -->
    <section id="sec-users">
        <div class="panel">
            <h3>Create User Account</h3>
            <form class="form-row" id="createUserForm">
                <input id="uName" placeholder="Full Name" required>
                <input id="uEmail" type="email" placeholder="Email Address" required>
                <input id="uPass" type="password" placeholder="Password (min 4)" required minlength="4">
                <select id="uRole" onchange="document.getElementById('uDesig').classList.toggle('hidden', this.value !== 'college_staff')">
                    <option value="student">Student</option>
                    <option value="college_staff">College Staff</option>
                    <option value="staff">Canteen Staff</option>
                    <option value="admin">Admin</option>
                </select>
                <select id="uDesig" class="hidden">
                    <option value="Teacher">Teacher</option>
                    <option value="Principal">Principal</option>
                    <option value="Director">Director</option>
                    <option value="Driver">Driver</option>
                    <option value="Security">Security</option>
                </select>
                <button type="submit">Create User</button>
            </form>
        </div>
        <div class="panel">
            <h3>Registered Users</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Change Role</th><th>Actions</th></tr>
                    </thead>
                    <tbody id="usersBody"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ORDERS TAB -->
    <section id="sec-orders" class="hidden">
        <div class="panel">
            <h3>All Orders (Live & History)</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Token</th><th>Student</th><th>Items</th><th>Total</th><th>Payment</th><th>Time</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody id="ordersBody"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- MENU TAB -->
    <section id="sec-menu" class="hidden">
        <div class="panel">
            <h3>Add Menu Item</h3>
            <form class="form-row" id="addItemForm">
                <input id="mName" placeholder="Item name" required>
                <select id="mCat"><option>Meals</option><option>Snacks</option><option>Beverages</option></select>
                <input id="mPrice" type="number" step="0.01" min="1" placeholder="Price (₹)" required>
                <button type="submit" class="btn-green">Add Item</button>
            </form>
        </div>
        <div class="panel">
            <h3>Edit Menu Items</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Category</th><th>Price (₹)</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody id="menuBody"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- UPI SETTINGS TAB -->
    <section id="sec-upi" class="hidden">
        <div class="panel">
            <h3>UPI Merchant Payment Setup</h3>
            <p style="color:var(--sub);font-size:0.88rem;margin-bottom:14px;">Students and college staff will pay orders to this UPI ID (via QR code or UPI app).</p>
            <form class="form-row" id="upiSettingsForm">
                <input id="cfgUpiId" placeholder="Merchant UPI ID (e.g. canzivo@okaxis)" required>
                <input id="cfgPayee" placeholder="Payee / Canteen Name" required>
                <button type="submit" class="btn-green">Save UPI Settings</button>
            </form>
        </div>
    </section>

    <div id="toast"></div>

    <script>
        let currentAdminId = null;

        function toast(msg, isErr = false) {
            const el = document.getElementById('toast');
            el.textContent = msg;
            el.style.borderColor = isErr ? '#f43f5e' : '#06b6d4';
            el.classList.add('show');
            clearTimeout(el._t);
            el._t = setTimeout(() => el.classList.remove('show'), 2800);
        }

        function esc(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        }

        function switchTab(name) {
            ['users', 'orders', 'menu', 'upi'].forEach(t => {
                document.getElementById(`tab-${t}`).classList.toggle('active', t === name);
                document.getElementById(`sec-${t}`).classList.toggle('hidden', t !== name);
            });
        }

        async function api(url, opts) {
            const r = await fetch(url, opts);
            if (r.status === 401 || r.status === 403) {
                location.href = 'login.php';
                return null;
            }
            return r.json();
        }

        async function init() {
            const me = await api('api/auth.php?action=me');
            if (!me || !me.success) return location.href = 'login.php';
            if (me.user.role !== 'admin') {
                toast('Admin access required', true);
                return location.href = 'login.php';
            }
            currentAdminId = me.user.user_id;
            document.getElementById('adminWho').textContent = `Signed in as ${me.user.name}`;
            await refreshAll();
            setInterval(() => { loadOverview(); loadOrders(); }, 5000);
        }

        async function refreshAll() {
            await Promise.all([loadOverview(), loadUsers(), loadOrders(), loadMenu(), loadUpiSettings()]);
        }

        async function loadUpiSettings() {
            const d = await api('api/admin.php?action=settings');
            if (!d || !d.success) return;
            document.getElementById('cfgUpiId').value = d.settings.upi_id || '';
            document.getElementById('cfgPayee').value = d.settings.payee_name || '';
        }

        document.getElementById('upiSettingsForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const d = await api('api/admin.php?action=update_settings', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    upi_id: document.getElementById('cfgUpiId').value.trim(),
                    payee_name: document.getElementById('cfgPayee').value.trim()
                })
            });
            if (d && d.success) toast('UPI settings saved!');
            else if (d) toast(d.error || 'Failed to save settings', true);
        });

        async function loadOverview() {
            const d = await api('api/admin.php?action=overview');
            if (!d || !d.success) return;
            const s = d.stats;
            document.getElementById('stats').innerHTML = `
                <div class="stat-card"><div class="stat-label">Total Revenue</div><div class="stat-value">₹${s.revenue.toFixed(2)}</div><div class="stat-sub">Excludes cancelled orders</div></div>
                <div class="stat-card"><div class="stat-label">Active Orders</div><div class="stat-value">${s.active_orders}</div><div class="stat-sub">${s.completed_orders} completed • ${s.cancelled_orders} cancelled</div></div>
                <div class="stat-card"><div class="stat-label">Total Users</div><div class="stat-value">${s.total_users}</div><div class="stat-sub">${s.students} students • ${s.college_staff || 0} college • ${s.staff} canteen • ${s.admins} admin</div></div>
                <div class="stat-card"><div class="stat-label">Menu Items</div><div class="stat-value">${s.total_items}</div><div class="stat-sub">${s.available_items} available now</div></div>
            `;
        }

        async function loadUsers() {
            const d = await api('api/admin.php?action=users');
            if (!d || !d.success) return;
            document.getElementById('usersBody').innerHTML = d.users.map(u => `
                <tr>
                    <td>#${u.user_id}</td>
                    <td><strong>${esc(u.name)}</strong>${u.user_id === currentAdminId ? ' <small style="color:var(--sub);">(you)</small>' : ''}</td>
                    <td>${esc(u.email)}</td>
                    <td><span class="badge role-${esc(u.role)}">${esc(u.role === 'college_staff' ? (u.designation || 'college staff') : u.role)}</span></td>
                    <td>
                        <select onchange="changeRole(${u.user_id}, this.value)" ${u.user_id === currentAdminId ? 'disabled' : ''}>
                            <option value="student" ${u.role === 'student' ? 'selected' : ''}>student</option>
                            <option value="college_staff" ${u.role === 'college_staff' ? 'selected' : ''}>college_staff</option>
                            <option value="staff" ${u.role === 'staff' ? 'selected' : ''}>staff</option>
                            <option value="admin" ${u.role === 'admin' ? 'selected' : ''}>admin</option>
                        </select>
                    </td>
                    <td class="actions">
                        <button class="btn-sm btn-warn" onclick="resetPass(${u.user_id}, '${esc(u.email)}')">Reset PW</button>
                        ${u.user_id !== currentAdminId ? `<button class="btn-sm btn-del" onclick="deleteUser(${u.user_id}, '${esc(u.name)}')">Delete</button>` : ''}
                    </td>
                </tr>
            `).join('');
        }

        async function loadOrders() {
            const d = await api('api/admin.php?action=orders');
            if (!d || !d.success) return;
            const statuses = ['Pending', 'In Preparation', 'Ready for Pickup', 'Completed', 'Cancelled'];
            document.getElementById('ordersBody').innerHTML = d.orders.map(o => `
                <tr>
                    <td><strong>#${o.token_number}</strong></td>
                    <td>${esc(o.student_name)}</td>
                    <td>${esc(o.item_summary || '—')}</td>
                    <td style="color:var(--cyan);font-weight:700;">₹${Number(o.total_amount).toFixed(2)}</td>
                    <td>
                        <span class="badge ${o.payment_status === 'Paid' ? 'role-student' : 'role-college_staff'}">${esc(o.payment_status === 'Paid' ? `Paid (${o.payment_method || 'UPI'})` : (o.payment_status || 'Unpaid'))}</span>
                        ${o.upi_ref ? `<div style="font-size:0.72rem;color:var(--sub);margin-top:2px;">Ref: ${esc(o.upi_ref)}</div>` : ''}
                    </td>
                    <td style="color:var(--sub);">${esc(o.order_time)}</td>
                    <td>
                        <select onchange="updateOrder(${o.order_id}, this.value)">
                            ${statuses.map(st => `<option value="${st}" ${o.status === st ? 'selected' : ''}>${st}</option>`).join('')}
                        </select>
                    </td>
                    <td><button class="btn-sm btn-del" onclick="deleteOrder(${o.order_id})">Delete</button></td>
                </tr>
            `).join('') || '<tr><td colspan="7" style="color:var(--sub);">No orders found.</td></tr>';
        }

        async function loadMenu() {
            const d = await api('api/menu_admin.php?action=list');
            if (!d || !d.success) return;
            const cats = ['Meals', 'Snacks', 'Beverages'];
            document.getElementById('menuBody').innerHTML = d.items.map(i => `
                <tr>
                    <td>#${i.item_id}</td>
                    <td><input id="mn-${i.item_id}" value="${esc(i.name)}" style="width:160px;"></td>
                    <td>
                        <select id="mc-${i.item_id}">
                            ${cats.map(c => `<option ${i.category === c ? 'selected' : ''}>${c}</option>`).join('')}
                        </select>
                    </td>
                    <td><input id="mp-${i.item_id}" type="number" step="0.01" min="1" value="${Number(i.price).toFixed(2)}" style="width:95px;"></td>
                    <td>
                        <button class="btn-sm ${i.is_available ? 'btn-green' : 'btn-warn'}" onclick="toggleItem(${i.item_id}, ${i.is_available ? 0 : 1})">
                            ${i.is_available ? 'Available' : 'Sold Out'}
                        </button>
                    </td>
                    <td class="actions">
                        <button class="btn-sm" onclick="saveItem(${i.item_id})">Save</button>
                        <button class="btn-sm btn-del" onclick="deleteItem(${i.item_id})">Delete</button>
                    </td>
                </tr>
            `).join('');
        }

        document.getElementById('createUserForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const d = await api('api/admin.php?action=create_user', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name: document.getElementById('uName').value.trim(),
                    email: document.getElementById('uEmail').value.trim(),
                    password: document.getElementById('uPass').value,
                    role: document.getElementById('uRole').value,
                    designation: document.getElementById('uRole').value === 'college_staff' ? document.getElementById('uDesig').value : null
                })
            });
            if (d && d.success) { e.target.reset(); toast(`Created ${d.user.name} (${d.user.role})`); loadUsers(); loadOverview(); }
            else if (d) toast(d.error || 'Failed to create user', true);
        });

        async function changeRole(userId, role) {
            const d = await api('api/admin.php?action=update_role', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, role })
            });
            if (d && d.success) { toast('Role updated'); loadUsers(); loadOverview(); }
            else { toast((d && d.error) || 'Failed to update role', true); loadUsers(); }
        }

        async function resetPass(userId, email) {
            const pw = prompt(`Enter new password for ${email} (min 4 characters):`);
            if (pw === null) return;
            const d = await api('api/admin.php?action=reset_password', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId, password: pw })
            });
            if (d && d.success) toast(`Password reset for ${email}`);
            else if (d) toast(d.error || 'Failed to reset password', true);
        }

        async function deleteUser(userId, name) {
            if (!confirm(`Delete user "${name}" and their orders?`)) return;
            const d = await api('api/admin.php?action=delete_user', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId })
            });
            if (d && d.success) { toast('User deleted'); refreshAll(); }
            else if (d) toast(d.error || 'Failed to delete user', true);
        }

        async function updateOrder(orderId, status) {
            const d = await api('api/admin.php?action=update_order', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: orderId, status })
            });
            if (d && d.success) { toast(`Order updated to ${status}`); loadOrders(); loadOverview(); }
            else if (d) toast(d.error || 'Failed to update order', true);
        }

        async function deleteOrder(orderId) {
            if (!confirm('Delete this order permanently?')) return;
            const d = await api('api/admin.php?action=delete_order', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: orderId })
            });
            if (d && d.success) { toast('Order deleted'); loadOrders(); loadOverview(); }
            else if (d) toast(d.error || 'Failed to delete order', true);
        }

        document.getElementById('addItemForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const d = await api('api/menu_admin.php?action=add', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name: document.getElementById('mName').value.trim(),
                    category: document.getElementById('mCat').value,
                    price: document.getElementById('mPrice').value
                })
            });
            if (d && d.success) { e.target.reset(); toast('Menu item added'); loadMenu(); loadOverview(); }
            else if (d) toast(d.error || 'Failed to add item', true);
        });

        async function saveItem(id) {
            const d = await api('api/admin.php?action=update_item', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    item_id: id,
                    name: document.getElementById(`mn-${id}`).value.trim(),
                    category: document.getElementById(`mc-${id}`).value,
                    price: document.getElementById(`mp-${id}`).value
                })
            });
            if (d && d.success) { toast('Menu item saved'); loadMenu(); loadOverview(); }
            else if (d) toast(d.error || 'Failed to save item', true);
        }

        async function toggleItem(id, av) {
            const d = await api('api/menu_admin.php?action=toggle', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ item_id: id, is_available: av })
            });
            if (d && d.success) { toast(av ? 'Marked available' : 'Marked sold out'); loadMenu(); loadOverview(); }
        }

        async function deleteItem(id) {
            if (!confirm('Delete this menu item?')) return;
            const d = await api('api/menu_admin.php?action=delete', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ item_id: id })
            });
            if (d && d.success) { toast('Menu item deleted'); loadMenu(); loadOverview(); }
        }

        async function logout() {
            await fetch('api/auth.php?action=logout', { method: 'POST' });
            location.href = 'login.php';
        }

        init();
    </script>
</body>
</html>

