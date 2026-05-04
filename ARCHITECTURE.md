# CCSI - Crystal Care Support Initiative
## Enterprise SaaS Architecture

**Status:** Production-Ready Architecture  
**Version:** 1.0  
**Date:** May 4, 2026

---

## Table of Contents
1. [Folder Structure](#folder-structure)
2. [Module Mapping](#module-mapping)
3. [Architecture Patterns](#architecture-patterns)
4. [Database Schema Overview](#database-schema-overview)
5. [Multi-Tenancy Strategy](#multi-tenancy-strategy)
6. [RBAC Implementation](#rbac-implementation)
7. [Naming Conventions](#naming-conventions)
8. [Security Considerations](#security-considerations)

---

## Folder Structure

```
ccsi/
├── public/                                    # Web root (Document root)
│   ├── index.php                             # Entry point
│   ├── .htaccess                             # Apache rewrite rules
│   ├── assets/
│   │   ├── css/
│   │   │   ├── tailwind.css                 # Compiled Tailwind
│   │   │   └── custom.css                   # Custom utilities
│   │   ├── js/
│   │   │   ├── app.js                       # Main app JS
│   │   │   ├── api-client.js                # API utility
│   │   │   ├── auth.js                      # Authentication helpers
│   │   │   └── modules/                     # Feature-specific JS
│   │   │       ├── donations.js
│   │   │       ├── volunteers.js
│   │   │       └── dashboard.js
│   │   ├── images/
│   │   │   ├── logos/
│   │   │   ├── icons/
│   │   │   └── placeholders/
│   │   ├── fonts/
│   │   └── vendor/
│   └── uploads/                             # User-generated uploads (gitignored)
│       ├── avatars/
│       ├── documents/
│       ├── media/
│       └── reports/
│
├── app/                                      # Application Logic
│   ├── Core/                                 # Core Framework
│   │   ├── Application.php                  # App bootstrap
│   │   ├── Router.php                       # Route manager
│   │   ├── Container.php                    # DI Container
│   │   ├── BaseController.php               # Base controller class
│   │   ├── BaseModel.php                    # Base model class
│   │   └── ServiceProvider.php              # Service registration
│   │
│   ├── Controllers/                         # Controllers by Module
│   │   ├── PageControllers/
│   │   │   ├── HomeController.php           # Public pages
│   │   │   ├── AboutController.php
│   │   │   ├── ProgramsController.php
│   │   │   ├── ImpactController.php
│   │   │   ├── StoriesController.php
│   │   │   ├── EventsController.php
│   │   │   ├── ContactController.php
│   │   │   └── TransparencyController.php
│   │   │
│   │   ├── AuthControllers/
│   │   │   ├── LoginController.php
│   │   │   ├── RegisterController.php
│   │   │   ├── PasswordController.php
│   │   │   └── OAuthController.php
│   │   │
│   │   ├── DashboardControllers/
│   │   │   ├── AdminDashboardController.php
│   │   │   ├── DonorDashboardController.php
│   │   │   ├── VolunteerDashboardController.php
│   │   │   └── StaffDashboardController.php
│   │   │
│   │   ├── Admin/
│   │   │   ├── UserManagementController.php
│   │   │   ├── RoleController.php
│   │   │   ├── PermissionController.php
│   │   │   ├── SettingsController.php
│   │   │   ├── AuditController.php
│   │   │   └── ReportController.php
│   │   │
│   │   ├── Donation/
│   │   │   ├── DonationController.php       # Payment & history
│   │   │   ├── SubscriptionController.php   # Recurring donations
│   │   │   ├── DonorManagementController.php
│   │   │   └── ReceiptController.php
│   │   │
│   │   ├── Program/
│   │   │   ├── ProgramController.php
│   │   │   ├── ProgramManagementController.php
│   │   │   └── ProgressController.php
│   │   │
│   │   ├── Child/
│   │   │   ├── ChildCaseController.php
│   │   │   ├── ChildProgressController.php
│   │   │   └── CaseMgmtController.php
│   │   │
│   │   ├── Volunteer/
│   │   │   ├── VolunteerController.php
│   │   │   ├── VolunteerManagementController.php
│   │   │   ├── AssignmentController.php
│   │   │   └── HoursController.php
│   │   │
│   │   ├── Event/
│   │   │   ├── EventController.php
│   │   │   ├── EventManagementController.php
│   │   │   ├── RegistrationController.php
│   │   │   └── AttendanceController.php
│   │   │
│   │   ├── Content/
│   │   │   ├── BlogController.php
│   │   │   ├── MediaController.php
│   │   │   └── ContentManagementController.php
│   │   │
│   │   ├── Notification/
│   │   │   ├── NotificationController.php
│   │   │   └── EmailController.php
│   │   │
│   │   ├── Api/
│   │   │   └── v1/
│   │   │       ├── DonationApiController.php
│   │   │       ├── VolunteerApiController.php
│   │   │       ├── EventApiController.php
│   │   │       ├── ChildApiController.php
│   │   │       └── ReportApiController.php
│   │   │
│   │   └── ErrorController.php              # Error handling
│   │
│   ├── Models/                              # Eloquent-style Models
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── Donation.php
│   │   ├── Subscription.php
│   │   ├── Child.php
│   │   ├── ChildCase.php
│   │   ├── Volunteer.php
│   │   ├── VolunteerAssignment.php
│   │   ├── Program.php
│   │   ├── Event.php
│   │   ├── EventRegistration.php
│   │   ├── Blog.php
│   │   ├── Media.php
│   │   ├── Notification.php
│   │   ├── ActivityLog.php
│   │   ├── Report.php
│   │   ├── Tenant.php                       # Multi-tenancy support
│   │   └── Relationships.php                # Trait for common relations
│   │
│   ├── Views/                               # Twig or PHP templates
│   │   ├── layouts/
│   │   │   ├── app.php                      # Main layout
│   │   │   ├── admin.php                    # Admin layout
│   │   │   ├── auth.php                     # Auth layout
│   │   │   └── email.php                    # Email template
│   │   │
│   │   ├── pages/
│   │   │   ├── home.php
│   │   │   ├── about.php
│   │   │   ├── programs.php
│   │   │   ├── impact.php
│   │   │   ├── stories/
│   │   │   │   ├── index.php
│   │   │   │   └── show.php
│   │   │   ├── events/
│   │   │   │   ├── index.php
│   │   │   │   └── show.php
│   │   │   ├── contact.php
│   │   │   └── transparency.php
│   │   │
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   ├── password-reset.php
│   │   │   └── 2fa.php
│   │   │
│   │   ├── dashboard/
│   │   │   ├── admin.php
│   │   │   ├── donor.php
│   │   │   ├── volunteer.php
│   │   │   ├── staff.php
│   │   │   └── shared/
│   │   │       ├── sidebar.php
│   │   │       └── topbar.php
│   │   │
│   │   ├── donation/
│   │   │   ├── donate-form.php
│   │   │   ├── checkout.php
│   │   │   ├── success.php
│   │   │   ├── donor-history.php
│   │   │   └── receipts.php
│   │   │
│   │   ├── admin/
│   │   │   ├── users/
│   │   │   │   ├── index.php
│   │   │   │   ├── create.php
│   │   │   │   ├── edit.php
│   │   │   │   └── show.php
│   │   │   ├── roles/
│   │   │   ├── children/
│   │   │   ├── volunteers/
│   │   │   ├── events/
│   │   │   ├── reports/
│   │   │   └── settings.php
│   │   │
│   │   └── components/
│   │       ├── navbar.php
│   │       ├── footer.php
│   │       ├── breadcrumb.php
│   │       ├── alert.php
│   │       ├── modal.php
│   │       └── forms/
│   │           ├── input.php
│   │           ├── select.php
│   │           └── textarea.php
│   │
│   ├── Services/                            # Business Logic Layer
│   │   ├── AuthService.php
│   │   ├── DonationService.php
│   │   ├── PaymentProcessor.php            # Payment gateway
│   │   ├── VolunteerService.php
│   │   ├── ChildCaseService.php
│   │   ├── ProgramService.php
│   │   ├── EventService.php
│   │   ├── NotificationService.php
│   │   ├── EmailService.php
│   │   ├── FileUploadService.php
│   │   ├── ReportService.php
│   │   ├── AnalyticsService.php
│   │   ├── RbacService.php                 # RBAC logic
│   │   ├── TenantService.php               # Multi-tenancy logic
│   │   └── CacheService.php                # Cache layer
│   │
│   ├── Repositories/                       # Data Access Layer
│   │   ├── UserRepository.php
│   │   ├── DonationRepository.php
│   │   ├── VolunteerRepository.php
│   │   ├── ChildRepository.php
│   │   ├── ProgramRepository.php
│   │   ├── EventRepository.php
│   │   ├── BlogRepository.php
│   │   └── BaseRepository.php              # Common repository methods
│   │
│   ├── Middleware/                         # Request middleware
│   │   ├── Middleware.php                   # Base middleware
│   │   ├── AuthMiddleware.php
│   │   ├── RoleMiddleware.php
│   │   ├── TenantMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   ├── RateLimitMiddleware.php
│   │   ├── LoggingMiddleware.php
│   │   └── CorsMiddleware.php
│   │
│   ├── Validators/                         # Validation logic
│   │   ├── Validator.php                   # Base validator
│   │   ├── DonationValidator.php
│   │   ├── UserValidator.php
│   │   ├── VolunteerValidator.php
│   │   ├── ChildValidator.php
│   │   ├── EventValidator.php
│   │   └── CustomRules.php
│   │
│   ├── Routes/                             # Route definitions
│   │   ├── web.php                         # Web routes
│   │   ├── api.php                         # API routes
│   │   ├── admin.php                       # Admin routes
│   │   └── auth.php                        # Auth routes
│   │
│   ├── Traits/
│   │   ├── Authenticatable.php             # Auth trait
│   │   ├── HasRoles.php                    # Role trait
│   │   ├── HasPermissions.php              # Permission trait
│   │   ├── HasTimestamps.php               # Timestamps trait
│   │   ├── SoftDeletes.php                 # Soft deletes trait
│   │   └── Loggable.php                    # Activity logging
│   │
│   ├── Events/                             # Event classes
│   │   ├── DonationEvent.php
│   │   ├── UserCreatedEvent.php
│   │   ├── EventRegisteredEvent.php
│   │   └── BaseEvent.php
│   │
│   └── Exceptions/                         # Custom exceptions
│       ├── AppException.php
│       ├── AuthException.php
│       ├── ValidationException.php
│       ├── PaymentException.php
│       └── TenantException.php
│
├── config/                                  # Configuration
│   ├── app.php                             # App config
│   ├── database.php                        # Database config
│   ├── mail.php                            # Email config
│   ├── payment.php                         # Payment gateway config
│   ├── auth.php                            # Auth config
│   ├── rbac.php                            # RBAC config
│   ├── tenant.php                          # Multi-tenant config
│   ├── cache.php                           # Cache config
│   ├── constants.php                       # App constants
│   └── services.php                        # Service provider config
│
├── database/
│   ├── migrations/
│   │   ├── 001_create_users_table.php
│   │   ├── 002_create_roles_table.php
│   │   ├── 003_create_permissions_table.php
│   │   ├── 004_create_donations_table.php
│   │   ├── 005_create_children_table.php
│   │   ├── 006_create_volunteers_table.php
│   │   ├── 007_create_programs_table.php
│   │   ├── 008_create_events_table.php
│   │   ├── 009_create_blog_table.php
│   │   ├── 010_create_media_table.php
│   │   ├── 011_create_notifications_table.php
│   │   ├── 012_create_activity_log_table.php
│   │   ├── 013_create_tenants_table.php
│   │   └── run_migrations.php
│   │
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── RoleSeeder.php
│   │   ├── PermissionSeeder.php
│   │   ├── UserSeeder.php
│   │   ├── ProgramSeeder.php
│   │   └── run_seeders.php
│   │
│   └── schema.sql                          # Full database schema dump
│
├── storage/
│   ├── logs/
│   │   ├── app.log
│   │   └── error.log
│   ├── cache/
│   ├── sessions/
│   └── temp/
│
├── resources/
│   ├── lang/
│   │   ├── en/
│   │   │   ├── messages.php
│   │   │   ├── validation.php
│   │   │   └── roles.php
│   │   └── es/
│   │
│   ├── tailwind/
│   │   ├── tailwind.config.js
│   │   └── globals.css
│   │
│   └── templates/
│       ├── emails/
│       │   ├── donation-receipt.php
│       │   ├── welcome.php
│       │   ├── password-reset.php
│       │   └── notification.php
│       └── reports/
│           ├── monthly-impact.php
│           └── audit-report.php
│
├── tests/
│   ├── Unit/
│   │   ├── ServiceTests/
│   │   └── ModelTests/
│   ├── Feature/
│   │   ├── DonationTest.php
│   │   └── AuthTest.php
│   └── bootstrap.php
│
├── vendor/                                  # Composer dependencies (gitignored)
│
├── .env.example                            # Environment template
├── .env                                    # Environment variables (gitignored)
├── .env.testing                            # Testing environment
├── .gitignore
├── composer.json
├── composer.lock                           # Locked dependencies
├── phpunit.xml                             # Test configuration
├── ARCHITECTURE.md                         # This file
└── README.md                               # Project documentation
```

---

## Module Mapping

### Public Pages → Controller Mapping

| Page | Controller | View | Model |
|------|------------|------|-------|
| **Home** | `HomeController@index()` | `pages/home.php` | - |
| **About Us** | `AboutController@index()` | `pages/about.php` | - |
| **Programs** | `ProgramsController@index()` | `pages/programs.php` | `Program` |
| **Impact Dashboard** | `ImpactController@dashboard()` | `pages/impact.php` | `Report`, `Donation`, `Child` |
| **Volunteer Page** | `VolunteerController@index()` | `pages/get-involved/volunteer.php` | `Volunteer` |
| **Partnerships** | `ProgramsController@partnerships()` | `pages/get-involved/partnerships.php` | - |
| **Advocacy Toolkit** | `ProgramsController@toolkit()` | `pages/get-involved/toolkit.php` | - |
| **Donate** | `DonationController@form()` | `donation/donate-form.php` | `Donation` |
| **Stories & Updates** | `StoriesController@index()` | `pages/stories/index.php` | `Blog`, `Media` |
| **Story Detail** | `StoriesController@show()` | `pages/stories/show.php` | `Blog`, `Media` |
| **Events** | `EventsController@index()` | `pages/events/index.php` | `Event` |
| **Event Detail** | `EventsController@show()` | `pages/events/show.php` | `Event`, `EventRegistration` |
| **Transparency** | `TransparencyController@index()` | `pages/transparency.php` | `Report`, `Donation` |
| **Contact** | `ContactController@form()` | `pages/contact.php` | - |

### Dashboard Pages → Controller Mapping

| Dashboard | Controller | View | Role |
|-----------|------------|------|------|
| **Admin Dashboard** | `AdminDashboardController@index()` | `dashboard/admin.php` | Admin |
| **Donor Dashboard** | `DonorDashboardController@index()` | `dashboard/donor.php` | Donor |
| **Volunteer Dashboard** | `VolunteerDashboardController@index()` | `dashboard/volunteer.php` | Volunteer |
| **Staff Dashboard** | `StaffDashboardController@index()` | `dashboard/staff.php` | Staff |

### Admin Modules → Controller Mapping

| Module | Controller | Views | Models |
|--------|------------|-------|--------|
| **User Management** | `Admin\UserManagementController` | `admin/users/*` | `User`, `Role` |
| **Role Management** | `Admin\RoleController` | `admin/roles/*` | `Role`, `Permission` |
| **Child Cases** | `Admin\ChildMgmtController` | `admin/children/*` | `Child`, `ChildCase` |
| **Volunteer Management** | `Admin\VolunteerMgmtController` | `admin/volunteers/*` | `Volunteer`, `VolunteerAssignment` |
| **Event Management** | `Admin\EventMgmtController` | `admin/events/*` | `Event`, `EventRegistration` |
| **Reports & Analytics** | `Admin\ReportController` | `admin/reports/*` | `Report`, `ActivityLog` |
| **Settings** | `Admin\SettingsController` | `admin/settings.php` | `Settings` |
| **Audit Log** | `Admin\AuditController` | `admin/audit.php` | `ActivityLog` |

### API Endpoints (v1)

```
/api/v1/
├── /donations
│   ├── GET /           (List donations)
│   ├── POST /          (Create donation)
│   ├── GET /:id        (Show donation)
│   └── POST /:id/receipt (Generate receipt)
│
├── /volunteers
│   ├── GET /           (List volunteers)
│   ├── POST /          (Register volunteer)
│   ├── GET /:id        (Show volunteer profile)
│   ├── PUT /:id        (Update profile)
│   └── POST /:id/hours (Log hours)
│
├── /events
│   ├── GET /           (List events)
│   ├── POST /          (Create event)
│   ├── GET /:id        (Show event)
│   ├── POST /:id/register (Register for event)
│   └── POST /:id/attendance (Mark attendance)
│
├── /children
│   ├── GET /           (List children)
│   ├── GET /:id        (Show child profile)
│   ├── POST /:id/cases (Case management)
│   └── GET /:id/progress (Progress tracking)
│
├── /reports
│   ├── GET /impact     (Impact metrics)
│   ├── GET /financial  (Financial reports)
│   ├── GET /programs   (Program analytics)
│   └── GET /volunteers (Volunteer analytics)
│
└── /auth
    ├── POST /login     (User login)
    ├── POST /logout    (User logout)
    ├── POST /refresh   (Refresh token)
    └── POST /verify-otp (2FA verification)
```

---

## Architecture Patterns

### 1. **MVC Pattern**
```
Request → Router → Controller → Service → Repository → Model → Database
Response ← View ← Controller ← Service ← Repository
```

### 2. **Service Layer Pattern**
- **Controllers**: Handle HTTP requests, delegate to services
- **Services**: Contain business logic (DonationService, VolunteerService, etc.)
- **Repositories**: Handle data access (DatabaseRepository)
- **Models**: Represent data entities

### 3. **Middleware Pipeline**
```
Request → Auth → Tenant → CSRF → RateLimit → Logging → Route Handler
Response ← (reversed)
```

### 4. **Dependency Injection Container**
```php
// Service bootstrap
$container = new Container();
$container->bind('PaymentProcessor', StripePaymentProcessor::class);
$container->bind('EmailService', SmtpEmailService::class);
```

### 5. **Repository Pattern for Data Access**
```php
interface RepositoryInterface {
    public function find($id);
    public function all();
    public function create($data);
    public function update($id, $data);
    public function delete($id);
}
```

---

## Database Schema Overview

### Core Tables

**users**
```sql
- id (PK)
- tenant_id (FK) - Multi-tenancy support
- email (UNIQUE)
- password_hash
- first_name
- last_name
- avatar_url
- phone
- address
- is_active
- created_at
- updated_at
- deleted_at (soft delete)
```

**roles**
```sql
- id (PK)
- tenant_id (FK)
- name (Admin, Staff, Donor, Volunteer)
- slug
- description
- created_at
```

**permissions**
```sql
- id (PK)
- name
- slug
- resource (e.g., 'user', 'donation', 'volunteer')
- action (e.g., 'create', 'read', 'update', 'delete')
- created_at
```

**role_has_permissions**
```sql
- role_id (FK)
- permission_id (FK)
```

**user_has_roles**
```sql
- user_id (FK)
- role_id (FK)
- tenant_id (FK)
```

**donations**
```sql
- id (PK)
- tenant_id (FK)
- donor_id (FK) → users
- amount
- currency
- donation_type (one-time, recurring)
- status (pending, completed, failed)
- transaction_id
- payment_method
- recurring_interval (monthly, yearly)
- next_charge_date
- is_anonymous
- created_at
- updated_at
```

**subscriptions** (recurring donations)
```sql
- id (PK)
- donation_id (FK)
- user_id (FK)
- start_date
- end_date
- status (active, paused, cancelled)
- created_at
```

**children**
```sql
- id (PK)
- tenant_id (FK)
- first_name
- last_name
- date_of_birth
- gender
- status (active, inactive, graduated)
- profile_image_url
- created_at
```

**child_cases**
```sql
- id (PK)
- child_id (FK)
- staff_member_id (FK) → users
- case_type (education, health, protection, etc.)
- description
- status (open, in-progress, resolved)
- created_at
- updated_at
```

**volunteers**
```sql
- id (PK)
- tenant_id (FK)
- user_id (FK)
- specialization
- availability
- skills
- hours_logged
- created_at
```

**volunteer_assignments**
```sql
- id (PK)
- volunteer_id (FK)
- event_id/program_id (FK)
- assigned_date
- status
```

**programs**
```sql
- id (PK)
- tenant_id (FK)
- name
- slug
- description
- goal_description
- budget
- status (active, inactive, completed)
- created_at
```

**events**
```sql
- id (PK)
- tenant_id (FK)
- name
- description
- start_date
- end_date
- location
- capacity
- event_type (volunteer, fundraiser, awareness)
- status (planned, ongoing, completed)
- created_at
```

**event_registrations**
```sql
- id (PK)
- event_id (FK)
- user_id (FK)
- registered_at
- attended (boolean)
```

**blog** (Stories & Updates)
```sql
- id (PK)
- tenant_id (FK)
- title
- slug
- content (rich editor)
- author_id (FK) → users
- status (draft, published)
- featured_image_url
- views_count
- created_at
- published_at
```

**media**
```sql
- id (PK)
- tenant_id (FK)
- uploader_id (FK)
- filename
- original_filename
- file_path
- file_size
- mime_type
- created_at
```

**notifications**
```sql
- id (PK)
- user_id (FK)
- type (email, sms, in-app)
- title
- message
- is_read
- created_at
```

**activity_logs** (Audit trail)
```sql
- id (PK)
- tenant_id (FK)
- user_id (FK)
- model (e.g., 'User', 'Donation')
- action (created, updated, deleted)
- changes (JSON)
- ip_address
- user_agent
- created_at
```

**tenants** (Multi-tenancy)
```sql
- id (PK)
- name
- slug
- subdomain
- domain
- logo_url
- settings (JSON)
- is_active
- created_at
```

---

## Multi-Tenancy Strategy

### Approach: Database-Per-Tenant + Shared Schema

**Option 1: Subdomain-based** (Recommended for scale)
```
ngo1.ccsi.com → Tenant ID 1
ngo2.ccsi.com → Tenant ID 2
```

**Option 2: Path-based**
```
ccsi.com/ngo1 → Tenant ID 1
ccsi.com/ngo2 → Tenant ID 2
```

### Implementation

1. **TenantMiddleware**: Detect tenant from request
```php
class TenantMiddleware {
    public function handle($request) {
        $tenant = Tenant::findByDomain($request->getHost());
        app()->setTenant($tenant);
        // All queries auto-scoped to tenant_id
    }
}
```

2. **Model Scope**
```php
trait BelongsToTenant {
    public function scopeForCurrentTenant($query) {
        return $query->where('tenant_id', auth()->tenant()->id);
    }
}
```

3. **All Models**
```php
class Donation extends Model {
    use BelongsToTenant;
    // Auto-scopes to tenant_id
}
```

---

## RBAC Implementation

### Roles

```yaml
ADMIN:
  - Manage all users
  - Manage roles & permissions
  - View all reports
  - Configure system settings
  - Manage tenants (if multi-tenant)

STAFF:
  - Manage child cases
  - Manage volunteer assignments
  - View donation reports (read-only)
  - Create events/programs
  - Manage media/blog

DONOR:
  - Make donations
  - View own donation history
  - Download receipts
  - View impact dashboard
  - Register for events (if applicable)

VOLUNTEER:
  - Register for events
  - Log volunteer hours
  - View assignments
  - View impact (read-only)
  - Update own profile
```

### Permission System

```yaml
Resources: ['user', 'donation', 'child', 'volunteer', 'event', 'program', 'blog', 'report']
Actions: ['create', 'read', 'update', 'delete', 'export']

Examples:
  - donation:create      → Create donation
  - child:update         → Update child case
  - report:export        → Export report
  - user:*               → All actions on user resource
```

### Gate Check in Controller

```php
class AdminController extends BaseController {
    public function store($request) {
        // Middleware already verified access
        // Or explicit gate check:
        if (!auth()->user()->can('user:create')) {
            abort(403);
        }
    }
}
```

---

## Naming Conventions

### Controllers
- **Naming**: `{Resource}Controller` or `{Resource}{Action}Controller`
- **Methods**: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`
- **Example**: `DonationController@store()`, `AdminUserController@create()`

### Models
- **Naming**: Singular, PascalCase
- **Example**: `User`, `Donation`, `ChildCase`, `VolunteerAssignment`

### Database Tables
- **Naming**: Snake_case, plural
- **Example**: `users`, `donations`, `child_cases`, `volunteer_assignments`

### Routes
- **Public**: `/` → `HomeController`
- **Auth**: `/login`, `/register`, `/password-reset`
- **Dashboards**: `/{role}-dashboard` → `{Role}DashboardController`
- **Admin**: `/admin/users`, `/admin/roles`, `/admin/reports`
- **API**: `/api/v1/{resource}`

### Services
- **Naming**: `{Resource}Service`
- **Example**: `DonationService`, `VolunteerService`

### Repositories
- **Naming**: `{Resource}Repository`
- **Example**: `DonationRepository`, `UserRepository`

### Views
- **Naming**: kebab-case
- **Example**: `donation-form.php`, `volunteer-dashboard.php`

### CSS Classes (Tailwind)
- **Naming**: BEM or utility-first
- **Example**: `btn-primary`, `card-header`, `donation__form`

### JavaScript Files
- **Naming**: camelCase
- **Example**: `apiClient.js`, `donationHandler.js`

---

## Security Considerations

### Authentication & Authorization
- ✅ Password hashing: `bcrypt` or `Argon2`
- ✅ Session management: Secure cookies, HttpOnly, SameSite
- ✅ CSRF protection: Token validation on all state-changing requests
- ✅ Rate limiting: Prevent brute force attacks
- ✅ 2FA support: TOTP-based two-factor authentication

### Data Protection
- ✅ SQL Injection: Prepared statements via Repository pattern
- ✅ XSS Prevention: Template escaping (Twig or PHP htmlspecialchars)
- ✅ CORS: Configured for API endpoints
- ✅ Encryption: Sensitive data (PII, payment tokens) encrypted at rest

### Logging & Audit
- ✅ Activity Log: All user actions tracked (create, update, delete)
- ✅ Error Logging: Exceptions logged with context
- ✅ Security Log: Failed login attempts, permission errors

### Payment Security
- ✅ PCI Compliance: Never store raw credit cards
- ✅ Tokenization: Use Stripe/PayPal tokens only
- ✅ HTTPS: All payment traffic encrypted
- ✅ Webhook Verification: Signature validation

### API Security
- ✅ Authentication: JWT or session-based
- ✅ Rate Limiting: Prevent abuse
- ✅ Input Validation: Sanitize all inputs
- ✅ Output Encoding: JSON properly encoded

---

## File Upload Strategy

```
/public/uploads/
├── avatars/{user_id}/{filename}
├── documents/{resource_type}/{resource_id}/{filename}
├── media/{year}/{month}/{filename}
└── reports/{report_id}/{filename}
```

- **Validation**: File type, size, dimensions
- **Storage**: Outside webroot (prefer S3) for security
- **Serving**: Authenticated download endpoint
- **Cleanup**: Cron job to remove orphaned files

---

## Scalability Roadmap

### Phase 1: Foundation (Current)
- Core MVC application
- Single database
- Basic API endpoints
- File storage on server

### Phase 2: Optimization (Month 2-3)
- Redis caching layer
- Database indexing & query optimization
- API rate limiting & authentication
- S3 file storage integration

### Phase 3: Growth (Month 4-6)
- Multi-tenancy full implementation
- Job queue (email, reports, batch processing)
- Search indexing (Elasticsearch)
- Mobile API (iOS/Android)

### Phase 4: Enterprise (Year 2)
- Microservices architecture
- Real-time notifications (WebSockets)
- Advanced analytics & ML
- White-label SaaS platform

---

## Summary

This architecture provides:
✅ **Modularity**: Each feature is isolated and maintainable  
✅ **Scalability**: Grows from monolith to microservices  
✅ **Security**: Built-in protection against common vulnerabilities  
✅ **Maintainability**: Clean code structure, easy to onboard developers  
✅ **Multi-Tenancy**: Ready for multiple NGO organizations  
✅ **RBAC**: Fine-grained access control  
✅ **API-First**: Frontend-agnostic backend  

