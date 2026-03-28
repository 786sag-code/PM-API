# Real-Time Collaboration & Project Management API

Production-ready Laravel API backend designed from your provided description:
- API-first and versioned endpoints (`/api/v1`, `/api/v2`)
- Sanctum token authentication with scoped abilities
- Redis-backed caching and client/user rate limiting
- Reverb/WebSocket event broadcast for real-time task updates and board presence
- OpenAPI specification for frontend/mobile/third-party integration
- Dockerized deployment stack (app + reverb + mysql + redis)

## Stack
- Laravel 13 (easily adaptable to Laravel 11 if required)
- PHP 8.3
- MySQL 8.4
- Redis 7
- Laravel Sanctum
- Laravel Reverb
- PHPUnit

## API Highlights
- `POST /api/v1/auth/register`
- `POST /api/v1/auth/login`
- `POST /api/v1/auth/logout`
- `GET /api/v1/me`
- CRUD: `/api/v1/projects`
- Nested tasks: `/api/v1/projects/{project}/tasks`
- Compatibility read endpoints under `/api/v2/projects`

## Quick Start (Docker)
```bash
docker compose up --build
```

API: `http://localhost:8000`  
Reverb WS: `ws://localhost:8080`

## Local Non-Docker Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## OpenAPI
Specification file: `openapi.yaml`

## Testing
```bash
php artisan test
```

## Deployment Notes
- Set `APP_ENV=production` and `APP_DEBUG=false`
- Use managed MySQL + Redis in production
- Configure secure `SANCTUM_STATEFUL_DOMAINS` and token policies
- Run Reverb in dedicated process/container
