# TECHSPHERE — CodeIgniter 4 Digital Newsroom (Final Project)

## Student Details
- **Name:** Vidyashree B N
- **Registration No:** 24UG00390

---

## Project Overview
**TECHSPHERE** is an MVC-based editorial news portal built with **CodeIgniter 4**, **MySQL (`news_app`)**, and **Bootstrap 5**. It uses the shared `news_app` MySQL database while delivering a distinct magazine-style editorial UI (masthead, live wire ticker, split cover story, longform reading view with reading time, horizontal archive search, split auth screens, and a two-column newsroom composer) powered by CodeIgniter 4's routing, route filters, validation, and global CSRF protection.

---

## Features & Pages Covered
| Page | URL Route | Controller Method | Description |
| --- | --- | --- | --- |
| **Home Page** | `/` | `News::index` | Featured Story hero card + Latest News grid of published articles |
| **Article Page** | `/article/{id}` | `News::article` | Full article view with category badge, publish date, author name, summary, image, and body |
| **Category Page** | `/category/{slug}` | `News::category` | Filter published stories by `World`, `Tech`, `Sports`, `Environment`, or `All` |
| **Search Results** | `/search` | `News::search` | Keyword search across title/summary/content + multi-category filter + Latest / Title (A–Z) sort |
| **Login & Sign Up** | `/login`, `/register`, `/logout` | `Auth::login`, `Auth::register` | Secure session authentication (`password_verify`) for visitors and approved reporters |
| **Admin Article List** | `/admin/articles` | `AdminArticle::index` | Protected reporter dashboard listing owned drafts & published stories with View, Edit, Delete |
| **Add / Edit Article Form** | `/admin/articles/new`, `/admin/articles/edit/{id}` | `AdminArticle::create`, `AdminArticle::edit` | Validated article form with JPG/PNG/WEBP image upload and automatic old-image cleanup |

---

## Architecture & Security Highlights
- **MVC Structure:** Dedicated Models (`ArticleModel`, `UserModel`), Controllers (`News`, `Auth`, `AdminArticle`), Helpers (`news_helper`), and Views with template inheritance (`layouts/main.php`) and reusable partials (`news/_article_card.php`).
- **Route Protection:** `ReporterFilter` (`app/Filters/ReporterFilter.php`) guards all `/admin/*` routes so only logged-in approved reporters can access article management.
- **Global CSRF Protection:** Enabled in `app/Config/Filters.php` and included via `csrf_field()` on all `POST` forms (`login`, `register`, `save`, `delete`).
- **Database Schema (`news_app`):** Uses `users` (`id`, `username`, `email`, `phone`, `city`, `password_hash`, `role`, `status`, `created_at`) and `articles` (`id`, `title`, `category`, `summary`, `content`, `image`, `status`, `created_at`, `author_id`).

---

## Tech Stack
- **Framework:** CodeIgniter 4 (v4.7.6)
- **Language:** PHP 8.2+
- **Database:** MySQL / MariaDB (`news_app`)
- **Frontend:** Bootstrap 5, Bootstrap Icons, Custom CSS (`public/css/style.css`)
- **Server:** Apache (XAMPP with `mod_rewrite`)

---

## Setup & Installation (XAMPP)
1. Clone or copy this repository into `C:\xampp\htdocs\codeigniter`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database named `news_app`, and import `database/news_app.sql`.
4. *(Optional)* Copy `env` to `.env` and customize `app.baseURL` or `database.default.*` if your local host/port or DB credentials differ from XAMPP defaults (`http://localhost/codeigniter/public/`, host `localhost`, user `root`, empty password, database `news_app`).
5. Open the application in your browser at:
   `http://localhost/codeigniter/public/`
