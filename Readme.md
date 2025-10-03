
```markdown
# Tinder Clone Backend (Laravel)

This is the **backend API** for the Tinder Clone project, built with **Laravel**.  
It provides RESTful endpoints for people data and managing likes.

---

## 🚀 Features
- API endpoint for fetching people with pagination.
- Exclude already liked people from the main list.
- Endpoint for storing liked people.
- JSON responses for easy integration with React Native frontend.

---

## 📦 Tech Stack
- [Laravel 10](https://laravel.com/)
- [MySQL](https://www.mysql.com/) or PostgreSQL (configurable)
- [Composer](https://getcomposer.org/)

---

## ⚙️ Prerequisites
Before running the project, make sure you have installed:
- [PHP >= 8.1](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [MySQL](https://www.mysql.com/) or compatible database
- [Laravel](https://laravel.com/)

---

## ▶️ Installation

### 1. Clone the Repository
    git clone https://github.com/your-username/tinder-clone-be.git
    cd tinder-clone-be

### 2. Install Dependencies
    composer install

### 3. Start BE
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve
