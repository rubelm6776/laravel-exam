# Project Architecture Overview

This document provides a high-level view of the Laravel project architecture, modules, and relationships.

---

## 1. Directory Structure

- `app/Console` : Artisan commands and scheduled tasks
- `app/Exceptions` : Application exceptions
- `app/Http/Controllers` : Controllers (API & Web)
- `app/Models` : Eloquent models
- `app/Http/Requests` : FormRequest classes for validation
- `app/Services` : Service classes (business logic)
- `routes` : Route definitions (web.php, api.php)
- `database/migrations` : Database migrations
- `database/seeders` : Database seeders
- `resources/views` : Blade templates
- `resources/lang` : Localization files
- `public` : Public assets

---

## 2. Models

- Category.php
- Media.php
- Post.php
- User.php

---

## 3. Controllers

- `API/AuthController.php`
- `API/CategoryController.php`
- `API/MediaController.php`
- `API/PostController.php`
- `Controller.php`

---

## 4. Routes Overview

- `routes/web.php` : Web routes
- `routes/api.php` : API routes (see API docs for details)

- API Docs: [docs/API Docs](docs/)

- DB Schema Docs: [docs/DatabaseSchema.md](docs/DatabaseSchema.md)


---

## 5. Authentication / Authorization

- Authentication: Laravel Sanctum / JWT (as applicable)
- Roles & Permissions handled via middleware

---

## 6. Deployment / Environment

- Docker-based setup (`docker-compose.yml`)
- `.env` configuration for database, cache, queue, mail
- CI/CD pipeline (if available)