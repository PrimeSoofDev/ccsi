# CCSI - Crystal Care Support Initiative

**Enterprise SaaS Platform for NGOs**

A production-ready, scalable web application built with:
- **Backend**: PHP 8.1+ (Custom MVC Architecture)
- **Database**: MySQL 8.0+
- **Frontend**: Tailwind CSS + Vanilla JavaScript
- **Architecture**: Modular, multi-tenant, role-based

---

## 📋 Quick Start

### Prerequisites
- PHP 8.1+
- MySQL 8.0+
- Composer
- Apache/Nginx with mod_rewrite
- XAMPP (Windows) or LAMP/LEMP stack (Linux/Mac)

### Installation

1. **Clone/Extract Repository**
```bash
cd /path/to/ccsi
```

2. **Install Dependencies**
```bash
composer install
```

3. **Setup Environment**
```bash
cp .env.example .env
# Edit .env with your database credentials
```

4. **Create Database**
```bash
mysql -u root -p < database/schema.sql
```

5. **Run Seeders (Optional)**
```bash
composer run seed
```

6. **Start Development Server**
```bash
composer run serve
# Or: php -S localhost:8000 -t public
```

7. **Access Application**
```
http://localhost:8000
```

---

## 📁 Project Structure

```
ccsi/
├── app/                    # Application Logic
│   ├── Core/              # Framework (Router, Container, BaseController)
│   ├── Controllers/       # HTTP Request Handlers
│   ├── Models/            # Database ORM Models
│   ├── Views/             # Presentation Layer (Templates)
│   ├── Services/          # Business Logic Layer
│   ├── Repositories/      # Data Access Layer
│   ├── Middleware/        # Request Pipeline
│   └── Traits/            # Reusable Class Traits
│
├── public/                # Web Root
│   ├── index.php          # Entry Point
│   ├── .htaccess          # URL Rewriting Rules
│   └── assets/
│       ├── css/
│       ├── js/
│       └── images/
│
├── config/                # Configuration Files
│   ├── app.php
│   ├── database.php
│   ├── rbac.php
│   ├── payment.php
│   └── tenant.php
│
├── database/              # Database Management
│   ├── migrations/
│   ├── seeders/
│   └── schema.sql
│
├── storage/               # Runtime Data
│   ├── logs/
│   ├── cache/
│   └── uploads/
│
└── tests/                 # Test Suite
    ├── Unit/
    └── Feature/
```

---

## 🏗️ Architecture Patterns

### 1. **MVC + Service Layer**
```
Request → Middleware → Router → Controller → Service → Repository → Model → Database
                                                              ↓
                                                           Cache Layer
```

### 2. **Dependency Injection**
- Services auto-wired via Container
- Configuration-driven bindings
- Supports singletons and transients

### 3. **Repository Pattern**
- Abstraction layer for data access
- Easy to swap implementations (DB, API, cache)
- Query optimization centralized

### 4. **Middleware Pipeline**
- Authentication
- Authorization (RBAC)
- Tenant isolation
- CSRF protection
- Logging & monitoring

---

## 🔑 Core Modules

### Public Pages
- ✅ Home
- ✅ About Us
- ✅ Programs
- ✅ Impact Dashboard
- ✅ Get Involved (Volunteer, Partnerships, Advocacy)
- ✅ Donate
- ✅ Stories & Updates (Blog)
- ✅ Events
- ✅ Transparency (Reports, Audits)
- ✅ Contact

### Backend Modules
- ✅ Authentication & Authorization (RBAC)
- ✅ User Management
- ✅ Role Management
- ✅ Donation System (One-time + Recurring)
- ✅ Child Case Management
- ✅ Volunteer Management
- ✅ Program Management
- ✅ Event Management
- ✅ Content Management (Blog)
- ✅ Notification System
- ✅ Reporting & Analytics
- ✅ Activity Logging (Audit Trail)
- ✅ File Upload Management

### Admin Dashboards
- ✅ Admin Dashboard (Full System Control)
- ✅ Donor Dashboard (Donation History, Receipts)
- ✅ Volunteer Dashboard (Assignments, Hours Logged)
- ✅ Staff Dashboard (Case Management, Assignments)

---

## 🔐 Security Features

### Authentication
- Password hashing (Bcrypt/Argon2)
- Session management
- Two-factor authentication (2FA) support
- JWT for API endpoints (optional)

### Authorization
- Role-Based Access Control (RBAC)
- Fine-grained permissions
- Resource-based access control

