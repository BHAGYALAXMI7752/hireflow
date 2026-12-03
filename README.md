# HireFlow: Laravel + MySQL (Laragon)

Recruitment app with strict RBAC (Candidate / Recruiter / Super Admin), drag-and-drop ATS Kanban,
live job filtering, audit logs and a permissions matrix. UI follows the "Job Portal Design" reference
(slate-900 sidebar, blue-600 primary, 12px cards, pill badges, 264px Kanban columns).

This zip is an **overlay**: it holds only the files you add to or replace in a fresh Laravel 11/12 project.

## Setup on Laragon (Windows)

1. Start Laragon, **Start All** (Apache/Nginx + MySQL). Use PHP 8.2+.
2. Create the project (Laragon menu → Quick app → Laravel, or in Laragon Terminal):
   ```
   cd C:\laragon\www
   composer create-project laravel/laravel hireflow
   ```
3. Unzip this overlay into `C:\laragon\www\hireflow`, choosing **Replace** when asked
   (it replaces `bootstrap/app.php` and `app/Models/User.php`).
4. Create the database (Laragon → Database → HeidiSQL, or `mysql -uroot -e "CREATE DATABASE hireflow"`).
5. Edit `.env`:
   ```
   APP_NAME=HireFlow
   APP_URL=http://hireflow.test
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hireflow
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. In the project folder:
   ```
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
7. Open `http://hireflow.test` (Laragon auto-virtual-host) or run `php artisan serve`.

## Accounts

| Role | Email |
|---|---|
| Super Admin | alonesoul2501@gmail.com (password: `password`, change it after first login) |
| Recruiter | recruiter@hireflow.com |
| Candidate | candidate@hireflow.com |

The login page has a role selector (pick the role that matches the account). A role mismatch is rejected
("This account is not registered as …"). Registration offers Job Seeker and Recruiter;
set `HIREFLOW_ALLOW_ADMIN_SIGNUP=true` in `.env` to also offer Super Admin (demo only).

## How the brief maps to Laravel

| Brief | Here |
|---|---|
| React/Next + shadcn | Blade + Tailwind (Play CDN, no build step) + Lucide |
| Node/Prisma/Postgres | Laravel + Eloquent + MySQL |
| JWT / NextAuth | Laravel session auth, CSRF-protected JSON endpoints |
| `Jobs` table | `job_posts` (Laravel already reserves `jobs` for queues) |
| `passwordHash` | Laravel's `users.password` (bcrypt, `hashed` cast) |
| Stage enum | `applied, screening, technical, final, offer, rejected` (matches the 5 Kanban columns + Rejected) |
| camelCase permission columns | `can_post_jobs, can_view_salary, can_approve_offers, can_manage_users` |

Extra job columns beyond the brief (needed by the filters and cards): `company`, `job_type`,
`experience_level`, `skills`. Also added: `saved_jobs`.

## RBAC

- `role:ROLE_X` middleware guards every route group; wrong-role visits redirect to the user's own home with a toast.
  `/admin` and `/recruiter/ats` are therefore closed to candidates.
- `perm:can_post_jobs` guards job create/edit/close. `can_approve_offers` gates dropping a card on **Offer Sent**
  (server-enforced, UI reverts the card). `can_view_salary` hides salary ("Salary hidden") for that role.
  `can_manage_users` is stored; user management is Super Admin-only. Super Admin always keeps every permission.
- Buttons for forbidden actions are not rendered (e.g. "Post a job" for a recruiter without `can_post_jobs`).
- Recruiters only see and move applications for their own jobs (403 otherwise).
- Suspended accounts are signed out on their next request.

## Screens

Public home and job search → Login/Register with role selector → Candidate (Discover with live filters and skeleton
loading, job detail + PDF resume + screening answers, My Applications with 15-second status polling, Saved jobs) →
Recruiter (Overview, Jobs CRUD, Pipeline Kanban with scorecard modal) → Admin (Team & Roles with invite,
Permissions matrix, Analytics, Audit logs). Empty states and toasts are on every screen.

## Not included (outside the brief)

The reference also shows 2FA, Google/LinkedIn sign-in, forgot-password, Billing and Interviews. Those aren't in
the written requirements, so they're left out. Invited users get a temporary password shown once in a toast
(no mail server is wired up).

## Production notes

Swap the Tailwind CDN for Vite + Tailwind, set `APP_DEBUG=false`, keep `HIREFLOW_ALLOW_ADMIN_SIGNUP` off, and
consider moving resumes to private storage with signed URLs.
