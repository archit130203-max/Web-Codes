# Student Record Management System

A small web project made with Laravel, PHP and MySQL.

## About Laravel
Laravel is a free PHP framework for building web applications.
It follows the MVC pattern:

- **Model:** handles the data in the database
- **View:** the pages the user sees (Blade files)
- **Controller:** connects the Model and the View

## About the project
This project stores student records. You can:

- Add, view, edit and delete students
- Search by name or roll number
- See each student's grade
- View total students, average marks and topper on the dashboard
- Switch between dark and light mode

## Technologies used
PHP, Laravel, MySQL, HTML, CSS, Bootstrap and JavaScript

## Project folders
| Folder or file | What it contains |
|---|---|
| `app` | Model, Controller and grade class |
| `database` | Table structure and sample data |
| `resources` | Web pages (Blade views) |
| `routes` | URLs of the project |
| `public` | CSS and JavaScript |
| `database.sql` | Creates the database |

## How to run
1. Create a new Laravel project with Composer.
2. Copy the `app`, `database`, `public`, `resources` and `routes` folders into it.
3. Set the MySQL database details in the `.env` file.
4. Run `php artisan migrate`
5. Run `php artisan db:seed --class=StudentSeeder`
6. Run `php artisan serve`
