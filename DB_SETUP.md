Database setup (MySQL / XAMPP)

1) Create the database and import sample data

Using the MySQL command line (from XAMPP shell) or your preferred client:

```bash
# from project src directory
mysql -u root < db/schema.sql
```

Or open `phpMyAdmin` (usually http://localhost/phpmyadmin), create a database named `school_library`, then import `src/db/schema.sql`.

2) Configure connection (if needed)

The PHP API uses `api/db.php` with default credentials `root` + empty password and database `school_library`.
If your MySQL user or password differs, edit `src/api/db.php` and update `$DB_USER`, `$DB_PASS`, and `$DB_NAME`.

3) Serve the site

Place the `src` folder in your XAMPP `htdocs` (it already is). Start Apache & MySQL, then open:

http://localhost/Kibera%20Secondary%20School/school-library-website/src/catalog.html

4) Notes

- The API endpoints are `src/api/books.php` and `src/api/book.php`.
- Front-end will call `api/books.php?q=search&category=CategoryName`.
