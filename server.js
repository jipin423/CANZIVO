const http = require('http');
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const PORT = Number(process.env.PORT) || 3000;
const ROOT = __dirname;
const DATA_DIR = path.join(ROOT, 'data');
const DB_FILE = path.join(DATA_DIR, 'db.json');

const ALLOWED_STATUSES = ['Pending', 'In Preparation', 'Ready for Pickup', 'Completed', 'Cancelled'];
const ALLOWED_ROLES = ['student', 'staff', 'college_staff', 'admin'];
const ALLOWED_DESIGNATIONS = ['Teacher', 'Principal', 'Director', 'Driver', 'Security'];
const sessions = new Map();

function seedDatabase() {
    const now = Date.now();
    return {
        nextUserId: 4,
        nextItemId: 5,
        nextOrderId: 104,
        nextTokenNumber: 404,
        settings: {
            upi_id: 'canzivo@upi',
            payee_name: 'CANZIVO College Canteen'
        },
        users: [
            { user_id: 1, name: 'Rahul Nair', email: 'rahul@campus.edu', password_hash: 'hash123', role: 'student', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 2, name: 'Aparna Das', email: 'aparna@campus.edu', password_hash: 'hash123', role: 'student', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 3, name: 'Staff Kitchen', email: 'staff@canzivo.com', password_hash: 'hash123', role: 'staff', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 4, name: 'System Admin', email: 'admin@canzivo.com', password_hash: hashPassword('admin123'), role: 'admin', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 5, name: 'Prof. Deepa Nair', email: 'deepa.teacher@campus.edu', password_hash: hashPassword('college123'), role: 'college_staff', designation: 'Teacher', department: 'Computer Science', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 6, name: 'Dr. Kavitha Menon', email: 'principal@campus.edu', password_hash: hashPassword('college123'), role: 'college_staff', designation: 'Principal', department: 'Administration', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 7, name: 'Dr. Rajesh Varma', email: 'director@campus.edu', password_hash: hashPassword('college123'), role: 'college_staff', designation: 'Director', department: 'Management', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 8, name: 'Manoj Kumar', email: 'driver@campus.edu', password_hash: hashPassword('college123'), role: 'college_staff', designation: 'Driver', department: 'Transport', created_at: new Date(now - 3600_000).toISOString() },
            { user_id: 9, name: 'Ramesh Babu', email: 'security@campus.edu', password_hash: hashPassword('college123'), role: 'college_staff', designation: 'Security', department: 'Campus Security', created_at: new Date(now - 3600_000).toISOString() }
        ],
        menu_items: [
            { item_id: 1, name: 'Chicken Biryani', category: 'Meals', price: 140.00, is_available: 1 },
            { item_id: 2, name: 'Egg Puffs', category: 'Snacks', price: 20.00, is_available: 1 },
            { item_id: 3, name: 'Masala Dosa', category: 'Meals', price: 50.00, is_available: 1 },
            { item_id: 4, name: 'Cold Coffee', category: 'Beverages', price: 45.00, is_available: 1 }
        ],
        orders: [
            { order_id: 101, user_id: 1, token_number: 401, total_amount: 160.00, status: 'Pending', created_at: new Date(now - 12 * 60_000).toISOString() },
            { order_id: 102, user_id: 2, token_number: 402, total_amount: 50.00, status: 'In Preparation', created_at: new Date(now - 6 * 60_000).toISOString() },
            { order_id: 103, user_id: 1, token_number: 403, total_amount: 45.00, status: 'Ready for Pickup', created_at: new Date(now - 2 * 60_000).toISOString() }
        ],
        order_items: [
            { order_item_id: 1, order_id: 101, item_id: 1, quantity: 1, subtotal: 140.00 },
            { order_item_id: 2, order_id: 101, item_id: 2, quantity: 1, subtotal: 20.00 },
            { order_item_id: 3, order_id: 102, item_id: 3, quantity: 1, subtotal: 50.00 },
            { order_item_id: 4, order_id: 103, item_id: 4, quantity: 1, subtotal: 45.00 }
        ],
        nextOrderItemId: 5
    };
}

