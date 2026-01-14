# Database Schema Documentation

Database: `laravel`

---

## Table: `cache`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| key | varchar(255) | NO | PRI |  |  |  |
| value | mediumtext | NO |  |  |  |  |
| expiration | int | NO |  |  |  |  |

---

## Table: `cache_locks`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| key | varchar(255) | NO | PRI |  |  |  |
| owner | varchar(255) | NO |  |  |  |  |
| expiration | int | NO |  |  |  |  |

---

## Table: `categories`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| name | varchar(255) | NO | UNI |  |  |  |
| created_at | timestamp | YES |  |  |  |  |
| updated_at | timestamp | YES |  |  |  |  |

---

## Table: `failed_jobs`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| uuid | varchar(255) | NO | UNI |  |  |  |
| connection | text | NO |  |  |  |  |
| queue | text | NO |  |  |  |  |
| payload | longtext | NO |  |  |  |  |
| exception | longtext | NO |  |  |  |  |
| failed_at | timestamp | NO |  | CURRENT_TIMESTAMP | DEFAULT_GENERATED |  |

---

## Table: `job_batches`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | varchar(255) | NO | PRI |  |  |  |
| name | varchar(255) | NO |  |  |  |  |
| total_jobs | int | NO |  |  |  |  |
| pending_jobs | int | NO |  |  |  |  |
| failed_jobs | int | NO |  |  |  |  |
| failed_job_ids | longtext | NO |  |  |  |  |
| options | mediumtext | YES |  |  |  |  |
| cancelled_at | int | YES |  |  |  |  |
| created_at | int | NO |  |  |  |  |
| finished_at | int | YES |  |  |  |  |

---

## Table: `jobs`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| queue | varchar(255) | NO | MUL |  |  |  |
| payload | longtext | NO |  |  |  |  |
| attempts | tinyint unsigned | NO |  |  |  |  |
| reserved_at | int unsigned | YES |  |  |  |  |
| available_at | int unsigned | NO |  |  |  |  |
| created_at | int unsigned | NO |  |  |  |  |

---

## Table: `media`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| file_name | varchar(255) | NO |  |  |  |  |
| file_path | varchar(255) | NO |  |  |  |  |
| mime_type | varchar(255) | NO |  |  |  |  |
| user_id | bigint unsigned | NO | MUL |  |  |  |
| created_at | timestamp | YES |  |  |  |  |
| updated_at | timestamp | YES |  |  |  |  |

---

## Table: `migrations`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | int unsigned | NO | PRI |  | auto_increment |  |
| migration | varchar(255) | NO |  |  |  |  |
| batch | int | NO |  |  |  |  |

---

## Table: `password_reset_tokens`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| email | varchar(255) | NO | PRI |  |  |  |
| token | varchar(255) | NO |  |  |  |  |
| created_at | timestamp | YES |  |  |  |  |

---

## Table: `personal_access_tokens`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| tokenable_type | varchar(255) | NO | MUL |  |  |  |
| tokenable_id | bigint unsigned | NO |  |  |  |  |
| name | text | NO |  |  |  |  |
| token | varchar(64) | NO | UNI |  |  |  |
| abilities | text | YES |  |  |  |  |
| last_used_at | timestamp | YES |  |  |  |  |
| expires_at | timestamp | YES | MUL |  |  |  |
| created_at | timestamp | YES |  |  |  |  |
| updated_at | timestamp | YES |  |  |  |  |

---

## Table: `posts`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| user_id | bigint unsigned | NO | MUL |  |  |  |
| category_id | bigint unsigned | NO | MUL |  |  |  |
| title | varchar(255) | NO |  |  |  |  |
| content | text | NO |  |  |  |  |
| published | tinyint(1) | NO |  | 0 |  |  |
| created_at | timestamp | YES |  |  |  |  |
| updated_at | timestamp | YES |  |  |  |  |

---

## Table: `sessions`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | varchar(255) | NO | PRI |  |  |  |
| user_id | bigint unsigned | YES | MUL |  |  |  |
| ip_address | varchar(45) | YES |  |  |  |  |
| user_agent | text | YES |  |  |  |  |
| payload | longtext | NO |  |  |  |  |
| last_activity | int | NO | MUL |  |  |  |

---

## Table: `users`

| Column | Type | Null | Key | Default | Extra | Comment |
|--------|------|------|-----|---------|-------|---------|
| id | bigint unsigned | NO | PRI |  | auto_increment |  |
| name | varchar(255) | NO |  |  |  |  |
| email | varchar(255) | NO | UNI |  |  |  |
| email_verified_at | timestamp | YES |  |  |  |  |
| password | varchar(255) | NO |  |  |  |  |
| role | enum('admin','author') | NO |  | author |  |  |
| remember_token | varchar(100) | YES |  |  |  |  |
| created_at | timestamp | YES |  |  |  |  |
| updated_at | timestamp | YES |  |  |  |  |

---
