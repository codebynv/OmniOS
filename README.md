<!-- OmniOS README | Synchronized with the current implementation -->

<div align="center">

<img src="assets/omnios-architecture.svg" alt="OmniOS Architecture Banner" width="760" />

# OmniOS

### One workspace. Clearer operations. Better business decisions.

A full-stack **Business Operations Management Platform** designed for small and mid-sized businesses to unify customer records, order fulfillment, task management, team administration, sales tracking, and operational analytics in a single multi-tenant workspace.

<p>
  <a href="https://omni-os-zeta.vercel.app/"><strong>Live Frontend Demo</strong></a>
  &nbsp;·&nbsp;
  <a href="https://github.com/codebynv/OmniOS"><strong>GitHub Repository</strong></a>
  &nbsp;·&nbsp;
  <a href="docs/DEMO_GUIDE.md"><strong>Setup &amp; Demo Guide</strong></a>
</p>

<p>
  <img alt="React 19" src="https://img.shields.io/badge/Frontend-React%2019-61DAFB?logo=react&logoColor=20232A" />
  <img alt="Vite" src="https://img.shields.io/badge/Build-Vite%208-646CFF?logo=vite&logoColor=white" />
  <img alt="PHP" src="https://img.shields.io/badge/Backend-PHP%208-777BB4?logo=php&logoColor=white" />
  <img alt="MySQL" src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white" />
  <img alt="Vercel" src="https://img.shields.io/badge/Frontend%20Host-Vercel-000000?logo=vercel&logoColor=white" />
</p>

</div>

---

## 1. Introduction

**OmniOS** is a role-aware business operations platform built with a **React 19 + Vite** single-page application frontend, a **PHP REST API** backend, and a **MySQL** relational database running on **XAMPP** for local development.

The platform is modeled around an operational B2B business scenario (**Sharma Office Supplies**) and implements strict multi-tenant business isolation, server-side role-based access control (**Owner** and **Team Member**), transactional order persistence, Kanban task tracking, and live operational reporting.

