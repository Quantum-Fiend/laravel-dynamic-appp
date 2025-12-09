# Online Education Platform

## Overview
A comprehensive Online Education & E-Learning Platform built with **Laravel 12**. This application provides a robust environment for students to browse courses, view instructor profiles, and sign up for online learning. It features a modern, responsive frontend and a powerful backend framework.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

## Features
- **Course Management:** Browse a catalogue of available courses with detailed descriptions.
- **Instructor Profiles:** Meet the skilled instructors behind the courses.
- **Student Testimonials:** Read reviews from happy students.
- **User Registration:** Easy sign-up process for new students.
- **Responsive Design:** Optimized for all devices (Desktop, Tablet, Mobile).

## Technology Stack
- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade Templates, TailwindCSS, Bootstrap 4 (Legacy components)
- **Database:** MySQL 8.0
- **Containerization:** Docker & Docker Compose

## Getting Started

### Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop) installed on your machine.
- **OR** PHP 8.2+, Composer, and MySQL installed locally (for non-Docker setup).

### Installation (Recommended: Docker)

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-dynamic-appp
   ```

2. **Setup Environment**
   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```

3. **Start Containers**
   Build and start the application containers:
   ```bash
   docker-compose up -d --build
   ```

4. **Install Dependencies & Setup**
   Run the following commands inside the container to install dependencies and set up the database:
   ```bash
   # Install PHP dependencies
   docker-compose exec app composer install

   # Generate Application Key
   docker-compose exec app php artisan key:generate

   # Run Database Migrations
   docker-compose exec app php artisan migrate

   # Install Frontend Dependencies & Build
   docker-compose exec app npm install
   docker-compose exec app npm run build
   ```

5. **Access the Application**
   Open your browser and navigate to:
   [http://localhost:8000](http://localhost:8000)

---

### Manual Installation (Without Docker)

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Configure your database settings in the `.env` file.*

3. **Database Migration**
   ```bash
   php artisan migrate
   ```

4. **Serve Application**
   ```bash
   npm run build
   php artisan serve
   ```
   Access at [http://localhost:8000](http://localhost:8000).

## Contributing
Contributions are welcome! Please fork the repository and submit a pull request.

## License
The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
