# Twitter Clone

This is my first Laravel project: a simple Twitter-style social media application built for learning and practicing web development.

The project is designed to help me understand how to build a web application with Laravel, connect it to a MySQL database, manage users and posts, and organize an application using Laravel's MVC architecture.

## Project Description

This application provides the foundation for a social media platform where users can create accounts, publish short posts, and interact with content. It is being developed as a learning project and can be expanded with more features over time.

## Planned Features

- User registration and login
- User profiles
- Create, edit, and delete posts
- View a timeline of posts
- Like and interact with posts
- Follow other users
- MySQL database storage
- Laravel migrations, models, and controllers

## Technologies Used

- **Laravel** - PHP web application framework
- **PHP** - Backend programming language
- **MySQL** - Relational database
- **Blade** - Laravel templating engine
- **Eloquent ORM** - Database interaction
- **HTML and CSS** - User interface

## Requirements

Before running the project, make sure you have installed:

- PHP 8.1 or newer
- Composer
- MySQL 8.0 or newer
- Node.js and npm

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/ayhambsmar36-maker/twitter.git
   cd twitter
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   ```

4. Generate the Laravel application key:

   ```bash
   php artisan key:generate
   ```

5. Create a MySQL database named `twitter`.

6. Update the database settings in the `.env` file:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=twitter
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Update `DB_USERNAME` and `DB_PASSWORD` if your MySQL installation uses different credentials.

7. Run the database migrations:

   ```bash
   php artisan migrate
   ```

8. Install and build frontend dependencies if they are used by the project:

   ```bash
   npm install
   npm run build
   ```

9. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

The application will be available at:

```text
http://127.0.0.1:8000
```

## MySQL Database

This project uses MySQL to store application data such as users, posts, likes, and relationships between users.

Make sure that:

- MySQL is running on your computer.
- The `twitter` database exists.
- The database values in `.env` are correct.
- The MySQL user has permission to access the database.

Laravel migrations are stored in the `database/migrations` directory and are used to create and update the database tables.

## Useful Laravel Commands

Run the development server:

```bash
php artisan serve
```

Run migrations:

```bash
php artisan migrate
```

Reset and rebuild the database:

```bash
php artisan migrate:fresh
```

Clear Laravel caches:

```bash
php artisan optimize:clear
```

Run tests:

```bash
php artisan test
```

## Project Structure

- `app/Models` - Eloquent models
- `app/Http/Controllers` - Application controllers
- `app/Http/Requests` - Form validation requests
- `database/migrations` - MySQL database table definitions
- `database/seeders` - Sample database records
- `resources/views` - Blade templates
- `routes/web.php` - Web routes
- `routes/api.php` - API routes

## Learning Goals

As this is my first project, I am using it to practice:

- Laravel MVC architecture
- PHP and object-oriented programming
- MySQL database design
- Eloquent relationships
- User authentication
- Form validation
- Git and GitHub workflow
- Building and organizing a real web application

## Contributing

This is a personal learning project, but suggestions and improvements are welcome. Feel free to open an issue or submit a pull request.

## License

This project is open-sourced software licensed under the MIT license.
