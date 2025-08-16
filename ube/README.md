# UBE DBMS — PHP + MySQL + HTML5

A lightweight web app implementing the UBE database system (Schools, Pupils, Teachers, Monitoring) using PHP 8, MySQL, and HTML5.

## Quick Start
1. Create a MySQL database (e.g., `ube_db`).
2. Import the schema:
   ```sql
   SOURCE migrations/schema.sql;
   ```
3. Copy `config/config.sample.php` to `config/config.php` and set DB credentials.
4. Serve the `public/` folder (Apache/Nginx or `php -S localhost:8000 -t public`).
5. Visit `/setup.php` to create the first Admin user.
6. Login at `/index.php`.
