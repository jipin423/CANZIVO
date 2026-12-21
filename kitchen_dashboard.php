<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CANZIVO — Zero-G Kitchen Live</title>
    <style>
        :root {
            --space: #060812;
            --glass: rgba(16, 22, 42, 0.72);
            --border: rgba(99, 102, 241, 0.28);
            --cyan: #06b6d4;
            --amber: #f59e0b;
            --emerald: #10b981;
            --text: #f1f5f9;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', -apple-system, sans-serif; }
        body {
            background: var(--space);
            background-image:
                radial-gradient(circle at 15% 20%, rgba(168,85,247,0.16), transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(6,182,212,0.14), transparent 45%);
            background-attachment: fixed; color: var(--text); padding: 26px; min-height: 100vh;
        }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 16px; margin-bottom: 28px; }
        h1 { display: flex; align-items: center; gap: 10px; background: linear-gradient(135deg,#38bdf8,#c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .orb { width: 12px; height: 12px; border-radius: 50%; background: var(--cyan); box-shadow: 0 0 12px var(--cyan); }
        a { color: #38bdf8; text-decoration: none; margin-right: 14px; font-weight: 600; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px,1fr)); gap: 26px; }
        .card {
            background: var(--glass); border: 1px solid var(--border); border-radius: 18px; padding: 20px;
            backdrop-filter: blur(14px); box-shadow: 0 12px 30px rgba(0,0,0,0.55); transition: transform 0.35s ease, box-shadow 0.35s ease;
        }
        .card.f1 { animation: zeroG 6s ease-in-out infinite alternate; }
        .card.f2 { animation: zeroG 7.2s ease-in-out 1s infinite alternate; }
        .card.f3 { animation: zeroG 5.6s ease-in-out 1.8s infinite alternate; }
        @keyframes zeroG { from { transform: translateY(0) rotate(0deg); } to { transform: translateY(-15px) rotate(-0.4deg); } }
        .card:hover { transform: translateY(-18px) scale(1.02) !important; box-shadow: 0 20px 40px rgba(168,85,247,0.3); }
        .drift-out { animation: driftOut 0.55s ease forwards !important; }
        @keyframes driftOut { to { opacity: 0; transform: translateY(-65px) scale(0.9); filter: blur(6px); } }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .token { font-size: 1.45rem; font-weight: 800; text-shadow: 0 0 12px rgba(56,189,248,0.6); }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; }
        .Pending { background: rgba(245,158,11,0.18); color: var(--amber); border: 1px solid rgba(245,158,11,0.4); }
        .In-Preparation { background: rgba(6,182,212,0.18); color: var(--cyan); border: 1px solid rgba(6,182,212,0.4); }
        .Ready-for-Pickup { background: rgba(16,185,129,0.18); color: var(--emerald); border: 1px solid rgba(16,185,129,0.4); }
        button { width: 100%; padding: 11px; margin-top: 14px; border: none; border-radius: 10px; cursor: pointer; font-weight: 700; color: #fff; background: linear-gradient(135deg,#0284c7,#2563eb); }
        .btn-ready { background: linear-gradient(135deg,#059669,#10b981); }
        .btn-done { background: linear-gradient(135deg,#7c3aed,#9333ea); }
        .btn-out { width: auto; margin: 0; padding: 8px 12px; background: rgba(244,63,94,0.2); border: 1px solid rgba(244,63,94,0.45); color: #fda4af; }
    </style>
</head>
<body>
    <header>
        <h1><span class="orb"></span> CANZIVO — Kitchen Live</h1>
        <div>
            <a href="menu_admin.php">Manage Menu</a>
            <button class="btn-out" onclick="logout()">Logout</button>
        </div>
    </header>
    <div id="grid" class="grid"></div>
    <script>
        async function load() {
            const d = await (await fetch('api/kitchen_orders.php')).json();
            document.getElementById('grid').innerHTML = (d.orders || []).map((o, i) => {
                const cls = `f${(i % 3) + 1}`;
                const sCls = o.status.replace(/\s+/g, '-');
                let btn = o.status === 'Pending'
                    ? `<button onclick="upd(${o.order_id},'In Preparation')">Initiate Prep</button>`
                    : o.status === 'In Preparation'
                    ? `<button class="btn-ready" onclick="upd(${o.order_id},'Ready for Pickup')">Launch for Pickup</button>`
                    : `<button class="btn-done" onclick="done(${o.order_id})">Fulfill & Clear</button>`;
                const prio = o.priority ? ` <span class="badge" style="background:rgba(245,158,11,0.25);color:#fcd34d;border:1px solid rgba(245,158,11,0.5);">PRIORITY</span>` : '';
                const pay = o.payment_status === 'Paid'
                    ? `<span class="badge" style="background:rgba(16,185,129,0.2);color:#6ee7b7;border:1px solid rgba(16,185,129,0.45);margin-left:6px;">PAID • ${o.payment_method || 'UPI'}</span>`
                    : o.payment_method === 'Cash'
                    ? `<span class="badge" style="background:rgba(245,158,11,0.22);color:#fde68a;border:1px solid rgba(245,158,11,0.5);margin-left:6px;">CASH • COLLECT ₹${Number(o.total_amount || 0).toFixed(2)}</span>`
                    : `<span class="badge" style="background:rgba(245,158,11,0.16);color:#fde68a;border:1px solid rgba(245,158,11,0.4);margin-left:6px;">UNPAID</span>`;
                const cashBtn = (o.payment_method === 'Cash' && o.payment_status !== 'Paid')
                    ? `<button style="margin-top:10px;background:rgba(245,158,11,0.22);border:1px solid rgba(245,158,11,0.5);color:#fde68a;" onclick="markCashPaid(${o.order_id})">Mark Cash Received</button>`
                    : '';
                const note = o.delivery_note ? `<div style="margin-top:6px;font-size:0.82rem;color:#67e8f9;">Deliver to: ${o.delivery_note}</div>` : '';
                return `<div class="card ${cls}" id="c-${o.order_id}"><div class="top"><span class="token">#${o.token_number}${prio}</span><span class="badge ${sCls}">${o.status}</span></div><small style="color:#94a3b8;">${o.student_name || 'Guest'} • ${o.order_time}</small>${pay}<p style="margin-top:10px;font-weight:500;">${o.item_summary || ''}</p>${note}${cashBtn}${btn}</div>`;
            }).join('') || '<p style="color:#64748b;">Zero orders in orbit.</p>';
        }
        async function upd(id, status) {
            await fetch('api/kitchen_orders.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({order_id:id, status}) });
            load();
        }
        async function markCashPaid(id) {
            await fetch('api/kitchen_orders.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({order_id:id, mark_paid:true}) });
            load();
        }
        function done(id) {
            const el = document.getElementById(`c-${id}`);
            if (el) el.classList.add('drift-out');
            setTimeout(() => upd(id, 'Completed'), 500);
        }
        async function logout() { await fetch('api/auth.php?action=logout', {method:'POST'}); location.href='login.php'; }
        load(); setInterval(load, 4000);
    </script>
</body>
</html>

