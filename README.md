# Klinik Ajwa — Clinic management (PHP / MySQL)

**Last updated: 26 September 2024**

Klinik Ajwa is a small web application for a clinic lab exercise. It lets staff maintain **doctor** records (`Doktor`) and **patient** records (`pesakit`): registration, listing, search, edit, and delete. The interface is plain PHP with MySQLi and simple HTML forms—suitable for learning server-side form handling and basic CRUD.

## What you need

- **PHP** 7.4+ (8.x is fine) with the **mysqli** extension enabled  
- **MySQL** or **MariaDB**  
- A web server **or** PHP’s built-in development server (see below)

## Database setup

1. Start MySQL/MariaDB.
2. Create the database and tables (adjust path if your shell differs):

   ```bash
   mysql -u root -p < schema.sql
   ```

   If your root user has no password (typical on local XAMPP/MAMP-style setups), you can omit `-p`.

3. Optional: register a doctor via **registerDoktor.php** or insert a test row in MySQL so you can log in on **login.php**.

## Configure the database connection

Edit **`header.php`** if your credentials differ from the defaults:

- Host: `127.0.0.1` (TCP; change to `localhost` if you prefer a Unix socket)
- User: `root`
- Password: empty string `''`
- Database name: `klinik_ajwa`

## Run the project

### Option A — PHP built-in server (quick test)

From this project folder:

```bash
php -S 127.0.0.1:8080
```

Then open in a browser:

- [http://127.0.0.1:8080/login.php](http://127.0.0.1:8080/login.php) — doctor login  
- [http://127.0.0.1:8080/registerDoktor.php](http://127.0.0.1:8080/registerDoktor.php) — register doctor  
- [http://127.0.0.1:8080/register.php](http://127.0.0.1:8080/register.php) — register patient  
- [http://127.0.0.1:8080/ListPesakit.php](http://127.0.0.1:8080/ListPesakit.php) — patient list  
- [http://127.0.0.1:8080/listDoktor.php](http://127.0.0.1:8080/listDoktor.php) — doctor list (also used after login)

### Option B — Apache / XAMPP / MAMP

Copy the project into your web root (e.g. `htdocs`) and open the same PHP URLs through `http://localhost/...`.

## Troubleshooting

- **Connection errors / “No such file or directory” (MySQL):** ensure the database service is running; try `127.0.0.1` in `header.php` instead of `localhost`.  
- **Table not found:** run `schema.sql` and confirm the database name is `klinik_ajwa`.  
- **Case-sensitive server (Linux):** includes use **`header.php`** (lowercase)—keep that filename on the server.

## Repository

Remote: `git@github.com:UmmiHaani/Klinik-Ajwa.git`

---

*Academic / lab project — not hardened for production (e.g. passwords are stored in plain text for demonstration purposes).*
