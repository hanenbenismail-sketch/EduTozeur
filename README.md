# EduTozeur – E-Learning Management Platform

EduTozeur is a web-based learning management platform developed with Laravel. It provides a centralized space for managing training courses, trainers, and learner registrations.

## Features

### Admin
- Admin dashboard.
- Manage training courses (CRUD).
- Manage trainers (CRUD).

### Trainer
- Personal trainer dashboard.
- View assigned courses.
- View learner registrations.
- Accept or reject registration requests.

### Learner
- Learner dashboard.
- Browse available courses.
- Register for training courses.
- Track registration status.
- Duplicate registration prevention.

## Technologies

- PHP
- Laravel
- MySQL / MariaDB
- Blade Templates
- Bootstrap 5
- HTML / CSS / JavaScript

## Installation

1. Clone the repository:

   ```bash
   git clone YOUR_REPOSITORY_URL
   cd centreHanen
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file:

   ```bash
   copy .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Configure your database credentials in `.env`.

6. Run database migrations:

   ```bash
   php artisan migrate
   ```

7. Create the storage symbolic link:

   ```bash
   php artisan storage:link
   ```

8. Install frontend dependencies:

   ```bash
   npm install
   npm run build
   ```

9. Start the development server:

   ```bash
   php artisan serve
   ```

Open `http://127.0.0.1:8000` in your browser.

## Project Status

Under development – features are being implemented and tested.

## Author

Hanen Ben Ismail

## License

This project is developed for educational and portfolio purposes.