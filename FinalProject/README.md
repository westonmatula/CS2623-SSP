
# Personal Task Tracker

## Project Description

The Personal Task Tracker is a PHP and MySQL web application that allows users to organize and manage their daily tasks.

Users can create an account, log in, add tasks, update existing tasks, and delete tasks. Each user can only access their own tasks.

## Features

- User registration and login
- Secure password hashing
- Session-based authentication
- Add, edit, and delete tasks
- Task categories
- Low, medium, and high priorities
- Pending, in-progress, and completed statuses
- Task due dates
- Overdue task highlighting
- Search tasks by title
- Filter tasks by status and priority
- PDO prepared statements
- Input validation and error handling

## Technologies Used

- PHP
- MySQL / MariaDB
- PDO
- HTML
- CSS
- PHP Sessions

## Database

The application uses a MySQL database named `cs2623_final` locally and `user3307_db` on Apollo.

The database contains three tables:

- users
- categories
- tasks

The categories table includes Work, School, Personal, Health, and Finance.

## Installation

1. Create the database.
2. Import the provided SQL database structure.
3. Update the database credentials in `config.php`.
4. Place the FinalProject folder in the web server directory.
5. Open `index.php` in a browser.

## Security

The application uses password hashing, password verification, prepared SQL statements, session authentication, output escaping, and task ownership checks.

## Author

Weston Matula

## Course

CS-2623 Server-Side Programming
