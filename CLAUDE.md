# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Development Environment

This project uses [DDEV](https://ddev.com/) for local development (Docker-based). All development commands run through DDEV.

```bash
ddev start          # Start the dev environment
ddev stop           # Stop the dev environment
ddev restart        # Restart services
ddev ssh            # SSH into the web container
ddev composer <cmd> # Run Composer commands
ddev php <script>   # Execute a PHP script
ddev mysql          # Access the MariaDB shell
ddev logs           # View container logs
ddev xdebug on/off  # Toggle Xdebug
```

## Stack

- **PHP:** 8.3 via PHP-FPM
- **Web server:** Nginx
- **Database:** MariaDB 11.8
- **Document root:** `public/`
- **Environment variables:** `APP_ENV=local`, `APP_DEBUG=true`

## Project Structure

- `public/` — Web-accessible document root (entry point goes here)
- `.ddev/` — DDEV configuration (Docker, Nginx, PHP, custom commands)

## Стиль кода

- PHPDoc и комментарии: **русский язык**
- `declare(strict_types=1)` обязателен в каждом файле
- Readonly-классы для всех DTO (PHP 8.2+)
- Сервисы: только DI через конструктор, запрещён `new` внутри методов
- Value Objects: иммутабельные, сравнение через `equals()`, не `==`
- Тип `array` без уточнения запрещён — использовать `array<int, Entity>` или конкретный класс
