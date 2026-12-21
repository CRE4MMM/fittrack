# FitTrack

**FitTrack** is a web-based personal fitness and health tracker built with Laravel 13. It helps users record workouts, monitor body measurements, track fitness goals, and visualize their progress in one place.

## Overview

FitTrack is designed for people who exercise without relying on smartwatches or fitness bands. Users can manually record their activities and monitor their progress through a personal dashboard.

**Target users:** Students and young professionals who want to manage their fitness activities and health progress.

**SDG Alignment:** Goal 3 – Good Health and Well-Being.

## Features

- **Authentication** – User registration, login, and logout.
- **Personal Dashboard** – Overview of workout statistics, duration, and calories.
- **Workout Management** – Create, view, update, and delete workout records, including photo evidence.
- **Body Measurements** – Track body weight and other physical measurements.
- **Fitness Goals** – Create and monitor personal fitness targets.
- **Workout Categories** – Browse available workout categories and activities.
- **Progress Charts** – Visualize weight trends and weekly workout duration.
- **Data Export** – Download workout history in PDF and Excel formats.
- **Workout Templates** – Save and reuse workout routines.
- **Activity Tracking** – Monitor workout streaks, weekly summaries, and personal records.
- **User Profile** – Manage personal information and profile pictures.
- **Responsive UI** – Mobile-friendly interface with dark mode support.

Each user can only access and manage their own personal data.

## Tech Stack

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend framework |
| PHP 8.3+ | Programming language |
| MariaDB / MySQL | Database |
| Bootstrap 5 | Frontend framework |
| Bootstrap Icons | Interface icons |
| Vite | Frontend asset bundling |
| Chart.js | Data visualization |
| Yajra DataTables | Data table management |
| SweetAlert | Notifications |
| Laravel Excel | Excel export |
| Laravel DomPDF | PDF export |

## Database Structure

FitTrack uses eight main database tables:

- `users`
- `kategori_latihan`
- `latihan`
- `log_latihan`
- `pengukuran_tubuh`
- `target`
- `template_latihan`
- `template_latihan_item`

The database is structured using one-to-many relationships to connect users, workout activities, categories, measurements, goals, and workout templates.

## Installation

### Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- MySQL or MariaDB

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/CRE4MMM/fittrack.git
   cd fittrack
   ```

2. Install dependencies:

   ```bash
   composer install
   npm install
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows CMD:

   ```cmd
   copy .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Configure your database in the `.env` file:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fittrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Create a database named `fittrack` in MySQL or MariaDB.

7. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

8. Create the storage symbolic link:

   ```bash
   php artisan storage:link
   ```

9. Build frontend assets:

   ```bash
   npm run build
   ```

10. Start the development server:

    ```bash
    php artisan serve
    ```

11. Open the application:

    ```text
    http://127.0.0.1:8000
    ```

## Project Team

| Name | GitHub |
|---|---|
| Muhammad Haidar Iqbaal | [@CRE4MMM](https://github.com/CRE4MMM) |
| Rafaelino Widya Syahputra | [@SkyDreams21](https://github.com/SkyDreams21) |
| Muhammad Akbar Lutfiansyah | [@akbar271006](https://github.com/akbar271006) |
| Faiz Firjatullah Nuraisma | [@faizfirjatullah](https://github.com/faizfirjatullah) |

---

**FitTrack** – Track your activities. Monitor your progress. Stay healthy.
