# 📄 Form Handler: HTML, PHP & MySQL

A web form that collects a name and an age and stores them in a MySQL database with PHP.

| Form | Result |
|---|---|
| ![Form](screenshot-form.png) | ![Result](screenshot-result.png) |

## Features

- HTML form with client-side validation (required fields, numeric age)
- PHP handler with server-side validation
- **Prepared statements** that protect against SQL injection
- Output escaping that protects against cross-site scripting (XSS)
- Database settings kept in a separate `config.php`

## Project structure

| File | Purpose |
|---|---|
| `index.html` | The form |
| `table.php` | Validates the input and saves it to the database |
| `config.php` | Database connection settings |
| `schema.sql` | Creates the database and the `DEEM` table |

## Running locally (XAMPP / MAMP)

1. Copy the folder into your server's web root (for example `htdocs/form-handler`).
2. Start Apache and MySQL.
3. In phpMyAdmin, import `schema.sql`.
4. Edit `config.php` if your MySQL username or password is different.
5. Open http://localhost/form-handler/.

## Tech

HTML5 · PHP · MySQL · phpMyAdmin
