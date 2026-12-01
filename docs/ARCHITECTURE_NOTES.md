# OmniOS Architecture Notes

## Implemented Logical Layers

```text
React 19 + Vite SPA (client/)
        │  HTTP / JSON (credentials: include)
        ▼
PHP REST API Layer (api/)
        │  MySQLi Prepared Statements & Transactions
        ▼
MySQL / MariaDB (omnios database)
```

## Responsibilities

### Frontend (`client/`)
- Built with React 19 (JSX), Vite 8, CSS3 custom properties, and React Router DOM v7.
- Manages client-side routing (`/`, `/login`, `/dashboard`, `/customers`, `/orders`, `/tasks`, `/team`, `/sales`, `/analytics`, `/notifications`, `/settings`), form validation, loading/error states, and shared `AuthContext` + `NotificationsContext`.
- Proxies `/api/*` to XAMPP Apache during Vite development and supports `VITE_API_BASE_URL` for separated production hosting.

### Backend (`api/`)
- Implements session-based authentication (`OMNIOS_SESSID`), bcrypt password verification (`password_verify()`), and centralized authorization middleware (`requireAuth()`, `requireRole()`).
- Enforces `business_id` multi-tenant isolation, server-side input validation, and database transactions for multi-table writes (`orders` + `order_items`, profile updates, notifications).

### Data (`database/`)
- MySQL InnoDB schema across `businesses`, `users`, `owners`, `customers`, `orders`, `order_items`, `tasks`, and `notifications`.
- Maintained through sequential SQL migrations (`database/migrations/001`–`006`).

## Future Architecture Extensions (Not Yet Implemented)
- Dedicated AI / LLM retrieval and summarization service layer behind PHP endpoints.
- Managed cloud PHP API + cloud MySQL deployment connected to the Vercel frontend.
- Background job queue for external customer email/messaging reminders.
