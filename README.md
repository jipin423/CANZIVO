# CANZIVO — Zero-G College Canteen Portal

A real-time campus canteen ordering portal supporting **Students**, **College Staff** (Teacher, Principal, Director, Driver, Security), **Canteen Kitchen Staff**, and **Admins**, with **UPI** and **Cash at Canteen** payment modes.

## Features
- **Floating Zero-G Home Page** (`home.html`) with top-right Login button
- **Unified Login & Sign Up** (`index.html` / `/login.php`) with role-based routing
- **Student Portal** (`student_menu.php`) — live menu, cart, token tracking, UPI QR & Cash mode
- **College Staff Portal** (`college_staff.php`) — designation badges, priority orders, cabin/delivery notes, cancel pending orders, UPI QR & Cash mode
- **Kitchen Live Dashboard** (`kitchen_dashboard.php`) — order queue workflow (`Pending` → `In Preparation` → `Ready for Pickup` → `Completed`) + `Mark Cash Received`
- **Menu Admin** (`menu_admin.php`) — add, toggle availability, and delete menu items
- **Admin Command Center** (`admin_dashboard.php`) — revenue & order stats, user/role management, password resets, full order history, inline menu editing, and UPI merchant settings
- **Zero-dependency Node.js backend** (`server.js`) with local JSON persistence (auto-seeded to `data/db.json` on first run)
- **MySQL Schema** (`schema.sql`) included for reference / PHP+MySQL deployment

## Run Locally
Requires **Node.js** (no `npm install` needed):

```bash
node server.js
```

Open **http://localhost:3000** in your browser.

## Demo Accounts (Seeded Automatically)
| Role | Designation | Email | Password |
| :--- | :--- | :--- | :--- |
| Admin | System Admin | `admin@canzivo.com` | `admin123` |
| Canteen Staff | Kitchen | `staff@canzivo.com` | `hash123` |
| Student | Rahul Nair | `rahul@campus.edu` | `hash123` |
| Student | Aparna Das | `aparna@campus.edu` | `hash123` |
| College Staff | Teacher | `deepa.teacher@campus.edu` | `college123` |
| College Staff | Principal | `principal@campus.edu` | `college123` |
| College Staff | Director | `director@campus.edu` | `college123` |
| College Staff | Driver | `driver@campus.edu` | `college123` |
| College Staff | Security | `security@campus.edu` | `college123` |

