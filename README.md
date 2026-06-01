# Mini Inventory SaaS

Multi-tenant inventory management system built with **CodeIgniter 4**, **PHP 8+**, **MySQL**, and **Bootstrap 5**.

## Features

- User registration and login (JWT + session)
- Company-based multi-tenancy with automatic `company_id` isolation
- `TenantFilter` prevents cross-tenant data access
- RESTful API and responsive Bootstrap UI
- CSRF protection, password hashing, prepared statements

## Quick start

```bash
composer install
cp env .env
# configure database in .env
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

See [INSTALL.md](INSTALL.md) and [docs/API.md](docs/API.md) for full details.

## Architecture

```
app/
├── Controllers/Api/     # REST endpoints
├── Controllers/Web/     # Bootstrap UI
├── Filters/             # AuthFilter, TenantFilter, CSRF
├── Models/              # TenantModel enforces company_id scope
├── Services/            # Auth, JWT, TenantContext
├── Database/Migrations/
└── Views/
```

## Security

- `company_id` is never accepted from clients on inventory routes
- All tenant queries include `WHERE company_id = <session/jwt>`
- Passwords hashed with `password_hash()` / verified with `password_verify()`

## License

MIT
