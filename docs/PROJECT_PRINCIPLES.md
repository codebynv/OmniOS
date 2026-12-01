# OmniOS Project Principles

OmniOS is a centralized Business Operations Management Platform built to unify customer directories, order fulfillment, task tracking, staff administration, and operational analytics for small businesses, with a clear roadmap toward future AI-assisted workflows.

## Core Principles

### 1. Unified Operations
Customer records, orders, tasks, team assignments, notifications, and revenue summaries live inside one cohesive workspace.

### 2. Server-Enforced Authorization
Role boundaries between **Owner** (read-only on Customers & Orders; full management on Tasks, Team, Sales) and **Team Member** (daily Customer & Order CRUD; progress updates on assigned Tasks) are enforced independently in PHP API endpoints (`api/*.php`).

### 3. Multi-Tenant Data Integrity
All business queries scope explicitly to `business_id`, use MySQLi prepared statements (`bind_param()`), and wrap multi-table operations in transactions.

### 4. Honest Separation of Current Features vs. Future AI Scope
Currently implemented dashboard insights and operational analytics are deterministic MySQL calculations. Future AI/LLM integrations should sit behind application service abstractions while keeping business-critical actions auditable and user-confirmed.

### 5. Secure by Default
Secrets, `.env` / `.env.local` files, database dumps, and plaintext passwords must never be committed to version control or exposed in public API responses.
