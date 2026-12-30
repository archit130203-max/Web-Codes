# Student Record Management System (Laravel + MySQL)

A small project for Web Technology (BCST33) / Lab (BCSL33), GCET Jammu, 2025 batch.

## What it does
Add, view, search, edit and delete student records, show grades, and show a dashboard.

## How to run (Windows)
1. Install XAMPP (PHP 8.2 or newer), Composer and Git.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open http://localhost/phpmyadmin, go to the SQL tab, and run `database.sql`.
4. In a terminal: `composer create-project laravel/laravel my-project`
5. Copy the `app`, `database`, `public`, `resources` and `routes` folders from this repository folder
   into `my-project`. Choose "Replace" when asked.
6. Open `my-project/.env` and set (remove any `#` in front of these lines):

       DB_CONNECTION=mysql
       DB_HOST=127.0.0.1
       DB_PORT=3306
       DB_DATABASE=student_db
       DB_USERNAME=root
       DB_PASSWORD=

7. Inside `my-project` run:

       php artisan migrate
       php artisan db:seed --class=StudentSeeder
       php artisan serve

8. Open http://127.0.0.1:8000

## Git (Unit I)
    git init
    git add .
    git commit -m "Student record system"
Then create an empty repository on GitHub and follow the push commands it shows.

## Syllabus topics and where they are
| Topic | Where |
|---|---|
| HTTP, client-server, web API | `routes/web.php`, `/api/students` |
| HTML5 semantic tags, forms, tables, validation, accessibility | `resources/views` |
| CSS variables, Flexbox, Grid, media queries, Bootstrap | `public/css/style.css`, layout |
| DOM, events, validation, localStorage, JSON, Fetch | `public/js/app.js` |
| PHP form handling, OOP | `StudentController.php`, `GradeCalculator.php` |
| SQL injection and XSS protection | Eloquent, Blade `{{ }}`, `@csrf` (CSRF) |
| MySQL CRUD | controller + migration |
| Laravel MVC | Model, Views, Controller |

## Viva questions
- **What is MVC?** Model handles data, View shows it, Controller connects them.
- **What is a migration?** PHP code that creates or changes database tables.
- **What is Eloquent?** Laravel's way to use database rows as PHP objects.
- **Why `@csrf`?** It stops other websites from submitting forms as the user.
- **How is XSS stopped?** `{{ }}` converts special characters to plain text.
- **How is SQL injection stopped?** Eloquent sends values separately from the SQL.
- **What happens on Save?** Route -> Controller -> validation -> Model -> MySQL -> redirect.
