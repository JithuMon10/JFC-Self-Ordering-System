<h1 align="center">
  <img src="https://img.shields.io/badge/🍗-Jungle%20Fried%20Chicken-orange?style=for-the-badge" alt="JFC Badge" />
  <br/>
  <span style="display:inline-block;margin-top:12px;">Self-Ordering System</span>
</h1>

<p align="center">
  <img src="https://img.shields.io/badge/Status-Live%20%26%20Sizzling-ff7f50?style=flat-square&logo=firefox-browser&logoColor=white" alt="status" />
  <img src="https://img.shields.io/badge/Stack-HTML%20•%20Tailwind%20•%20PHP%20•%20MySQL-critical?style=flat-square&logo=stackshare&logoColor=white" alt="stack" />
  <img src="https://img.shields.io/badge/Made%20with-%F0%9F%92%95-ff69b4?style=flat-square" alt="love" />
</p>

<p align="center">
  <em>Colorful customer ordering + animated employee dashboard = a finger-lickin’ smooth restaurant flow.</em>
</p>

---

### ✨ Feature Fireworks
| Customers | Employees |
| --- | --- |
| 🧭 Sticky category tabs + smart search | 📊 Real-time stats (pending/completed/sales) |
| 🛒 Floating cart drawer & GST auto calc | 🧾 Animated order cards with urgency pulse |
| 💳 Payment selector (Cash/Card/UPI) | ✅ Mark-complete workflow + receipt modal |
| 🎉 Celebration modal after checkout | 🖨️ Thermal-style print-ready bills |

---

### 🎬 Animated Experience Preview
```
Landing Screen → Order Flow → Checkout Modal → 🎉 Confirmation
                     ↓
            Live Orders Feed → Action Buttons → Print Receipt
```

---

### 🚀 Quickstart (Local Playground)
```bash
# 1. Serve the project (ships with PHP dev server)
C:\xampp\php\php.exe -S localhost:8000

# 2. Open your favorite role
http://localhost:8000/           # Role selector
http://localhost:8000/order1.html # Customer self-ordering
http://localhost:8000/employee.html # Employee dashboard
```
> 💡 No DB? No problem. System gracefully falls back to `storage/orders.json`.

---

### 🧩 Tech Stack Highlights
- **Frontend**: Tailwind CSS, Lucide icons, tasteful animations, mobile-first layouts.
- **State**: Vanilla JS cart logic with toasts, modals, progress indicator.
- **Backend**: PHP 8 + PDO (MySQL ready) with JSON fallback for instant demos.
- **DX Perks**: Zero build tools, single command serve, printable receipts baked in.

---

### 🛠️ Developer Notes
1. **Environment**  
   - Copy `.env.example` (if added later) or set these vars before booting your server:  
     `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_PORT`  
   - Missing DB? The API writes/reads `storage/orders.json` transparently.
2. **API Surface**  
   - `POST /api/orders.php` → create order (auto order number + GST math).  
   - `GET /api/orders.php` → list orders (pending + completed).  
   - `PUT /api/orders.php` → mark order completed (payload: `{ id, status }`).  
3. **Printing Receipts**  
   - Click **Print Bill** on employee cards → opens 80mm formatted window → browser print dialog.

---

### 📸 Suggested Screens (drop shots into repo if available)
| Screen | Description |
| --- | --- |
| Role Selector | Minimal hero to choose between Customer / Employee. |
| Order Builder | Grid of cards, sticky tabs, animated cart drawer. |
| Checkout Modal | Form, summary panel, glowing CTA. |
| Employee Board | KPI row + auto-refreshing order cards. |

---

### 💬 Feedback & Contributions
- Found a bug? Open an issue with steps + screenshot/GIF.
- Want a new flavor (feature)? PRs welcome—keep the UI spicy and on-brand.
- Tag @JoelFriedChicken for showcase tweets! 🍗🔥

<p align="center">
  Built with crispy code, saucy UI, and infinite refills of creativity.<br/>
  <strong>Bon appétit!</strong>
</p>