function loadDb() {
    if (!fs.existsSync(DATA_DIR)) fs.mkdirSync(DATA_DIR, { recursive: true });
    if (!fs.existsSync(DB_FILE)) {
        const seeded = seedDatabase();
        fs.writeFileSync(DB_FILE, JSON.stringify(seeded, null, 2));
        return seeded;
    }
    const db = JSON.parse(fs.readFileSync(DB_FILE, 'utf8'));
    if (!db.settings) {
        db.settings = { upi_id: 'canzivo@upi', payee_name: 'CANZIVO College Canteen' };
    }
    return db;
}

function saveDb(db) {
    fs.writeFileSync(DB_FILE, JSON.stringify(db, null, 2));
}

function hashPassword(pw) {
    const salt = crypto.randomBytes(8).toString('hex');
    const derived = crypto.scryptSync(pw, salt, 32).toString('hex');
    return `${salt}:${derived}`;
}

function verifyPassword(pw, stored) {
    if (stored === 'hash123') return pw === 'hash123';
    if (!stored || !stored.includes(':')) return pw === stored;
    const [salt, keyHex] = stored.split(':');
    const derived = crypto.scryptSync(pw, salt, 32);
    const key = Buffer.from(keyHex, 'hex');
    return key.length === derived.length && crypto.timingSafeEqual(key, derived);
}

function parseCookies(req) {
    const header = req.headers.cookie || '';
    const out = {};
    header.split(';').forEach(part => {
        const idx = part.indexOf('=');
        if (idx > -1) {
            out[part.slice(0, idx).trim()] = decodeURIComponent(part.slice(idx + 1).trim());
        }
    });
    return out;
}

function getSessionUser(req, db) {
    const cookies = parseCookies(req);
    const sid = cookies.canzivo_sid;
    if (!sid || !sessions.has(sid)) return null;
    const uid = sessions.get(sid);
    return db.users.find(u => u.user_id === uid) || null;
}

function publicUser(u) {
    return {
        user_id: u.user_id,
        name: u.name,
        email: u.email,
        role: u.role,
        designation: u.designation || null,
        department: u.department || null
    };
}

function sendJson(res, status, data, extraHeaders = {}) {
    res.writeHead(status, {
        'Content-Type': 'application/json; charset=utf-8',
        'Cache-Control': 'no-store',
        ...extraHeaders
    });
    res.end(JSON.stringify(data));
}

function readBody(req) {
    return new Promise((resolve, reject) => {
        let raw = '';
        req.on('data', chunk => {
            raw += chunk;
            if (raw.length > 1e6) {
                reject(new Error('Payload too large'));
                req.destroy();
            }
        });
        req.on('end', () => {
            if (!raw) return resolve({});
            try { resolve(JSON.parse(raw)); }
            catch { resolve({}); }
        });
        req.on('error', reject);
    });
}

function formatTime(iso) {
    const d = new Date(iso);
    return d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', hour12: true });
}

function buildItemSummary(orderId, db) {
    return db.order_items
        .filter(oi => oi.order_id === orderId)
        .map(oi => {
            const item = db.menu_items.find(m => m.item_id === oi.item_id);
            const name = item ? item.name : `Item #${oi.item_id}`;
            return `${name} x${oi.quantity}`;
        })
        .join(', ');
}

function serveHtml(res, filePath) {
    fs.readFile(filePath, (err, content) => {
        if (err) {
            res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
            return res.end('Not found');
        }
        res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
        res.end(content);
    });
}

