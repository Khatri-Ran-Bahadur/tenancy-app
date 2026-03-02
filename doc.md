# Laravel Multi-Tenant SaaS: Architecture & Logical Explanation

This document provides a comprehensive technical breakdown of the manual multi-tenant implementation in the **Tenancy App**, designed to demonstrate mastery over data isolation, global scopes, and the Laravel service container.

---

## 🏗️ 1. Core Architecture (The "How it Works")

The implementation follows a **Single Database, Multi-Tenant** architecture. Data isolation is achieved through four primary layers:

### A. The Source of Truth: `TenantContext`
- **Logic**: A singleton class registered in the Service Container.
- **Purpose**: It holds the `company_id` for the current request.
- **Why?**: By decoupling the tenant ID from the `Auth` session, we make the system more testable and allow for programmatic switching of tenants (e.g., during seeding or background jobs) without spoofing a logged-in user.

### B. The Gatekeeper: `TenantMiddleware`
- **Logic**: Registered in the `web` middleware group.
- **Purpose**: Intercepts every request. If a user is logged in, it extracts their `company_id` and "seeds" the `TenantContext`.
- **Flow**: `Request` -> `Auth Check` -> `TenantContext::setCompanyId()` -> `Controller`.

### C. The Invisible Filter: `TenantScope` (Global Scope)
- **Logic**: Implements Laravel's `Scope` interface.
- **Purpose**: Automatically injects a `WHERE company_id = {current_tenant}` clause into every query performed on a model.
- **Security**: This ensures that even if a developer calls `Project::all()`, the database driver only returns rows belonging to the active company.

### D. The Auto-Pilot: `BelongsToTenant` Trait
- **Logic**: A reusable trait applied to Eloquent models.
- **Purpose**: 
  1. Bootstraps the `TenantScope`.
  2. Hooks into the `creating` event to automatically assign the `company_id` from the `TenantContext` when a new record is saved.

---

## 🎙️ 2. Interview Q&A (Technical Deep Dive)

### Q1: Why use a Global Scope instead of manually filtering in the Controller?
**Answer**: Manual filtering is error-prone. As an application grows, a developer might eventually forget to add `->where('company_id', ...)` in one of the 50+ controllers. A Global Scope is a "set once, apply everywhere" security measure that ensures data isolation at the infrastructure level, not the business logic level.

### Q2: Why is the `TenantContext` a singleton?
**Answer**: A singleton ensures that throughout a single request's lifecycle, every part of the application (middleware, models, services) is looking at the exact same instance of the context. It provides a consistent state across the entire execution stack.

### Q3: How do you handle cases where you need to see data from ALL tenants (e.g., an Admin Panel)?
**Answer**: Laravel provides the `withoutGlobalScope()` method. You can call `Project::withoutGlobalScope(TenantScope::class)->get()` to bypass the isolation logic for administrative or analytical purposes.

### Q4: What happens if a user is not logged in?
**Answer**: In the current implementation, if the `TenantContext` has no ID set, the `TenantScope` logic should be written to either return nothing (safe default) or allow public access (if intended). In this SaaS model, we ensure the middleware only sets the ID for authenticated users, maintaining strict isolation for protected resources.

### Q5: How did you test that isolation actually works?
**Answer**: I wrote a **Feature Test** (`TenantIsolationTest`). It creates two companies (A and B) and projects for both. It then logs in as User A and confirms that Company B's projects are **missing** from the response of the `/projects` endpoint, even though they exist in the database.

---

## 🚀 3. Logical Flow Diagram (High Level)

1.  **Incoming Request**: User visits `/dashboard`.
2.  **Middleware Layer**: `TenantMiddleware` checks `Auth::user()->company_id` (e.g., ID: 1).
3.  **Service Container**: `TenantContext` singleton is updated to `id = 1`.
4.  **Eloquent Query**: Controller calls `Task::all()`.
5.  **Global Scope**: `TenantScope` intercepts query, adds `AND company_id = 1`.
6.  **Response**: Database returns only Company 1's tasks.

---

## 🛠️ 4. Key Takeaway for Interviewers
This implementation proves that I don't just build CRUD apps; I build **architecturally sound systems**. I understand how to use Laravel's **Service Container** to manage state and **Eloquent Events/Scopes** to enforce security policies that are invisible to the end-user but critical for data integrity.
