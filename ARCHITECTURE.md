# Growup Agro - Architecture Documentation

## Table of Contents

- [Overview](#overview)
- [System Architecture](#system-architecture)
- [Design Patterns](#design-patterns)
- [Module Architecture](#module-architecture)
- [Authentication & Authorization](#authentication--authorization)
- [Database Architecture](#database-architecture)
- [API Architecture](#api-architecture)
- [Frontend Architecture](#frontend-architecture)
- [Security Architecture](#security-architecture)
- [Performance Optimization](#performance-optimization)
- [Scalability Considerations](#scalability-considerations)

---

## Overview

Growup Agro is built on a modular monolithic architecture using Laravel 10.x framework. The application is organized into distinct modules (Investment, E-commerce, Properties, Accounting, CMS) that share a common core but maintain separation of concerns.

### Key Architectural Principles

1. **Separation of Concerns** - Clear boundaries between modules
2. **DRY (Don't Repeat Yourself)** - Reusable components and services
3. **SOLID Principles** - Object-oriented design best practices
4. **Security First** - Built-in security at every layer
5. **Scalability** - Designed for horizontal and vertical scaling
6. **Maintainability** - Clean, documented, and testable code

---

## System Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Client Layer                          │
│  ┌────────────┐  ┌──────────────┐  ┌─────────────────┐    │
│  │  Browser   │  │ Mobile App   │  │   API Client    │    │
│  └────────────┘  └──────────────┘  └─────────────────┘    │
└────────────────────┬────────────────────────────────────────┘
                     │ HTTPS
                     ▼
┌─────────────────────────────────────────────────────────────┐
│                    Application Layer                         │
│  ┌──────────────────────────────────────────────────────┐  │
│  │              Web Server (Apache/Nginx)                │  │
│  └──────────────────────────────────────────────────────┘  │
│  ┌──────────────────────────────────────────────────────┐  │
│  │                 Laravel Application                   │  │
│  │  ┌─────────┐ ┌──────────┐ ┌──────────┐ ┌─────────┐ │  │
│  │  │  Routes │→│Controllers│→│ Services │→│ Models  │ │  │
│  │  └─────────┘ └──────────┘ └──────────┘ └─────────┘ │  │
│  │  ┌─────────────────────────────────────────────────┐ │  │
│  │  │  Middleware (Auth, CSRF, Throttle, etc.)        │ │  │
│  │  └─────────────────────────────────────────────────┘ │  │
│  └──────────────────────────────────────────────────────┘  │
└────────────────────┬────────────────────────────────────────┘
                     │
        ┌────────────┼────────────┐
        ▼            ▼            ▼
┌──────────────┐ ┌──────────┐ ┌──────────────┐
│   Database   │ │  Cache   │ │ File Storage │
│   (MySQL)    │ │ (Redis)  │ │   (S3/Local) │
└──────────────┘ └──────────┘ └──────────────┘
        │
        ▼
┌──────────────────────────────┐
│   External Services          │
│  - Payment Gateway (ShurjoPay)│
│  - SMS Service               │
│  - Email Service             │
└──────────────────────────────┘
```

### Request Lifecycle

```
User Request
     ↓
1. Route Resolution
     ↓
2. Middleware Pipeline
     ↓
3. Controller Action
     ↓
4. Service Layer (Business Logic)
     ↓
5. Model Layer (Data Access)
     ↓
6. Database Query
     ↓
7. Response Formation
     ↓
8. View Rendering
     ↓
Response to User
```

---

## Design Patterns

### 1. MVC (Model-View-Controller)

**Purpose**: Separation of concerns between data, presentation, and control logic.

```php
// Model
class Project extends Model
{
    public function investors() {
        return $this->belongsToMany(Investor::class);
    }
}

// Controller
class ProjectController extends Controller
{
    public function show(Project $project) {
        return view('projects.show', compact('project'));
    }
}

// View (Blade Template)
@foreach($project->investors as $investor)
    <p>{{ $investor->name }}</p>
@endforeach
```

### 2. Repository Pattern

**Purpose**: Abstract data access logic from business logic.

```php
interface ProjectRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
}

class ProjectRepository implements ProjectRepositoryInterface
{
    public function create(array $data): Project
    {
        return Project::create($data);
    }
}
```

### 3. Service Pattern

**Purpose**: Encapsulate business logic separate from controllers.

```php
class InvestmentService
{
    protected $projectRepository;
    protected $walletService;
    
    public function __construct(
        ProjectRepositoryInterface $projectRepository,
        WalletService $walletService
    ) {
        $this->projectRepository = $projectRepository;
        $this->walletService = $walletService;
    }
    
    public function makeInvestment(Investor $investor, Project $project, float $amount)
    {
        // Business logic here
        DB::transaction(function() use ($investor, $project, $amount) {
            $this->walletService->deduct($investor, $amount);
            $investment = $this->createInvestment($investor, $project, $amount);
            $this->generateCertificate($investment);
            $this->sendNotification($investor, $investment);
        });
    }
}
```

### 4. Factory Pattern

**Purpose**: Object creation abstraction.

```php
// Database Factories
class ProjectFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->paragraph(),
            'target_amount' => $this->faker->numberBetween(100000, 1000000),
        ];
    }
}
```

### 5. Observer Pattern

**Purpose**: Event-driven architecture for loosely coupled components.

```php
// Model Event
class Investment extends Model
{
    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($investment) {
            event(new InvestmentCreated($investment));
        });
    }
}

// Event Listener
class SendInvestmentNotification
{
    public function handle(InvestmentCreated $event)
    {
        // Send notification
    }
}
```

### 6. Strategy Pattern

**Purpose**: Define a family of algorithms (e.g., payment methods).

```php
interface PaymentGatewayInterface
{
    public function processPayment(float $amount);
}

class ShurjopayGateway implements PaymentGatewayInterface
{
    public function processPayment(float $amount) {
        // ShurjoPay implementation
    }
}

class PaymentService
{
    public function process(PaymentGatewayInterface $gateway, float $amount)
    {
        return $gateway->processPayment($amount);
    }
}
```

### 7. Middleware Pattern

**Purpose**: Filter HTTP requests.

```php
class CheckInvestorStatus
{
    public function handle($request, Closure $next)
    {
        if (!auth()->user()->isActiveInvestor()) {
            return redirect()->route('investor.verify');
        }
        
        return $next($request);
    }
}
```

---

## Module Architecture

### Core Modules

```
Application
├── Investment Module
│   ├── Controllers
│   ├── Models
│   ├── Services
│   ├── Requests
│   ├── Routes
│   └── Views
├── E-commerce Module
│   ├── Controllers
│   ├── Models
│   ├── Services
│   ├── Requests
│   ├── Routes
│   └── Views
├── Property Module
├── Accounting Module
├── CMS/Website Module
└── Core Module (Shared)
    ├── Authentication
    ├── Authorization
    ├── Helpers
    ├── Middleware
    └── Services
```

### Module Communication

Modules communicate through:
1. **Shared Models** - Common entities like User, Location
2. **Events** - Decoupled communication
3. **Service Classes** - Direct service injection
4. **API Endpoints** - Internal API calls

---

## Authentication & Authorization

### Multi-Guard Authentication

```php
// config/auth.php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
    'investor' => [
        'driver' => 'session',
        'provider' => 'investors',
    ],
    'api' => [
        'driver' => 'sanctum',
        'provider' => 'users',
    ],
],
```

### Authorization Flow

```
User Request
     ↓
Route Middleware
     ↓
Authentication (auth:admin, auth:investor)
     ↓
Authorization (role, permission)
     ↓
Controller Action
```

### Role-Based Access Control (RBAC)

```php
// Using Spatie Laravel Permission
// Roles: Super Admin, Admin, Manager, Investor, Customer

// Assign roles
$user->assignRole('admin');

// Check permissions
if ($user->hasPermissionTo('create projects')) {
    // Allow action
}

// In Blade
@can('edit project')
    <button>Edit</button>
@endcan

// In Routes
Route::middleware(['permission:manage investments'])->group(function() {
    // Routes
});
```

---

## Database Architecture

### Schema Design Principles

1. **Normalization** - Minimize data redundancy
2. **Indexing** - Optimize query performance
3. **Foreign Keys** - Maintain referential integrity
4. **Soft Deletes** - Preserve historical data
5. **Timestamps** - Track creation and updates

### Key Entity Relationships

```
User ──────< Investment >────── Project
 │                                │
 │                                │
 ├─────< Wallet                   ├──< ProjectCategory
 │                                │
 └─────< LoginActivity            └──< BusinessType


Product ────< ProductOrder >──── Customer
  │                                 │
  ├──< Category                     └──< LoyaltyPoints
  │
  └──< Brand


Investor ──< Certificate
  │
  └──< DepositRequest
  │
  └──< WithdrawRequest


ChartOfAccount (Hierarchical)
  │
  ├──< Expense
  │
  └──< CashAndBankAccount
```

### Database Optimization

```php
// Eager Loading
$projects = Project::with(['investors', 'category', 'investments'])
    ->get();

// Lazy Eager Loading
$projects = Project::all();
$projects->load('investors');

// Chunking for large datasets
Project::chunk(100, function ($projects) {
    foreach ($projects as $project) {
        // Process
    }
});

// Indexing
Schema::table('investments', function (Blueprint $table) {
    $table->index('investor_id');
    $table->index('project_id');
    $table->index(['investor_id', 'project_id']);
});
```

---

## API Architecture

### RESTful API Design

```
GET    /api/projects           - List all projects
POST   /api/projects           - Create project
GET    /api/projects/{id}      - Show project
PUT    /api/projects/{id}      - Update project
DELETE /api/projects/{id}      - Delete project

GET    /api/projects/{id}/investors    - Nested resource
```

### API Versioning

```php
// routes/api.php
Route::prefix('v1')->group(function () {
    Route::apiResource('projects', ProjectController::class);
});

Route::prefix('v2')->group(function () {
    Route::apiResource('projects', ProjectV2Controller::class);
});
```

### API Response Format

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Project Name",
        "amount": 100000
    },
    "message": "Project retrieved successfully",
    "meta": {
        "current_page": 1,
        "total_pages": 10
    }
}
```

### API Authentication

```php
// Using Laravel Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
```

---

## Frontend Architecture

### Blade Components

```blade
{{-- Component Definition --}}
{{-- resources/views/components/card.blade.php --}}
<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow p-6']) }}>
    @isset($title)
        <h3 class="text-xl font-bold mb-4">{{ $title }}</h3>
    @endisset
    
    {{ $slot }}
</div>

{{-- Component Usage --}}
<x-card title="Project Details">
    <p>Content here</p>
</x-card>
```

### Alpine.js Integration

```html
<div x-data="investmentForm()">
    <input x-model="amount" type="number">
    <p x-text="calculateReturns(amount)"></p>
    <button @click="submitInvestment()">Invest</button>
</div>

<script>
function investmentForm() {
    return {
        amount: 0,
        calculateReturns(amount) {
            return amount * 1.15; // 15% return
        },
        submitInvestment() {
            // Submit logic
        }
    }
}
</script>
```

### Asset Management (Vite)

```javascript
// vite.config.js
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
```

---

## Security Architecture

### Security Layers

1. **Network Layer** - HTTPS, Firewall
2. **Application Layer** - Input validation, CSRF, XSS protection
3. **Authentication Layer** - Password hashing, session management
4. **Authorization Layer** - Role-based access control
5. **Data Layer** - Encrypted sensitive data, SQL injection prevention

### Security Implementations

```php
// CSRF Protection (Automatic in Laravel)
<form method="POST">
    @csrf
    <!-- Form fields -->
</form>

// XSS Protection (Blade auto-escapes)
{{ $userInput }} // Escaped
{!! $trustedHtml !!} // Not escaped

// SQL Injection Prevention (Eloquent parameterized queries)
User::where('email', $email)->first(); // Safe

// Password Hashing
$hashedPassword = Hash::make($password);
Hash::check($password, $hashedPassword);

// Rate Limiting
Route::middleware('throttle:60,1')->group(function () {
    // 60 requests per minute
});

// Input Validation
$request->validate([
    'email' => 'required|email',
    'amount' => 'required|numeric|min:100',
]);
```

---

## Performance Optimization

### Caching Strategy

```php
// Query Caching
$projects = Cache::remember('active-projects', 3600, function () {
    return Project::where('status', 'active')->get();
});

// View Caching
php artisan view:cache

// Route Caching
php artisan route:cache

// Config Caching
php artisan config:cache
```

### Database Optimization

```php
// Select specific columns
Project::select('id', 'name', 'amount')->get();

// Use pagination
Project::paginate(20);

// Database indexing
Schema::table('projects', function (Blueprint $table) {
    $table->index(['status', 'created_at']);
});
```

### Queue System

```php
// Dispatch jobs to queue
ProcessInvestment::dispatch($investment);

// Queue configuration
php artisan queue:work --tries=3 --timeout=90
```

---

## Scalability Considerations

### Horizontal Scaling

- **Load Balancing** - Distribute traffic across multiple servers
- **Session Storage** - Use Redis/Database for session storage
- **File Storage** - Use S3 or distributed file systems
- **Database Replication** - Master-Slave configuration

### Vertical Scaling

- **Optimize Queries** - Use indexes, avoid N+1 problems
- **Caching** - Redis/Memcached for frequently accessed data
- **Code Optimization** - Lazy loading, eager loading
- **Server Resources** - Increase CPU, RAM, storage

### Microservices Consideration

Future migration path to microservices:

```
Monolith → Modular Monolith → Microservices

Potential Services:
- Investment Service
- E-commerce Service
- Payment Service
- Notification Service
- Authentication Service
```

---

## Deployment Architecture

### Production Environment

```
┌───────────────────────┐
│   Load Balancer       │
└──────────┬────────────┘
           │
    ┌──────┴──────┐
    │             │
┌───▼───┐    ┌───▼───┐
│Web    │    │Web    │
│Server │    │Server │
│   1   │    │   2   │
└───┬───┘    └───┬───┘
    └──────┬─────┘
           │
    ┌──────▼──────┐
    │  Database   │
    │   Cluster   │
    └─────────────┘
```

### Monitoring & Logging

- **Application Monitoring** - Laravel Telescope/Horizon
- **Error Tracking** - Sentry/Bugsnag
- **Performance Monitoring** - New Relic/Datadog
- **Log Management** - ELK Stack (Elasticsearch, Logstash, Kibana)

---

## Conclusion

The Growup Agro architecture is designed to be:
- **Maintainable** - Clear structure and documentation
- **Scalable** - Can handle growth in users and data
- **Secure** - Multiple layers of security
- **Testable** - Separated concerns enable easy testing
- **Extensible** - Easy to add new features and modules

For questions or suggestions, please contact the development team.