const server = http.createServer(async (req, res) => {
    const url = new URL(req.url, `http://${req.headers.host || 'localhost'}`);
    const pathname = url.pathname;
    const action = url.searchParams.get('action') || '';
    const db = loadDb();

    try {
        // --- Page routes ---
        if (pathname === '/' || pathname === '/home.html') {
            return serveHtml(res, path.join(ROOT, 'home.html'));
        }
        if (pathname === '/index.html' || pathname === '/login.php') {
            return serveHtml(res, path.join(ROOT, 'index.html'));
        }
        if (pathname === '/student_menu.php') {
            return serveHtml(res, path.join(ROOT, 'student_menu.php'));
        }
        if (pathname === '/kitchen_dashboard.php') {
            return serveHtml(res, path.join(ROOT, 'kitchen_dashboard.php'));
        }
        if (pathname === '/menu_admin.php') {
            return serveHtml(res, path.join(ROOT, 'menu_admin.php'));
        }
        if (pathname === '/admin_dashboard.php') {
            return serveHtml(res, path.join(ROOT, 'admin_dashboard.php'));
        }
        if (pathname === '/college_staff.php') {
            return serveHtml(res, path.join(ROOT, 'college_staff.php'));
        }

        // --- Auth API ---
        if (pathname === '/api/auth.php') {
            if (action === 'login' && req.method === 'POST') {
                const body = await readBody(req);
                const email = String(body.email || '').trim().toLowerCase();
                const password = String(body.password || '');
                const user = db.users.find(u => u.email.toLowerCase() === email);
                if (!user || !verifyPassword(password, user.password_hash)) {
                    return sendJson(res, 401, { success: false, error: 'Invalid email or password' });
                }
                const sid = crypto.randomBytes(24).toString('hex');
                sessions.set(sid, user.user_id);
                return sendJson(
                    res,
                    200,
                    { success: true, user: publicUser(user) },
                    { 'Set-Cookie': `canzivo_sid=${sid}; HttpOnly; Path=/; SameSite=Lax` }
                );
            }

            if (action === 'signup' && req.method === 'POST') {
                const body = await readBody(req);
                const name = String(body.name || '').trim();
                const email = String(body.email || '').trim().toLowerCase();
                const password = String(body.password || '');
                const role = ['staff', 'college_staff'].includes(body.role) ? body.role : 'student';
                const designation = role === 'college_staff'
                    ? (ALLOWED_DESIGNATIONS.includes(body.designation) ? body.designation : 'Teacher')
                    : null;
                const department = role === 'college_staff' ? String(body.department || '').trim() || null : null;

                if (!name || !email || password.length < 4) {
                    return sendJson(res, 400, { success: false, error: 'Name, email, and password (min 4 chars) are required' });
                }
                if (db.users.some(u => u.email.toLowerCase() === email)) {
                    return sendJson(res, 409, { success: false, error: 'Email is already registered' });
                }
                const user = {
                    user_id: db.nextUserId++,
                    name,
                    email,
                    password_hash: hashPassword(password),
                    role,
                    designation,
                    department,
                    created_at: new Date().toISOString()
                };
                db.users.push(user);
                saveDb(db);
                const sid = crypto.randomBytes(24).toString('hex');
                sessions.set(sid, user.user_id);
                return sendJson(
                    res,
                    200,
                    { success: true, user: publicUser(user) },
                    { 'Set-Cookie': `canzivo_sid=${sid}; HttpOnly; Path=/; SameSite=Lax` }
                );
            }

            if (action === 'me') {
                const user = getSessionUser(req, db);
                if (!user) return sendJson(res, 401, { success: false, error: 'Not authenticated' });
                return sendJson(res, 200, { success: true, user: publicUser(user) });
            }

            if (action === 'logout' && req.method === 'POST') {
                const cookies = parseCookies(req);
                if (cookies.canzivo_sid) sessions.delete(cookies.canzivo_sid);
                return sendJson(
                    res,
                    200,
                    { success: true },
                    { 'Set-Cookie': 'canzivo_sid=; HttpOnly; Path=/; Max-Age=0; SameSite=Lax' }
                );
            }

            return sendJson(res, 400, { success: false, error: 'Unknown auth action' });
        }

        // --- Student Orders API ---
        if (pathname === '/api/student_orders.php') {
            const user = getSessionUser(req, db);
            if (!user) return sendJson(res, 401, { success: false, error: 'Please log in first' });

            if (action === 'menu') {
                const menu = db.menu_items.filter(m => Number(m.is_available) === 1);
                return sendJson(res, 200, { success: true, menu });
            }

            if (action === 'upi_config') {
                return sendJson(res, 200, {
                    success: true,
                    upi_id: db.settings.upi_id,
                    payee_name: db.settings.payee_name
                });
            }

            if (action === 'place_order' && req.method === 'POST') {
                const body = await readBody(req);
                const items = Array.isArray(body.items) ? body.items : [];
                if (!items.length) {
                    return sendJson(res, 400, { success: false, error: 'Cart is empty' });
                }

                let total = 0;
                const validated = [];
                for (const entry of items) {
                    const itemId = Number(entry.item_id);
                    const qty = Math.max(1, Math.floor(Number(entry.quantity) || 0));
                    const menuItem = db.menu_items.find(m => m.item_id === itemId && Number(m.is_available) === 1);
                    if (!menuItem) {
                        return sendJson(res, 400, { success: false, error: `Item #${itemId} is unavailable` });
                    }
                    const subtotal = Number((Number(menuItem.price) * qty).toFixed(2));
                    total += subtotal;
                    validated.push({ item_id: itemId, quantity: qty, subtotal });
                }

                const orderId = db.nextOrderId++;
                const tokenNumber = db.nextTokenNumber++;
                const order = {
                    order_id: orderId,
                    user_id: user.user_id,
                    token_number: tokenNumber,
                    total_amount: Number(total.toFixed(2)),
                    status: 'Pending',
                    payment_status: 'Unpaid',
                    payment_method: null,
                    upi_ref: null,
                    paid_at: null,
                    delivery_note: String(body.delivery_note || '').trim() || null,
                    priority: Boolean(body.priority && user.role === 'college_staff'),
                    created_at: new Date().toISOString()
                };
                db.orders.push(order);
                for (const v of validated) {
                    db.order_items.push({
                        order_item_id: db.nextOrderItemId++,
                        order_id: orderId,
                        ...v
                    });
                }
                saveDb(db);
                return sendJson(res, 200, {
                    success: true,
                    order_id: orderId,
                    token_number: tokenNumber,
                    total_amount: order.total_amount
                });
            }

            if (action === 'my_orders') {
                const orders = db.orders
                    .filter(o => o.user_id === user.user_id)
                    .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
                    .map(o => ({
                        order_id: o.order_id,
                        token_number: o.token_number,
                        total_amount: o.total_amount,
                        status: o.status,
                        payment_status: o.payment_status || 'Unpaid',
                        payment_method: o.payment_method || null,
                        upi_ref: o.upi_ref || null,
                        delivery_note: o.delivery_note || null,
                        priority: Boolean(o.priority),
                        order_time: formatTime(o.created_at),
                        created_at: o.created_at,
                        item_summary: buildItemSummary(o.order_id, db)
                    }));
                return sendJson(res, 200, { success: true, orders });
            }

            if (action === 'pay_upi' && req.method === 'POST') {
                const body = await readBody(req);
                const order = db.orders.find(o => o.order_id === Number(body.order_id) && o.user_id === user.user_id);
                if (!order) return sendJson(res, 404, { success: false, error: 'Order not found' });
                if (order.status === 'Cancelled') {
                    return sendJson(res, 400, { success: false, error: 'Cancelled orders cannot be paid' });
                }
                const upiRef = String(body.upi_ref || '').trim() || `UPI-${order.token_number}-${Date.now().toString().slice(-6)}`;
                order.payment_status = 'Paid';
                order.payment_method = 'UPI';
                order.upi_ref = upiRef;
                order.paid_at = new Date().toISOString();
                saveDb(db);
                return sendJson(res, 200, {
                    success: true,
                    order_id: order.order_id,
                    payment_status: order.payment_status,
                    upi_ref: order.upi_ref
                });
            }

            if (action === 'pay_cash' && req.method === 'POST') {
                const body = await readBody(req);
                const order = db.orders.find(o => o.order_id === Number(body.order_id) && o.user_id === user.user_id);
                if (!order) return sendJson(res, 404, { success: false, error: 'Order not found' });
                if (order.status === 'Cancelled') {
                    return sendJson(res, 400, { success: false, error: 'Cancelled orders cannot be updated' });
                }
                order.payment_status = 'Cash Pending';
                order.payment_method = 'Cash';
                saveDb(db);
                return sendJson(res, 200, {
                    success: true,
                    order_id: order.order_id,
                    payment_status: order.payment_status,
                    payment_method: order.payment_method
                });
            }

            if (action === 'cancel_order' && req.method === 'POST') {
                const body = await readBody(req);
                const order = db.orders.find(o => o.order_id === Number(body.order_id) && o.user_id === user.user_id);
                if (!order) return sendJson(res, 404, { success: false, error: 'Order not found' });
                if (order.status !== 'Pending') {
                    return sendJson(res, 400, { success: false, error: 'Only pending orders can be cancelled' });
                }
                order.status = 'Cancelled';
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            return sendJson(res, 400, { success: false, error: 'Unknown student_orders action' });
        }

        // --- Kitchen Orders API ---
        if (pathname === '/api/kitchen_orders.php') {
            const user = getSessionUser(req, db);
            if (!user || (user.role !== 'staff' && user.role !== 'admin')) {
                return sendJson(res, 403, { success: false, error: 'Staff access required' });
            }

            if (req.method === 'GET') {
                const orders = db.orders
                    .filter(o => o.status !== 'Completed' && o.status !== 'Cancelled')
                    .sort((a, b) => new Date(a.created_at) - new Date(b.created_at))
                    .map(o => {
                        const student = db.users.find(u => u.user_id === o.user_id);
                        return {
                            order_id: o.order_id,
                            token_number: o.token_number,
                            status: o.status,
                            total_amount: o.total_amount,
                            payment_status: o.payment_status || 'Unpaid',
                            payment_method: o.payment_method || null,
                            upi_ref: o.upi_ref || null,
                            student_name: student
                                ? (student.designation ? `${student.name} (${student.designation})` : student.name)
                                : 'Guest',
                            delivery_note: o.delivery_note || null,
                            priority: Boolean(o.priority),
                            order_time: formatTime(o.created_at),
                            item_summary: buildItemSummary(o.order_id, db)
                        };
                    });
                return sendJson(res, 200, { success: true, orders });
            }

            if (req.method === 'POST') {
                const body = await readBody(req);
                const orderId = Number(body.order_id);
                const order = db.orders.find(o => o.order_id === orderId);
                if (!order) return sendJson(res, 404, { success: false, error: 'Order not found' });
                if (body.mark_paid) {
                    order.payment_status = 'Paid';
                    order.payment_method = order.payment_method || 'Cash';
                    order.paid_at = new Date().toISOString();
                    saveDb(db);
                    return sendJson(res, 200, { success: true, payment_status: order.payment_status, payment_method: order.payment_method });
                }
                const status = String(body.status || '');
                if (!ALLOWED_STATUSES.includes(status)) {
                    return sendJson(res, 400, { success: false, error: 'Invalid status' });
                }
                order.status = status;
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            return sendJson(res, 405, { success: false, error: 'Method not allowed' });
        }

        // --- Menu Admin API ---
        if (pathname === '/api/menu_admin.php') {
            const user = getSessionUser(req, db);
            if (!user || (user.role !== 'staff' && user.role !== 'admin')) {
                return sendJson(res, 403, { success: false, error: 'Staff access required' });
            }

            if (action === 'list') {
                return sendJson(res, 200, { success: true, items: db.menu_items });
            }

            if (action === 'add' && req.method === 'POST') {
                const body = await readBody(req);
                const name = String(body.name || '').trim();
                const category = String(body.category || 'Meals').trim();
                const price = Number(body.price);
                if (!name || !Number.isFinite(price) || price <= 0) {
                    return sendJson(res, 400, { success: false, error: 'Valid name and price required' });
                }
                const item = {
                    item_id: db.nextItemId++,
                    name,
                    category,
                    price: Number(price.toFixed(2)),
                    is_available: 1
                };
                db.menu_items.push(item);
                saveDb(db);
                return sendJson(res, 200, { success: true, item });
            }

            if (action === 'toggle' && req.method === 'POST') {
                const body = await readBody(req);
                const item = db.menu_items.find(m => m.item_id === Number(body.item_id));
                if (!item) return sendJson(res, 404, { success: false, error: 'Item not found' });
                item.is_available = body.is_available ? 1 : 0;
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            if (action === 'delete' && req.method === 'POST') {
                const body = await readBody(req);
                const id = Number(body.item_id);
                db.menu_items = db.menu_items.filter(m => m.item_id !== id);
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            return sendJson(res, 400, { success: false, error: 'Unknown menu_admin action' });
        }

        // --- Full Admin Module API ---
        if (pathname === '/api/admin.php') {
            const user = getSessionUser(req, db);
            if (!user || user.role !== 'admin') {
                return sendJson(res, 403, { success: false, error: 'Admin access required' });
            }

            if (action === 'overview') {
                const revenue = db.orders
                    .filter(o => o.status !== 'Cancelled')
                    .reduce((sum, o) => sum + Number(o.total_amount || 0), 0);
                const activeOrders = db.orders.filter(o => o.status !== 'Completed' && o.status !== 'Cancelled').length;
                const completedOrders = db.orders.filter(o => o.status === 'Completed').length;
                const cancelledOrders = db.orders.filter(o => o.status === 'Cancelled').length;
                return sendJson(res, 200, {
                    success: true,
                    stats: {
                        revenue: Number(revenue.toFixed(2)),
                        total_orders: db.orders.length,
                        active_orders: activeOrders,
                        completed_orders: completedOrders,
                        cancelled_orders: cancelledOrders,
                        total_users: db.users.length,
                        students: db.users.filter(u => u.role === 'student').length,
                        staff: db.users.filter(u => u.role === 'staff').length,
                        college_staff: db.users.filter(u => u.role === 'college_staff').length,
                        admins: db.users.filter(u => u.role === 'admin').length,
                        total_items: db.menu_items.length,
                        available_items: db.menu_items.filter(m => Number(m.is_available) === 1).length
                    }
                });
            }

            if (action === 'users') {
                const users = db.users
                    .map(u => ({ ...publicUser(u), created_at: u.created_at }))
                    .sort((a, b) => a.user_id - b.user_id);
                return sendJson(res, 200, { success: true, users });
            }

            if (action === 'create_user' && req.method === 'POST') {
                const body = await readBody(req);
                const name = String(body.name || '').trim();
                const email = String(body.email || '').trim().toLowerCase();
                const password = String(body.password || '');
                const role = ALLOWED_ROLES.includes(body.role) ? body.role : 'student';
                const designation = role === 'college_staff'
                    ? (ALLOWED_DESIGNATIONS.includes(body.designation) ? body.designation : 'Teacher')
                    : null;
                const department = role === 'college_staff' ? String(body.department || '').trim() || null : null;
                if (!name || !email || password.length < 4) {
                    return sendJson(res, 400, { success: false, error: 'Name, email, and password (min 4 chars) required' });
                }
                if (db.users.some(u => u.email.toLowerCase() === email)) {
                    return sendJson(res, 409, { success: false, error: 'Email already exists' });
                }
                const created = {
                    user_id: db.nextUserId++,
                    name,
                    email,
                    password_hash: hashPassword(password),
                    role,
                    designation,
                    department,
                    created_at: new Date().toISOString()
                };
                db.users.push(created);
                saveDb(db);
                return sendJson(res, 200, { success: true, user: publicUser(created) });
            }

            if (action === 'update_role' && req.method === 'POST') {
                const body = await readBody(req);
                const targetId = Number(body.user_id);
                const role = String(body.role || '');
                if (!ALLOWED_ROLES.includes(role)) {
                    return sendJson(res, 400, { success: false, error: 'Invalid role' });
                }
                if (targetId === user.user_id && role !== 'admin') {
                    return sendJson(res, 400, { success: false, error: 'You cannot remove your own admin role' });
                }
                const target = db.users.find(u => u.user_id === targetId);
                if (!target) return sendJson(res, 404, { success: false, error: 'User not found' });
                target.role = role;
                if (role === 'college_staff') {
                    target.designation = ALLOWED_DESIGNATIONS.includes(body.designation) ? body.designation : (target.designation || 'Teacher');
                } else {
                    target.designation = null;
                }
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            if (action === 'reset_password' && req.method === 'POST') {
                const body = await readBody(req);
                const targetId = Number(body.user_id);
                const password = String(body.password || '');
                if (password.length < 4) {
                    return sendJson(res, 400, { success: false, error: 'Password must be at least 4 characters' });
                }
                const target = db.users.find(u => u.user_id === targetId);
                if (!target) return sendJson(res, 404, { success: false, error: 'User not found' });
                target.password_hash = hashPassword(password);
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            if (action === 'delete_user' && req.method === 'POST') {
                const body = await readBody(req);
                const targetId = Number(body.user_id);
                if (targetId === user.user_id) {
                    return sendJson(res, 400, { success: false, error: 'You cannot delete your own admin account' });
                }
                const exists = db.users.some(u => u.user_id === targetId);
                if (!exists) return sendJson(res, 404, { success: false, error: 'User not found' });
                db.users = db.users.filter(u => u.user_id !== targetId);
                const removedOrderIds = new Set(db.orders.filter(o => o.user_id === targetId).map(o => o.order_id));
                db.orders = db.orders.filter(o => o.user_id !== targetId);
                db.order_items = db.order_items.filter(oi => !removedOrderIds.has(oi.order_id));
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            if (action === 'orders') {
                const orders = db.orders
                    .slice()
                    .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
                    .map(o => {
                        const student = db.users.find(u => u.user_id === o.user_id);
                        return {
                            order_id: o.order_id,
                            token_number: o.token_number,
                            student_name: student ? student.name : 'Deleted User',
                            student_email: student ? student.email : '',
                            total_amount: Number(o.total_amount),
                            status: o.status,
                            payment_status: o.payment_status || 'Unpaid',
                            payment_method: o.payment_method || null,
                            upi_ref: o.upi_ref || null,
                            order_time: formatTime(o.created_at),
                            created_at: o.created_at,
                            item_summary: buildItemSummary(o.order_id, db)
                        };
                    });
                return sendJson(res, 200, { success: true, orders });
            }

            if (action === 'update_order' && req.method === 'POST') {
                const body = await readBody(req);
                const orderId = Number(body.order_id);
                const status = String(body.status || '');
                if (!ALLOWED_STATUSES.includes(status)) {
                    return sendJson(res, 400, { success: false, error: 'Invalid order status' });
                }
                const order = db.orders.find(o => o.order_id === orderId);
                if (!order) return sendJson(res, 404, { success: false, error: 'Order not found' });
                order.status = status;
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            if (action === 'delete_order' && req.method === 'POST') {
                const body = await readBody(req);
                const orderId = Number(body.order_id);
                db.orders = db.orders.filter(o => o.order_id !== orderId);
                db.order_items = db.order_items.filter(oi => oi.order_id !== orderId);
                saveDb(db);
                return sendJson(res, 200, { success: true });
            }

            if (action === 'update_item' && req.method === 'POST') {
                const body = await readBody(req);
                const item = db.menu_items.find(m => m.item_id === Number(body.item_id));
                if (!item) return sendJson(res, 404, { success: false, error: 'Menu item not found' });
                const name = String(body.name || item.name).trim();
                const category = String(body.category || item.category).trim();
                const price = Number(body.price);
                if (!name || !Number.isFinite(price) || price <= 0) {
                    return sendJson(res, 400, { success: false, error: 'Valid name and price required' });
                }
                item.name = name;
                item.category = category;
                item.price = Number(price.toFixed(2));
                if (typeof body.is_available !== 'undefined') {
                    item.is_available = body.is_available ? 1 : 0;
                }
                saveDb(db);
                return sendJson(res, 200, { success: true, item });
            }

            if (action === 'settings') {
                return sendJson(res, 200, { success: true, settings: db.settings });
            }

            if (action === 'update_settings' && req.method === 'POST') {
                const body = await readBody(req);
                const upiId = String(body.upi_id || '').trim();
                const payeeName = String(body.payee_name || '').trim();
                if (!upiId || !upiId.includes('@')) {
                    return sendJson(res, 400, { success: false, error: 'Enter a valid UPI ID (e.g. name@okaxis)' });
                }
                db.settings = {
                    upi_id: upiId,
                    payee_name: payeeName || 'CANZIVO College Canteen'
                };
                saveDb(db);
                return sendJson(res, 200, { success: true, settings: db.settings });
            }

            return sendJson(res, 400, { success: false, error: 'Unknown admin action' });
        }

        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Not found');
    } catch (err) {
        console.error(err);
        sendJson(res, 500, { success: false, error: 'Internal server error' });
    }
});

server.listen(PORT, '127.0.0.1', () => {
    console.log(`CANZIVO server running at http://localhost:${PORT}`);
});

