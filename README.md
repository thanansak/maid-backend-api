#  Maid — Backend API (Laravel)

ระบบจัดการแม่บ้าน — ฝั่ง Backend API

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 12 (PHP 8.4+) |
| Auth | Laravel Sanctum (SPA cookie-based) |
| Roles & Permissions | spatie/laravel-permission |
| Media / File Upload | spatie/laravel-medialibrary |
| Database | MySQL 8.0 |
| UUID | Laravel HasUuids trait |

## Getting Started

```bash
# ใช้ Docker (แนะนำ) — ดู root README.md
docker compose up -d

# หรือรันเอง
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## API Architecture

Backend ทำหน้าที่เป็น **API only** — ไม่มี Blade views สำหรับ frontend

### Authentication

- Sanctum SPA (cookie-based) — frontend ต้องเรียก `GET /sanctum/csrf-cookie` ก่อน login
- `POST /api/login` → session-based auth
- `GET /api/user` → ข้อมูล user + roles + permissions

### Role Hierarchy

| Level | Role | Description |
|-------|------|-------------|
| 4 | developer | เห็นและทำได้ทุกอย่าง (Gate::before bypass) |
| 3 | superadmin | เห็น developer ไม่ได้ |
| 2 | admin | เห็น superadmin ไม่ได้ |
| 1 | user | สิทธิ์จำกัดตาม role permissions |

## API Modules

### Core Business

| Module | Endpoint | Features |
|--------|----------|----------|
| พนักงาน | `/api/employees` | CRUD, publish, sort, photo upload, scoped contracts & salaries |
| สัญญาพนักงาน | `/api/employees/{id}/contracts` | Nested CRUD + file upload |
| เงินเดือน | `/api/employees/{id}/salaries` | Nested CRUD |
| กลุ่มพนักงาน | `/api/group-employees` | Batch create (employee_ids[]) |
| เข้างาน | `/api/time-attendances` | Daily check-in (upsert by date+employee), leave auto-sync |
| แจ้งลา | `/api/leave-days` | CRUD + auto-sync attendance (approved → status=leave) |

### Customers

| Module | Endpoint | Features |
|--------|----------|----------|
| ลูกค้า | `/api/customers` | CRUD, publish, sort, expanding properties |
| ทรัพย์สิน | `/api/customer-properties` | CRUD, publish, sort, auto WorkAssignment |
| สัญญาจ้าง | `/api/customer-contracts` | CRUD, publish, sort |

### Income & Expense

| Module | Endpoint | Features |
|--------|----------|----------|
| หมวดหมู่ | `/api/income-expense-categories` | CRUD, publish, sort |
| รายรับ | `/api/incomes` | CRUD + VAT + หัก ณ ที่จ่าย |
| รายจ่าย | `/api/expenses` | CRUD + VAT + หัก ณ ที่จ่าย |

### Schedule Notifications

| Module | Endpoint | Features |
|--------|----------|----------|
| นัดหมาย | `/api/schedule-notifications` | CRUD, publish, sort, ส่งอีเมลเมื่อสร้าง, Scheduler ส่งแจ้งเตือนอัตโนมัติ 07:00 |

### Master Data (CRUD + publish + sort)

`/api/prefixes`, `/api/genders`, `/api/banks`, `/api/education-levels`, `/api/positions`, `/api/public-holidays`, `/api/leave-types`

### System

| Module | Endpoint | Features |
|--------|----------|----------|
| ผู้ใช้งาน | `/api/users` | CRUD + avatar upload + role assign |
| บทบาท | `/api/roles` | CRUD + permissions sync |
| สิทธิ์ | `/api/permissions` | Batch create + CRUD |
| ตั้งค่า | `/api/settings` | Key-Value + media (logo, favicon, og-image) |
| โปรไฟล์ | `/api/profile` | Update info, avatar, password |

### Enum Endpoints

| Endpoint | Returns |
|----------|---------|
| `GET /api/employee-types` | ประจำ, ชั่วคราว, ต่างชาติ, ทดแทน |
| `GET /api/employee-contract-statuses` | active, waiting_renewal, expire, cancel |
| `GET /api/vat-types` | none, vat_7 |
| `GET /api/withholding-tax-types` | none, tax_1, tax_3, tax_5 |

## Controller Patterns

### Standard CRUD (findOrNew)

รวม create + update ไว้ใน `store()` ด้วย `findOrNew`:

```php
public function store(Request $request): JsonResponse
{
    $model = Model::findOrNew($request->id);
    $model->fill($validated)->save();
    return response()->json($model, $model->wasRecentlyCreated ? 201 : 200);
}
```

### Publish Toggle

```php
public function publish(Model $model): JsonResponse
{
    $model->update(['publish' => !$model->publish]);
    return response()->json($model);
}
```

### Sort (Batch Reorder)

```php
public function sort(Request $request): JsonResponse
{
    foreach ($validated['orderedIds'] as $index => $id) {
        Model::where('id', $id)->update(['sort' => $index]);
    }
    return response()->json(['message' => 'Reordered successfully.']);
}
```

## Scheduler (Laravel Schedule)

ระบบใช้ Laravel Scheduler ส่งอีเมลแจ้งเตือนนัดหมายอัตโนมัติ:

- **Command:** `php artisan schedule:send-reminders` — ดึงนัดวันนี้ที่ `notified_at = null` + มี email → ส่ง Mail → อัพเดท `notified_at`
- **Schedule:** รันทุกวัน 07:00 น. (ลงทะเบียนใน `routes/console.php`)
- **Docker:** container `maid-scheduler` รัน `php artisan schedule:work` ตลอดเวลา

```bash
# ทดสอบ manual
docker compose exec backend php artisan schedule:send-reminders

# ดู log scheduler
docker compose logs scheduler --tail=50
```

## Project Structure

```
meeting-maid-backend-api/
├── app/
│   ├── Console/Commands/         # Artisan commands
│   │   └── SendScheduleReminders.php  # ส่งอีเมลนัดหมายวันนี้
│   ├── Enums/                    # PHP 8.1 native enums
│   │   ├── EmployeeTypeEnum.php
│   │   ├── EmployeeStatusTypeEnum.php
│   │   ├── VatTypeEnum.php
│   │   └── WithholdingTaxPercentageEnum.php
│   ├── Helpers/
│   │   └── RoleHierarchy.php     # Role level guards
│   ├── Http/Controllers/         # 29 API controllers
│   ├── Mail/                     # Mailable classes
│   │   └── ScheduleNotificationMail.php
│   └── Models/                   # Eloquent models (HasUuids)
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── RolePermissionSeeder.php  # All permissions + 4 roles
│       ├── UserSeeder.php            # Test users
│       ├── PrefixSeeder.php
│       ├── GenderSeeder.php
│       ├── BankSeeder.php
│       ├── EducationLevelSeeder.php
│       ├── PositionSeeder.php
│       └── SettingSeeder.php
├── routes/
│   ├── api.php                 # All API routes (auth:sanctum)
│   └── console.php             # Laravel Scheduler (schedule:send-reminders daily 07:00)
└── lang/
    └── th/validation.php       # Thai validation messages
```

## Seeders

```bash
# Run all seeders
docker compose exec backend php artisan db:seed

# Run specific seeder (e.g. after adding permissions)
docker compose exec backend php artisan db:seed --class=RolePermissionSeeder

# Fresh migration + seed
docker compose exec backend php artisan migrate:fresh --seed

# Generate fake data (dev only)
curl http://localhost:8000/api/seed-fake-data
```
