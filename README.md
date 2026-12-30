# Student Registration and Login System

A web-based Student Registration and Login System developed using HTML, CSS, PHP, and MySQL. The system allows students to create accounts, log in securely, view their dashboard, and manage their profile information.

## Features

- Student registration
- Student login and logout
- Secure password hashing
- Student dashboard
- Display student profile information
- Edit student profile details
- MySQL database integration
- Profile photo upload

## Technologies Used

- HTML5 – website structure
- CSS3 – website styling and layout
- PHP – server-side programming
- MySQL – database management
- PDO – database connectivity
- JavaScript – client-side functionality
- XAMPP – local development server
- Visual Studio Code – code editor
- Git and GitHub – version control and project hosting

## Project Structure

```text
student_Registration/
│
├── .vscode/
│
├── uploads/
│
├── index.html
├── register.php
├── login.php
├── dashboard.php
├── edit_profile.php
├── logout.php
├── database.php
├── database.example.php
├── db.php
├── .gitignore
└── README.md
```

## Requirements

Before running this project, install:

- XAMPP
- PHP
- MySQL
- A web browser
- Visual Studio Code (recommended)

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/mohammednuraman04-beep/student_registration_system.git
```

### 2. Move the Project

Move the project folder into the XAMPP `htdocs` directory.

### 3. Start XAMPP

Start the following services:

- Apache
- MySQL

### 4. Create the Database

1. Open `http://localhost/phpmyadmin/`.
2. Create a database named `student_db`.
3. Create the required `students` table and its columns.

### 5. Configure Database Connection

Create a local `database.php` file using `database.example.php` as a guide.

Update the database connection settings according to your local environment.

### 6. Run the Project

Open the following URL in your browser:

```text
http://localhost/student_Registration/
```

## Security

- Passwords are stored using PHP password hashing.
- Database operations use PDO prepared statements.
- Database credentials are excluded from Git tracking.
- Student sessions are used to protect authenticated pages.

## Future Improvements

- Password reset functionality
- Change password feature
- Improved form validation
- Admin dashboard
- Student search and management
- Improved security and access control
- Better responsive design

## Author

Developed as a student web development project.

## License

This project is licensed under the MIT License. See the `LICENSE` file for details.
