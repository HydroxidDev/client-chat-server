# Client Chat Server

A simple PHP user account system built with OOP and MySQL. No frameworks.

## Features

- Register and log in
- Dashboard (session-protected)
- Change password
- Delete account
- Dark / light theme

## Stack

- PHP 8.2
- MySQL / MariaDB
- Bootstrap 5
- Vanilla JavaScript

## Setup

1. Drop the folder into `C:\xampp\htdocs\`
2. Start Apache and MySQL in XAMPP
3. Import `database.sql` via phpMyAdmin
4. Copy `config.example.php` → `config.php` and fill in your DB details
5. Open `http://localhost/relayv0.1`

## Demo accounts

Password for all: `Demo1234`

| Email | Role |
|---|---|
| admin@relay.local | admin |
| alice@relay.local | user |
| bob@relay.local | user |
