# 🎬 Netflux — Netflix Clone

A full-stack Netflix-inspired streaming platform built with HTML, CSS, JavaScript, and PHP, backed by a MySQL database.

## 📋 Features

- **User Authentication** — Register, login, and logout with secure password hashing
- **Subscription Plans** — Basic, Standard, and Premium plan selection on registration
- **Multi-Profile Support** — Up to 5 profiles per account (like real Netflix)
- **Movie & Series Catalog** — Categorized into Trending, Continue Watching, Top Picks, and Award Winners
- **My List (Watchlist)** — Add and remove titles from a personal watchlist per profile
- **Watch History** — Tracks progress percentage per title for "Continue Watching"
- **Live Search** — Real-time title search powered by MySQL FULLTEXT indexing
- **REST API** — JSON API endpoints for movies, search, watchlist, and watch history
- **Responsive UI** — Netflix-styled interface using Bebas Neue & DM Sans fonts

## 🛠️ Requirements

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL 8+)
- PHP 8.0+
- A web browser
- phpMyAdmin (included with XAMPP)

## 📁 File Structure

```
Netflix_Clone--main/
├── index.php               # Protected home page (requires login)
├── index.html              # Static landing/splash page
├── App.js                  # Main frontend JavaScript
├── Styles.css              # Global stylesheet
│
├── auth/
│   ├── login.php           # Login page & handler
│   ├── register.php        # Registration page & handler
│   └── logout.php          # Session destroy & redirect
│
├── api/
│   ├── movies.php          # Movies catalog API
│   ├── search.php          # Full-text search API
│   ├── watchlist.php       # Watchlist add/remove/fetch API
│   ├── watch_history.php   # Watch history API
│   └── auth.php            # Auth status API
│
├── config/
│   └── db.php              # PDO database connection (singleton)
│
├── includes/
│   └── session.php         # Session helpers & auth guards
│
└── database/
    └── schema.sql          # Full DB schema + seed data
```

## ⚙️ Setup & Installation

### 1. Place the project folder
Copy the `Netflix_Clone--main` folder into your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\Netflix_Clone--main\
```

### 2. Start XAMPP
Open the XAMPP Control Panel and start both:
- **Apache**
- **MySQL**

### 3. Import the database
1. Go to `localhost/phpmyadmin` in your browser
2. Click **Import** in the top menu
3. Choose `database/schema.sql` and click **Go**

This will automatically create the `netflux` database, all tables, and seed data.

### 4. Configure the database (if needed)
Open `config/db.php` and update the credentials if your XAMPP setup differs:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'netflux');
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');       // your MySQL password
```

### 5. Run the project
Open your browser and go to:
```
localhost/Netflix_Clone--main/
```

## 🗄️ Database Schema

| Table           | Description                                      |
|-----------------|--------------------------------------------------|
| `users`         | Registered accounts with plan & hashed password |
| `profiles`      | Sub-profiles per user (up to 5)                  |
| `movies`        | Full catalog of movies and series                |
| `watchlist`     | Per-profile saved titles (My List)               |
| `watch_history` | Per-profile watch progress (0–100%)              |

## 🔌 API Endpoints

| Method | Endpoint                          | Description                    |
|--------|-----------------------------------|--------------------------------|
| GET    | `/api/movies.php?category=trending` | Fetch movies by category     |
| GET    | `/api/movies.php?id=5`            | Fetch a single movie by ID     |
| GET    | `/api/search.php?q=query`         | Full-text search movies        |
| GET    | `/api/watchlist.php`              | Get current profile's watchlist|
| POST   | `/api/watchlist.php`              | Add/remove a title             |
| GET    | `/api/watch_history.php`          | Get watch history              |
| POST   | `/api/watch_history.php`          | Update watch progress          |

> All API endpoints require an active session (return 401 otherwise).

## 🚀 Usage

1. Navigate to `localhost/Netflix_Clone--main/`
2. Register a new account and choose a subscription plan
3. Log in with your credentials
4. Browse the catalog, add titles to **My List**, and track your watch history
5. Use the search bar to find specific titles

## ⚠️ Troubleshooting

**Blank page or redirect loop**
- Make sure Apache and MySQL are both running in XAMPP
- Confirm the folder is inside `C:\xampp\htdocs\`

**Database connection error**
- Check that the `netflux` database was created via `schema.sql`
- Verify credentials in `config/db.php`

**Login not persisting**
- Ensure `session_start()` is not blocked — check your PHP session config in `php.ini`

## 👥 Authors

Built collaboratively as a group project.
