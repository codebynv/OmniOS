# OmniOS — Complete Project & Demo Guide

> **Project:** OmniOS — Business Operations Management Platform  
> **Developer:** Nirav Vala (B.Sc. IT, Semester III — Division D, Enrollment `25004500210223`)  
> **Demo Business Context:** *Sharma Office Supplies*, Ahmedabad, Gujarat (B2B Stationery & Workplace Supplies)

---

## 1. Project Overview

OmniOS unifies everyday small-business workflows—customer directories, commercial orders (`orders` + `order_items`), team tasks, staff accounts, sales tracking, analytics, notifications, and workspace settings—into a single React 19 single-page application powered by PHP REST endpoints and a MySQL database (`omnios`).

---

## 2. Problem & Solution

- **Problem:** Small businesses scatter customer contacts, task follow-ups, orders, and sales metrics across personal phones, messaging threads, and spreadsheets, leading to lost context and manual reporting delays.
- **Solution:** A centralized, multi-tenant web application where Team Members manage daily customer and order entry while Owners track tasks, staff, revenue, and operational health in real time.

---

## 3. Modules & Implemented Functionality

| Module | Route | Backend Endpoint | Persistence & Behavior |
|---|---|---|---|
| **Public Explainer** | `/` | None (static) | Product story, problem/solution flow, static preview dashboard, current stack & future scope. |
| **Login** | `/login` | `/api/auth/login.php`, `/api/auth/info.php` | Owner & Team Member sign-in backed by `users` + `businesses`. Optional dev-only autofill reads from local `client/.env.local`. |
| **Dashboard** | `/dashboard` | `/api/dashboard.php` | Role-aware KPIs, weekly sales chart, recent orders, activity feed, deterministic non-AI insights. |
| **Customers** | `/customers` | `/api/customers.php` | Server-side pagination & search, Indian mobile validation (`^[6-9][0-9]{9}$`), Team Member CRUD, Owner read-only. |
| **Orders** | `/orders` | `/api/orders.php` | Order ledger + line items (`orders`, `order_items`), transactional create/edit/delete, separate cancel (`Cancelled`), Owner read-only. |
| **Tasks** | `/tasks` | `/api/tasks.php` | 3-column Kanban board (`todo`, `in-progress`, `done`). Owner creates/assigns/edits/deletes; Team Member updates assigned task status. |
| **Team** | `/team` | `/api/team.php` | Owner-only staff directory, creation (`password_hash`), profile editing, and active/inactive toggling. |
| **Sales** | `/sales` | `/api/sales.php` | Owner-only FY (`Apr–Mar`) revenue analytics and recent invoices excluding cancelled orders. |
| **Analytics** | `/analytics` | `/api/analytics.php` | Deterministic MySQL operational benchmarks and status breakdowns across timeframes. |
| **Notifications** | `/notifications` | `/api/notifications.php` | User-scoped alerts synced with topbar bell badge; mark read/unread, mark all read, automated task/digest rules. |
| **Settings** | `/settings` | `/api/profile.php` | MySQL-backed profile, workspace name & automation rules (Owner), INR-only base currency, password changes. |

---

## 4. Role Permissions Summary

- **Owner (`role = 'owner'`):**
  - **Customers:** View and Search only (`403 Forbidden` on write requests).
  - **Orders:** View and Search only (`403 Forbidden` on write requests).
  - **Tasks:** Full create, assign, edit, status update, and delete permissions.
  - **Team & Sales:** Full Owner-only access (`403 Forbidden` for Team Members).
- **Team Member (`role = 'team_member'`):**
  - **Customers:** Full Create, Read, Search, Update, and Delete.
  - **Orders:** Create, Read, Search, Update status/details/items, Soft Cancel, and Permanent Delete.
  - **Tasks:** View assigned tasks only and update status (`todo` / `in-progress` / `done`).

---

## 5. Technology Stack & Architecture

- **Frontend:** React 19, JSX, JavaScript, HTML5, CSS3, React Router DOM v7, Vite 8.
- **Backend:** PHP 8 (`mysqli` prepared statements, transactions, `OMNIOS_SESSID` session cookies).
- **Database:** MySQL / MariaDB (`omnios`: `businesses`, `users`, `owners`, `customers`, `orders`, `order_items`, `tasks`, `notifications`).
- **Environment:** XAMPP (Apache + MySQL) locally; Vercel for public React SPA hosting (`client/`).

---

## 6. Local Installation & Verification

1. **Start XAMPP:** Start Apache (ports `80`/`443`) and MySQL (port `3306`).
2. **Prepare Database:**
   - Create `omnios` (`utf8mb4_unicode_ci`).
   - Execute `database/schema.sql`, `database/auth_schema.sql`, migrations `001`–`006`, and `database/seed_demo_data.sql` (or `database/setup.php` with `DEMO_OWNER1_PASS` and `DEMO_OWNER2_PASS` environment variables).
3. **Configure Local Env Files (Do NOT Commit):**
   - Copy `api/config/.env.example` to `api/config/.env` if overriding DB defaults.
   - Copy `client/.env.example` to `client/.env.local` for local-only demo login button autofill (`VITE_ENABLE_DEMO_AUTOFILL=true` and `VITE_DEMO_*_PASSWORD` values set locally).
4. **Run Frontend:**
   ```powershell
   cd C:\xampp\htdocs\OmniOS\client
   npm install
   npm run dev
   ```
5. **Lint & Build Checks:**
   ```powershell
   npm run lint
   npm run build
   ```

> **Security Reminder:** Never commit `.env`, `.env.local`, plaintext passwords, or `database/backups/` files to GitHub.

---

## 7. Current Limitations & Future Enhancements

### Current Limitations
- Public Vercel deployment (`https://omni-os-zeta.vercel.app/`) hosts only the React frontend; login and live MySQL workflows require a separately hosted PHP + MySQL backend or local XAMPP.
- Analytics and dashboard insights are deterministic SQL calculations rather than live AI/LLM outputs.
- Currency is standardized to INR (`₹`).

### Future Enhancements
1. AI-powered business summaries and natural-language SQL/business querying via an LLM abstraction layer.
2. Predictive sales and demand forecasting.
3. Automated external notifications (email/WhatsApp customer follow-ups).
4. Smart task prioritization and workload balancing.
5. Exportable PDF/CSV accounting and GST reports.
6. Cloud-hosted PHP + MySQL production deployment with global CSRF/rate-limit middleware enabled.
