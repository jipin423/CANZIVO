<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CANZIVO — Zero-G Menu Admin</title>
    <style>
        :root { --space: #060812; --glass: rgba(16, 22, 42, 0.74); --border: rgba(99, 102, 241, 0.28); --cyan: #06b6d4; --text: #f1f5f9; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', -apple-system, sans-serif; }
        body {
            background: var(--space);
            background-image:
                radial-gradient(circle at 20% 15%, rgba(168,85,247,0.16), transparent 40%),
                radial-gradient(circle at 80% 85%, rgba(6,182,212,0.14), transparent 45%);
            background-attachment: fixed; color: var(--text); padding: 26px; min-height: 100vh;
        }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 14px; margin-bottom: 24px; }
        h1 { background: linear-gradient(135deg,#38bdf8,#c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        a { color: #38bdf8; text-decoration: none; font-weight: 600; }
        .panel {
            background: var(--glass); border: 1px solid var(--border); border-radius: 18px;
            padding: 20px; margin-bottom: 22px; backdrop-filter: blur(14px);
            animation: zeroG 7s ease-in-out infinite alternate;
        }
        @keyframes zeroG { from { transform: translateY(0); } to { transform: translateY(-7px); } }
        form { display: flex; flex-wrap: wrap; gap: 10px; }
        input, select { flex: 1; min-width: 140px; padding: 11px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.12); background: rgba(6,8,18,0.75); color: #fff; }
        button { padding: 10px 14px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; color: #fff; background: linear-gradient(135deg,#0284c7,#7c3aed); }
        .row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .del { background: rgba(244,63,94,0.25); border: 1px solid rgba(244,63,94,0.45); color: #fda4af; margin-left: 6px; }
    </style>
</head>
<body>
    <header>
        <h1>CANZIVO — Menu Admin</h1>
        <a href="kitchen_dashboard.php">&larr; Back to Kitchen</a>
    </header>
    <div class="panel">
        <form id="addForm">
            <input id="iname" placeholder="Item name" required>
            <select id="icat"><option>Meals</option><option>Snacks</option><option>Beverages</option></select>
            <input id="iprice" type="number" step="0.01" placeholder="Price (₹)" required>
            <button>Add Item</button>
        </form>
    </div>
    <div class="panel" id="list"></div>
    <script>
        async function load() {
            const r = await fetch('api/menu_admin.php?action=list');
            if (r.status === 403) return location.href = 'login.php';
            const d = await r.json();
            document.getElementById('list').innerHTML = (d.items || []).map(i =>
                `<div class="row"><span><strong>${i.name}</strong> <small style="color:#94a3b8;">(${i.category})</small> — <span style="color:var(--cyan);">₹${Number(i.price).toFixed(2)}</span></span><div><button onclick="tog(${i.item_id},${i.is_available?0:1})">${i.is_available?'Mark Sold Out':'Set Available'}</button><button class="del" onclick="del(${i.item_id})">Delete</button></div></div>`
            ).join('');
        }
        document.getElementById('addForm').onsubmit = async (e) => {
            e.preventDefault();
            await fetch('api/menu_admin.php?action=add', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({name:iname.value,category:icat.value,price:iprice.value}) });
            e.target.reset(); load();
        };
        async function tog(id, av) { await fetch('api/menu_admin.php?action=toggle', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({item_id:id,is_available:av}) }); load(); }
        async function del(id) { await fetch('api/menu_admin.php?action=delete', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({item_id:id}) }); load(); }
        load();
    </script>
</body>
</html>