### Data Protection
- SQL Injection prevention (prepared statements)
- XSS protection (output escaping)
- CSRF token validation
- CORS configuration
- HTTPS enforcement

### Audit & Compliance
- Activity logging (all user actions)
- Audit trails with IP tracking
- GDPR compliance ready
- Data encryption at rest

---

## 🗄️ Database

### Multi-Tenancy Support
- Subdomain-based tenant identification
- Shared database with `tenant_id` column
- Automatic tenant scoping on all queries
- Tenant isolation middleware

### Key Tables
| Table | Purpose |
|-------|---------|
| `users` | NGO users (Admin, Staff, Donor, Volunteer) |
| `roles` | User roles with permissions |
| `permissions` | Fine-grained access control |
| `donations` | Donation tracking (one-time & recurring) |
| `children` | Children under care |
| `child_cases` | Case management |
| `volunteers` | Volunteer registrations |
| `events` | Event management |
| `blog_posts` | Stories & updates |
| `activity_logs` | Audit trail |
| `reports` | Generated reports |
| `tenants` | Multi-tenant metadata |

---

## 💳 Payment Integration

### Supported Gateways
- **Stripe** (Recommended)
- **PayPal**

### Features
- One-time donations
- Recurring subscriptions
- Webhook handling
- PCI compliance
- Transaction logging

### Configuration
```php
// config/payment.php
STRIPE_PUBLIC_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

---

## 🚀 Deployment

### Production Checklist
- [ ] Environment variables configured
- [ ] Database backups scheduled
- [ ] SSL certificate installed
- [ ] Logging configured
- [ ] Monitoring setup
- [ ] Rate limiting enabled
- [ ] CORS properly configured
- [ ] Cache layer implemented

### Recommended Hosting
- **Web Server**: Apache 2.4+ / Nginx
- **PHP**: 8.1+
- **Database**: MySQL 8.0+ / MariaDB 10.5+
- **Storage**: S3 (file uploads)
- **CDN**: CloudFlare / AWS CloudFront

---

## 🧪 Testing

```bash
# Run all tests
composer test

# Run specific test
phpunit tests/Feature/DonationTest.php

# Generate coverage report
phpunit --coverage-html coverage/
```

---

## 📊 Scaling Strategy

### Phase 1: Foundation (Current)
- Single monolith application
- File-based caching
- Basic API endpoints

### Phase 2: Optimization (Month 2-3)
- Redis caching layer
- Database query optimization
- API rate limiting
- S3 file storage

### Phase 3: Growth (Month 4-6)
- Job queue (message processing)
- Real-time notifications (WebSockets)
- Search indexing (Elasticsearch)
- Mobile API support

### Phase 4: Enterprise (Year 2)
- Microservices migration
- API Gateway
- Advanced analytics
- Machine learning models

---

## 🛠️ Development

### Create a New Controller
```bash
# Controllers go in app/Controllers/
```

```php
<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Donation;

class DonationController extends BaseController
{
    public function index($request, $params)
    {
        $donations = Donation::all();
        return $this->view('donation.index', ['donations' => $donations]);
    }

    public function store($request, $params)
    {
        $data = $request->all();
        Donation::create($data);
        return $this->redirect('/donations');
    }
}
```

### Register Routes
```php
// app/Routes/web.php
$router->get('/donations', 'DonationController@index');
$router->post('/donations', 'DonationController@store');
```

### Create a Model
```php
<?php
namespace App\Models;

use App\Core\BaseModel;

class Donation extends BaseModel
{
    protected array $fillable = ['donor_id', 'amount', 'currency'];
}
```

---

## 📚 Additional Resources

- **Architecture Documentation**: See `ARCHITECTURE.md`
- **Database Schema**: See `database/schema.sql`
- **Configuration**: See `config/` directory
- **API Documentation**: (To be added)

---

## 📝 License

MIT License - See LICENSE file

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing`)
5. Open a Pull Request

---

## 💡 Support

For issues and questions:
- Create an issue on GitHub
- Contact: support@ccsi.com
- Documentation: https://docs.ccsi.com

---

## 🎯 Roadmap

- [ ] API documentation (Swagger/OpenAPI)
- [ ] Mobile app (React Native)
- [ ] Advanced analytics dashboard
- [ ] ML-powered beneficiary matching
- [ ] Blockchain-based donation tracking
- [ ] Multi-language support (i18n)
- [ ] White-label SaaS platform
- [ ] Real-time notifications (WebSockets)

---

**Made with ❤️ for NGOs worldwide**
