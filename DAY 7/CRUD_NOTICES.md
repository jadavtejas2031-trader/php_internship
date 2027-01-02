# College Notice Board Management System

## Project Description
The College Notice Board Management System is a PHP and MySQL-based web application that allows colleges to manage and publish notices efficiently.

## Technologies Used
- PHP
- MySQL
- HTML
- CSS
- PDO
- Prepared Statements

## User Roles

### 1. Admin
- Create notices
- View notices
- Edit notices
- Delete notices
- Manage categories

### 2. Faculty
- Create notices
- View notices
- Edit notices
- Delete notices
- Manage categories

### 3. Student
- View all notices
- View individual notice details
- Cannot create, edit, or delete notices or categories

## Main Features
- User Registration and Login
- Role-Based Access Control
- Notice CRUD Operations
- Category CRUD Operations
- Secure Password Hashing
- PDO Prepared Statements
- CSRF Token Protection
- Input Validation
- Session Management

## Project Folder Structure

```text
DAY-6/
    database.php

DAY-7/
    create.php
    index.php
    edit.php
    update.php
    delete.php

DAY-8/
    auth.php
    login.php
    logout.php
    registration.php

NOTICE/
    create.php
    index.php
    view.php
    edit.php
    delete.php
```


## Security
- Passwords are stored using password hashing.
- Database queries use PDO prepared statements.
- CSRF tokens protect POST requests.
- Role-based authorization restricts unauthorized actions.
- Output is escaped using `htmlspecialchars()`.

