# PHP Login/Signup Example

This is a minimal PHP project for user signup and login using a MySQL database named `first_db`.

Files created:
- `config.php` — PDO connection and helper functions (session_start included)
- `init_db.sql` — SQL to create `first_db` and `users` table
- `signup.php` — registration form, validation, password hashing
- `login.php` — login form, authenticate by username or email
- `index.php` — protected dashboard (requires login)
- `logout.php` — destroys session and redirects to login
- `css/style.css` — minimal styling

Setup
1. Ensure MySQL is running (XAMPP control panel) and Apache is serving `/Applications/XAMPP/xamppfiles/htdocs`.
2. Import the database (from macOS terminal):

```bash
# run from terminal (XAMPP default user is root with empty password)
mysql -u root < /Applications/XAMPP/xamppfiles/htdocs/login/init_db.sql
```

3. Open in your browser:
- http://localhost/login/signup.php to register a new user
- http://localhost/login/login.php to log in

Notes
- The DB credentials in `config.php` are set to XAMPP defaults: user `root` with an empty password. Change as needed.
- This is a demo app. For production, enable HTTPS, use stricter session cookie flags, and avoid exposing raw DB errors.
