EdGrow Website (PHP + Bootstrap)

Overview

This project is a rebuilt EdGrow website using PHP (compatible with XAMPP), Bootstrap 5, and MySQL (via PDO). The structure includes a public frontend, an admin CMS for managing programs, testimonials, blog posts, and contact submissions, and an SQL dump for easy import.

Quick setup (XAMPP on Windows)

1. Copy files
   - Place the project folder into your XAMPP `htdocs`, e.g. `C:\xampp\htdocs\edgrow`.

2. Create database
   - Start Apache and MySQL from XAMPP Control Panel.
   - Import `edgrow.sql` using phpMyAdmin (http://localhost/phpmyadmin) or command line.

3. Configure database
   - Edit `includes/config.php` and set DB credentials if different from defaults (user: root, password: "").

4. Admin login
   - Visit `http://localhost/edgrow/admin/login.php` and use the seeded admin account.

Files and folders

- `index.php` - Home / Landing page
- `about.php` - About page
- `programs.php` - Programs listing
- `contact.php` - Contact page with form
- `donate.php` - Donation page (payment stubs)
- `blog.php` - Blog list page
- `includes/` - Header, footer, config, DB connection
- `admin/` - Admin dashboard and CRUD pages
- `assets/` - CSS, JS, images
- `edgrow.sql` - SQL schema + sample data

Notes

- This is a minimal, secure starting point. Improve security, add CSRF tokens, password hashing, input validation, and HTTPS before deploying.

Contact

If you want me to customize styling or integrate Stripe/PayPal live payments, tell me which provider and API keys to use (do not share secrets in the repo).

Detailed XAMPP steps and SQL import

1. Start XAMPP
   - Open XAMPP Control Panel and start Apache and MySQL.

2. Copy project to htdocs
   - Copy the `EdGrow` folder to `C:\xampp\htdocs\edgrow` (or rename as you prefer).

3. Import database
   - Open phpMyAdmin at http://localhost/phpmyadmin
   - Click Import, choose the `edgrow.sql` file from the project root and run the import.
   - Or from a PowerShell terminal run:

```
# Import SQL using mysql client (adjust path if needed)
mysql -u root -p < "C:\xampp\htdocs\edgrow\edgrow.sql"
```

4. Configure DB settings
   - Edit `includes/config.php` if your DB user/password differs from the default (root / empty password).

5. Visit site
   - Frontend: http://localhost/edgrow/
   - Admin: http://localhost/edgrow/admin/login.php (seeded admin: `admin` / `admin`)

Verification

- After import, confirm tables exist in phpMyAdmin: `programs`, `testimonials`, `team`, `posts`, `contacts`, `subscribers`, `admins`.
- Add a program via Admin -> Manage Programs and confirm it shows on the homepage.

Security notes

- Passwords are seeded in plaintext for demo purposes; change to hashed passwords before production and update login logic accordingly.
- Use HTTPS in production and add CSRF tokens on forms.
