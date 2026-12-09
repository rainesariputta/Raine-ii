# Doll House

A fictional dark-themed doll shop built with Laravel, Vite, and Tailwind CSS (Home, About, Contact), with a zipper page transition.

## Requirements
PHP 8.3+, Composer, Node.js 22+

## Install
**Windows:** double-click `install.bat`, then `start.bat`.

**Mac/Linux:**
```bash
sh install.sh
php artisan serve
```
Open http://127.0.0.1:8000

Registrations are saved in SQLite. The checkout is a demo (test card 4242 4242 4242 4242 only; no real payments, card numbers are never saved). Admin: on Contact, type `admin123` in Email, submit, then enter password `12456`. Change both in `.env` (ADMIN_USER, ADMIN_PASSWORD) before going online.