> **Deployment Architecture Note:** The React frontend is publicly hosted on Vercel at **[https://omni-os-zeta.vercel.app/](https://omni-os-zeta.vercel.app/)**. Because Vercel does not execute this project's PHP runtime or host the local XAMPP MySQL server, the public Vercel URL serves the **frontend interface only** unless `VITE_API_BASE_URL` is pointed at a separately hosted PHP + MySQL backend. Full authentication, CRUD persistence, and analytics work out of the box in the local XAMPP environment.

---

## 2. Problem Statement

Small businesses frequently run daily operations across disconnected tools:

1. **Customer records** stored in physical registers or personal phones are difficult to search and easily lost when staff changes.
2. **Tasks and follow-ups** get buried in chat threads with no clear ownership, priority, or status visibility.
3. **Sales and commercial orders** live in ad-hoc spreadsheets with inconsistent totals and manual status tracking.
4. **Business reviews and reports** require manual aggregation across tools instead of being available on demand.

---

## 3. Proposed Solution

OmniOS consolidates core daily operations into one unified, role-aware web platform:

- **Capture:** Team members record customers and create orders with line items in structured forms backed by MySQL transactions.
- **Coordinate:** Owners create, prioritize, assign, and monitor team tasks across a Kanban workflow, while team members update progress on assigned tasks.
- **Monitor:** Owners view real-time revenue KPIs, fulfillment breakdowns, activity notifications, and non-AI deterministic operational insights derived directly from MySQL records.
- **Govern:** Role-based permissions separate administrative oversight (Owner) from day-to-day commercial entry (Team Member) at both the UI and PHP API layers.

---

## 4. Project Objectives

- Build a modular React 19 + React Router single-page application without relying on standalone multi-page HTML/JS templates.
- Implement secure session-based authentication (`OMNIOS_SESSID`) with bcrypt password hashing and strict role verification.
- Provide full MySQL persistence using parameterized prepared statements across customers, orders (`orders` + `order_items`), tasks, team accounts, notifications, and workspace settings.
- Enforce multi-tenant `business_id` data isolation across all SQL queries.
- Maintain clear separation between deterministic database calculations currently implemented and future AI/LLM automation capabilities.

---

## 5. Preview & Visual Assets

| Resource | Location / Link |
|---|---|
| **Live Frontend Deployment** | [https://omni-os-zeta.vercel.app/](https://omni-os-zeta.vercel.app/) |
| **GitHub Repository** | [https://github.com/codebynv/OmniOS](https://github.com/codebynv/OmniOS) |
| **System Architecture Visual** | [assets/omnios-architecture.svg](assets/omnios-architecture.svg) |
| **Documentation Directory** | [docs/](docs/) |
| **Original HTML Prototype Reference** | [frontend/](frontend/) *(preserved for design-system reference)* |

---

## 6. Implemented Modules

All authenticated workspace modules connect directly to PHP endpoints (`api/*.php`) and MySQL tables in local/hosted PHP+MySQL deployments. The public landing page includes a self-contained static interactive preview.

| Module | Route | Data Source | Implemented Capabilities |
|---|---|---|---|
| **Public Explainer** | `/` | Static React preview | Product overview, problem/solution sections, interactive preview table & chart, current stack vs. future scope. |
| **Authentication** | `/login` | MySQL `users`, `businesses` | Segmented Owner / Team Member login UI, real session verification, dynamic public business metadata (`/api/auth/info.php`), optional local-only `.env.local` dev autofill. |
| **Dashboard** | `/dashboard` | MySQL (`api/dashboard.php`) | Role-aware KPIs, weekly sales chart, latest orders preview, recent activity feed, and deterministic rule-based insights (non-AI). |
| **Customers** | `/customers` | MySQL `customers` | Paginated directory, live search, strict Indian 10-digit mobile validation (`^[6-9][0-9]{9}$`), duplicate-email checks, create/edit/delete for Team Members, read-only view for Owners. |
| **Orders** | `/orders` | MySQL `orders`, `order_items` | Multi-item commercial order ledger in INR (`₹`), status filtering (`Pending`, `Processing`, `Delivered`, `Cancelled`), transactional creation/updates/hard-deletion, separate soft cancellation, read-only view for Owners. |
| **Tasks** | `/tasks` | MySQL `tasks` | 3-column Kanban board (`To Do`, `In Progress`, `Done`) with drag-and-drop and button transitions; Owners create/edit/assign/delete; Team Members update status on their own assigned tasks. |
| **Team** | `/team` | MySQL `users` | Owner-only staff management: create Team Member accounts, edit details, reset passwords, and activate/deactivate access. |
| **Sales** | `/sales` | MySQL `orders` | Owner-only Indian financial year (`Apr–Mar`) revenue analytics, collected revenue, average order value, pending pipeline, and invoice table (excluding `Cancelled` orders). |
| **Analytics** | `/analytics` | MySQL `orders`, `tasks`, `customers` | Deterministic non-AI benchmarks with timeframe filtering (`all`, `30d`, `90d`, `year`): fulfillment rate, completion rate, status breakdown. |
| **Notifications** | `/notifications` | MySQL `notifications` | Shared context between topbar bell and notifications page, mark-read / toggle-read / mark-all-read, automated overdue-task and digest triggers. |
| **Settings** | `/settings` | MySQL `users`, `businesses` | Profile editing (name, email, department), workspace name & automation toggles (Owner), INR base currency display, and authenticated password updates. |

> **Honest Distinction (Implemented vs. Demo Seed Data):** The `omnios` database ships with fictional demonstration business data (*Sharma Office Supplies*, simulated orders, tasks, and B2B clients via `database/seed_demo_data.sql`) for evaluation and academic presentation. The public explainer (`/`) preview widget also uses static client-side preview arrays (`client/src/pages/Explainer.jsx`). All authenticated pages read and write real MySQL records when connected to the PHP backend.

---

## 7. Role-Based Permissions (Owner vs. Team Member)

Permissions are enforced **both** in the React UI and independently on the PHP backend (`api/*.php`):

| Module / Operation | Owner (`role = 'owner'`) | Team Member (`role = 'team_member'`) |
|---|---|---|
| **Customers** | View & Search only (`POST`/`PUT`/`DELETE` return HTTP `403`) | View, Search, Create, Edit & Delete |
| **Orders** | View & Search only (`POST`/`PUT`/`PATCH`/`DELETE` return HTTP `403`) | View, Search, Create, Update status/items, Cancel (`Cancelled`), Permanent Delete |
| **Tasks** | Full CRUD (Create, Assign, Edit, Update Status, Delete all business tasks) | View assigned tasks only; Update progress/status on assigned tasks (`POST`/`DELETE` return HTTP `403`) |
| **Team Management** | Full management (Create, Edit, Password Reset, Activate/Deactivate) | Blocked (HTTP `403` and Owner-only route guard) |
| **Sales** | Full financial analytics & invoice view | Blocked (HTTP `403` and Owner-only route guard) |
| **Analytics** | Business-wide revenue, fulfillment & team benchmarks | Personal task workload metrics only |
| **Settings** | Edit Owner profile, workspace name, automation toggles, password | Edit own profile & password only |

---

## 8. Technology Stack

| Layer | Technology | Purpose |
|---|---|---|
| **Frontend UI** | React 19, JSX, HTML5, CSS3 | Component-based SPA and responsive workspace styling |
| **Routing** | React Router DOM v7 | Client-side public, protected, and Owner-only routes |
| **Build & Lint Tooling** | Vite 8, Oxlint | Local dev server (`/api` proxy), linting, and production bundle |
| **Backend API** | PHP 8 (`mysqli`) | Session auth, validation, business logic, JSON REST endpoints |
| **Database** | MySQL / MariaDB (InnoDB) | Relational persistence with foreign keys and prepared statements |
| **Local Runtime** | XAMPP (Apache + MySQL) | Local Apache PHP server and MariaDB/MySQL engine |
| **Hosting & VCS** | Git, GitHub, Vercel | Source control (`main`) and live React frontend deployment |

---

## 9. System Architecture

```text
┌──────────────────────────────────────────────────────────────────────┐
│                     React 19 + Vite SPA (client/)                    │
│  Public Explainer (/) · Login (/login) · Protected Workspace (/...)  │
│        AuthContext · NotificationsContext · Centralized api.js       │
└──────────────────────────────────┬───────────────────────────────────┘
                                   │ HTTP / JSON (Credentials: include)
                                   │ Dev: Vite /api proxy → XAMPP Apache
                                   ▼
┌──────────────────────────────────────────────────────────────────────┐
│                       PHP REST API Layer (api/)                      │
│  Session Middleware (requireAuth / requireRole) · CSRF/CORS helpers  │
│  Server-Side Input Validation · Transactional Business Logic         │
└──────────────────────────────────┬───────────────────────────────────┘
                                   │ Parameterized Prepared Statements
                                   ▼
┌──────────────────────────────────────────────────────────────────────┐
│                      MySQL / MariaDB (omnios)                        │
│  businesses · users · owners · customers · orders · order_items      │
│  tasks · notifications                                               │
└──────────────────────────────────────────────────────────────────────┘
```

---

## 10. Frontend / Backend / Database Data Flow

1. **Authentication Check:** On app mount, `AuthContext` calls `GET /api/auth/me.php` with `credentials: 'include'`. PHP validates `OMNIOS_SESSID` and fetches the active user and `business_id` from `users JOIN businesses`.
2. **API Communication:** `client/src/services/api.js` issues JSON requests to `/api/...` (proxied to `http://127.0.0.1/OmniOS/api/...` by Vite locally, or prefixed by `VITE_API_BASE_URL` if configured in production).
3. **Database Transactions:** Multi-table operations—such as creating/updating/deleting orders (`orders` + `order_items`) or creating notifications alongside actions—execute inside `$conn->begin_transaction()` with commit/rollback guarantees.
4. **State Synchronization:** After mutations succeed, React components update state and re-sync dependent views (`NotificationsContext` refreshes unread badge counts).

---

## 11. Database Structure

The database `omnios` (`utf8mb4_unicode_ci`) consists of the following tables defined across `database/schema.sql`, `database/auth_schema.sql`, and `database/migrations/001`–`006`:

| Table | Purpose | Key Relationships |
|---|---|---|
| `businesses` | Multi-tenant workspace entities & JSON settings/rules | Referenced by `users`, `customers`, `orders`, `tasks`, `notifications` |
| `users` | Unified accounts (`owner`, `team_member`) with bcrypt hashes | `business_id → businesses.id`, `created_by → users.id` |
| `owners` | Legacy owner compatibility table synced on setup/profile updates | Mirrored with primary `users` owner accounts |
| `customers` | B2B client directory scoped per business | `business_id → businesses.id`, unique email per business |
| `orders` | Commercial order headers, status, totals, dates, creator | `business_id → businesses.id`, `customer_id → customers.id`, `created_by → users.id` |
| `order_items` | Line items belonging to each order | `order_id → orders.id` (`ON DELETE CASCADE`) |
| `tasks` | Kanban operational tasks with start/due dates and priority | `business_id → businesses.id`, `assigned_to → users.id`, `created_by → users.id` |
| `notifications` | Business-scoped alerts and read timestamps | `business_id → businesses.id`, `user_id → users.id` |

---

## 12. Authentication & Security

- **Password Storage:** Passwords are hashed exclusively with PHP `password_hash(..., PASSWORD_DEFAULT)` (bcrypt) and verified via `password_verify()`. Plaintext passwords and hashes are never returned in API JSON responses.
- **Session Hardening:** Uses `OMNIOS_SESSID` with `HttpOnly`, `use_only_cookies=1`, `use_strict_mode=1`, `SameSite=Lax`, `session_regenerate_id(true)` on login, and `Secure` flag under HTTPS / trusted reverse proxies.
- **SQL Injection Defense:** Queries use MySQLi prepared statements (`prepare()` / `bind_param()`).
- **Authorization & Isolation:** Every protected endpoint enforces `requireAuth($conn)`, checks `role` explicitly, and scopes reads/writes to `$currentUser['business_id']`.
- **Additional Hardening Helpers:** Includes `api/config/cors.php`, `api/config/csrf.php`, `api/config/logging.php`, and `api/config/ratelimit.php` alongside `db.php` and `session.php`.
- **Security Note on Repository History:** Earlier student commits in repository history contained local XAMPP development defaults and sample demo credentials intended strictly for `.local` offline testing. All hardcoded fallback passwords have been removed from active application source code, and production deployments must configure unique secrets via environment variables and rotate any credentials before public exposure.

---

## 13. API Structure & CRUD Operations

| Endpoint | Methods | Access | Purpose |
|---|---|---|---|
| `/api/health.php` | `GET` | Public | Verifies database connectivity & `customers` table readiness |
| `/api/auth/info.php` | `GET` | Public | Returns non-sensitive business/demo account names & emails |
| `/api/auth/login.php` | `POST` | Public | Authenticates email + password and initializes `OMNIOS_SESSID` |
| `/api/auth/me.php` | `GET` | Authenticated | Returns active session user & business profile |
| `/api/auth/logout.php` | `POST` | Authenticated | Clears session data and cookie |
| `/api/dashboard.php` | `GET` | Both roles | Returns role-scoped KPIs, charts, orders & insights |
| `/api/customers.php` | `GET`, `POST`, `PUT`, `DELETE` | Read: Both; Write: Team Member | Paginated search & full customer CRUD |
| `/api/orders.php` | `GET`, `POST`, `PUT`, `PATCH`, `DELETE` | Read: Both; Write: Team Member | Order & line-item CRUD, soft cancel vs. `?hard=true` delete |
| `/api/tasks.php` | `GET`, `POST`, `PUT`, `PATCH`, `DELETE` | Owner: Full; Team: Read & status | Kanban task workflow & notifications |
| `/api/team.php` | `GET`, `POST`, `PUT`, `PATCH` | Owner only | Staff account provisioning, edits & status toggling |
| `/api/sales.php` | `GET` | Owner only | Indian FY revenue aggregations & recent invoices |
| `/api/analytics.php` | `GET` | Both roles | Timeframe-filtered deterministic operational metrics |
| `/api/notifications.php` | `GET`, `PATCH` | Both roles | User-scoped alerts, unread counts & mark-read actions |
| `/api/profile.php` | `GET`, `PUT`, `PATCH`, `POST` | Both roles | Profile/workspace updates & current-password-verified changes |

---

## 14. Local Installation & Setup

### Prerequisites
- **XAMPP** (Apache + PHP 8.x + MySQL/MariaDB)
- **Node.js** (v18+ recommended) and **npm**
- **Git**

### Step 1 — Clone into XAMPP `htdocs`
```bash
cd C:\xampp\htdocs
git clone https://github.com/codebynv/OmniOS.git
cd OmniOS
```

### Step 2 — Start XAMPP & Import Database
1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and create the database:
   ```sql
   CREATE DATABASE IF NOT EXISTS `omnios` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Run the SQL schema and migrations in order inside `omnios`:
   - `database/schema.sql`
   - `database/auth_schema.sql`
   - `database/migrations/001_create_users_table.sql` through `006_add_start_date_to_tasks.sql`
   - `database/seed_demo_data.sql` *(optional fictional Sharma Office Supplies demo dataset; configure your own user passwords via `password_hash()` or `database/setup.php`)*

### Step 3 — Configure Environment Files
- Copy `api/config/.env.example` to `api/config/.env` (optional for local XAMPP since `db.php` uses local XAMPP defaults when `APP_ENV != production`).
- Copy `client/.env.example` to `client/.env.local` if you want to enable local demo autofill pills during offline presentations.

### Step 4 — Install & Run the React Frontend
```bash
cd client
npm install
npm run dev
```
Open **`http://localhost:5173`** in your browser. Vite proxies `/api/*` requests directly to `http://127.0.0.1/OmniOS/api/*`.

---

## 15. XAMPP Configuration Notes

- **Apache Port:** `80` / `443` serving `C:\xampp\htdocs\OmniOS`.
- **MySQL Port:** `3306` (`127.0.0.1`, database `omnios`).
- **Vite Proxy:** Configured in `client/vite.config.js` so local React development communicates cleanly with XAMPP Apache while preserving `OMNIOS_SESSID` session cookies.

---

## 16. Environment Variables

Example configuration templates are provided without real secrets:
- Root reference: [`.env.example`](.env.example)
- Backend reference: [`api/config/.env.example`](api/config/.env.example)
- Frontend reference: [`client/.env.example`](client/.env.example)

Key variables:
- **Backend (`api/config/.env`):** `APP_ENV`, `APP_DEBUG`, `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`, `CORS_ALLOWED_ORIGINS`, `TRUSTED_PROXY`.
- **Frontend (`client/.env.local`):** `VITE_API_BASE_URL` (leave empty locally; set only when connecting to a hosted PHP API), `VITE_ENABLE_DEMO_AUTOFILL` (`false` by default).

---

## 17. Live Deployment & Repository Links

- **GitHub Repository:** [https://github.com/codebynv/OmniOS](https://github.com/codebynv/OmniOS) (`main` branch)
- **Vercel Live Frontend:** [https://omni-os-zeta.vercel.app/](https://omni-os-zeta.vercel.app/)
- **SPA Routing:** Configured in [`client/vercel.json`](client/vercel.json) so direct browser refreshes on React Router paths (`/login`, `/dashboard`, `/customers`, `/orders`, `/tasks`, `/team`, `/sales`, `/analytics`, `/notifications`, `/settings`) serve `index.html` without intercepting `/api/*`.

---

## 18. Current Limitations

- **Frontend-Only Public Deployment:** Vercel hosts the React + Vite frontend (`client/`). Because PHP and MySQL run locally on XAMPP and are not deployed to a public cloud host, authentication and database-backed pages on the public Vercel URL require connecting `VITE_API_BASE_URL` to a separately hosted PHP + MySQL server.
- **No Live AI / LLM Execution:** Dashboard and analytics insights are deterministic rule-based SQL calculations; no LLM API calls are active yet.
- **Single Currency:** Operations and reporting are standardized exclusively to Indian Rupees (`INR` / `₹`).
- **Demo Business Dataset:** Seeded records represent a fictional business scenario for academic demonstration.

---

## 19. Future Scope

Planned enhancements clearly separated from the current completed implementation:

1. **AI-Powered Business Insights & Summaries:** Automated natural-language executive summaries across weekly/monthly business activity.
2. **LLM Integration for Natural-Language Business Queries:** Conversational querying over structured customer, order, and task records.
3. **Automated Customer Follow-Ups & Reminders:** Event-driven follow-up reminders via email or messaging integrations.
4. **Predictive Sales Analytics & Forecasting:** Time-series demand and revenue forecasting built on historical order records.
5. **Advanced Workflow Automation:** Configurable trigger-action rules across orders, inventory alerts, and task assignments.
6. **Smart Task Prioritization:** Workload-aware priority scoring for team task distribution.
7. **Enhanced Reporting & Export Functionality:** PDF and CSV invoice/analytics exports for accounting reviews.
8. **External Business Software Integrations:** Payment gateways, GST invoicing, and accounting tool webhooks.
9. **Cloud-Hosted PHP API & MySQL Database:** Managed cloud deployment for the backend API and database alongside the Vercel frontend.
10. **Production Infrastructure Hardening:** Strict HTTPS CORS policies, global CSRF middleware enforcement, audit trails, and automated backups.

---

## 20. Developer / Student Information

| Field | Details |
|---|---|
| **Student / Developer** | Nirav Vala |
| **Programme** | B.Sc. Information Technology |
| **Semester / Division** | Semester III / Division D |
| **Enrollment Number** | 25004500210223 |

---

## 21. Conclusion

OmniOS demonstrates a complete, structured transition from scattered manual spreadsheets to an integrated React + PHP + MySQL business workspace. With multi-tenant data isolation, enforced Owner and Team Member permissions, transactional order and customer workflows, Kanban task tracking, and live financial reporting, the platform establishes a clean operational foundation ready for academic demonstration and future cloud/AI expansion.

## Local environment checklist

Before running the application locally, verify the frontend and backend configuration separately:

- Create the PHP backend environment file from `.env.example` and configure the MySQL connection.
- Create the frontend environment file only for frontend-specific settings; keep `VITE_` variables free of private credentials because they are exposed to the browser.
- Start the PHP API and React/Vite client using the repository's setup instructions.
- Confirm the configured CORS origin matches the actual frontend origin.
- Test one read flow and one write flow against the local database before evaluating the UI as fully connected.

Never commit real `.env` files, passwords, or database credentials.

## Backend and frontend verification

Test the React interface and PHP API as separate runtime components, then verify the integration between them. Confirm that the API uses the intended MySQL database, that CORS allows only the expected frontend origins, and that write operations return clear validation errors. The public frontend deployment should not be described as a fully working backend deployment unless the PHP API and database are also hosted and connected.

## Tenant isolation and transactional workflow review

For features that read or modify business records, verify tenant boundaries and multi-step consistency:

- Scope every tenant-owned query by the authenticated tenant context, not by a client-supplied tenant identifier alone.
- Apply the same ownership checks to detail, update, delete, export, and nested-resource endpoints.
- Keep related order, customer, inventory, and financial updates inside a database transaction when partial completion would leave inconsistent records.
- Validate status transitions on the server even when the UI hides unavailable actions.
- Add regression coverage for cross-tenant access attempts and failed mid-workflow writes.

Treat frontend visibility as a usability feature, not as an authorization boundary.

## Financial summary reconciliation

For changes to orders, payments, or dashboard totals, verify that displayed figures can be traced to persisted records:

- Define whether each amount is gross, net, paid, pending, or outstanding.
- Apply one consistent rounding rule at the storage and presentation boundaries.
- Recalculate summaries after create, update, cancellation, and deletion flows.
- Check empty datasets and partially paid records without treating missing values as zero by accident.
- Compare dashboard totals with a direct database query using the same filters and date range.

## Financial record audit trail

For every financial adjustment, retain the reason, affected record, amount, and resulting balance. Verify that summaries can be traced back to their underlying entries and that rounding or date filters do not create unexplained differences.

## API authorization regression checks

For each protected endpoint, test an authenticated owner, a different tenant, and an unauthenticated request. Apply the same authorization rule to list, detail, update, delete, and export paths, and verify failures do not mutate stored records.

## Inventory movement consistency

Trace an inventory movement from its source record to the updated stock balance. Check that failed or cancelled operations do not leave partial quantity changes and that repeated submissions cannot apply the same movement twice.

## Role and permission matrix review

Map each operational role to the actions it is allowed to perform:

- List the resources each role can view, create, update, delete, and export.
- Check that privileged actions are enforced by the server, not only hidden in the interface.
- Verify that changing a user's role takes effect on subsequent requests.
- Confirm that users cannot access records outside their authorized business workspace.
- Keep permission failures explicit and avoid returning sensitive record details.
- Revisit the matrix whenever a new module or action is introduced.

## Audit history and change attribution

Important operational changes should be explainable after the fact:

- Identify which actions require an audit entry, such as status, ownership, or financial changes.
- Record the actor, affected record, action, and timestamp.
- Preserve enough before-and-after context to explain the change.
- Avoid allowing ordinary users to rewrite or erase audit history.
- Ensure audit records respect tenant boundaries and role permissions.
- Keep audit details readable without exposing unrelated sensitive fields.


## Pagination and Stable Sorting

Use bounded page sizes and deterministic sorting for list endpoints. Include a unique tie-breaker such as the record ID so records do not jump between pages when primary sort values match. Validate page and limit inputs, and keep filter and sort parameters consistent across navigation.


## Soft Deletion and Record Lifecycle

If records need to be recoverable, represent deletion as an explicit lifecycle state rather than immediately removing the data. Exclude inactive records from normal lists and totals, restrict restore actions to authorized users, and preserve who performed the action and when. Ensure unique constraints and references behave correctly for archived records.


## Role-Based Data Filtering

Apply authorization rules before returning records to a dashboard or list endpoint. Filter data using the authenticated user's role and permitted organizational scope, and do not rely on the frontend to hide unauthorized rows. Test list, search, detail, and export paths with users from different roles.


## Server-Side Input Validation

Validate incoming data at the API boundary even when the frontend already performs form checks. Enforce required fields, types, allowed values, length limits, and business rules before writing to the database. Return consistent field-level errors without exposing internal stack traces or sensitive implementation details.


## CSV Export Correctness

Make exported CSV columns and ordering consistent with the visible report and its documented schema. Escape delimiters, quotes, and line breaks correctly, handle empty values deliberately, and apply the same authorization and filtering rules as the source view. Test exports with Unicode text and values containing commas or quotation marks.


## CSV Export Correctness

Make exported CSV columns and ordering consistent with the visible report and its documented schema. Escape delimiters, quotes, and line breaks correctly, handle empty values deliberately, and apply the same authorization and filtering rules as the source view. Test exports with Unicode text and values containing commas or quotation marks.


## Status Transition Validation

Define allowed status transitions for each operational record and validate them on the server. Reject transitions that skip required approvals or attempt to move a closed record back into an invalid state. Record the previous and new status with the actor and timestamp so the lifecycle remains auditable.


## Bulk Action Safeguards

For bulk updates, show the number and scope of affected records before execution and validate permissions for every selected item. Handle partial failures explicitly, report which records succeeded or failed, and avoid presenting a mixed outcome as a complete success. Keep bulk operations bounded and auditable.
