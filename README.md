# 🎟️ Event Project (Laravel API)

This is a backend project built with **Laravel 11** that manages events, categories, and user bookings.  
It provides powerful APIs for event creation, listing, and booking management with a clean and scalable structure.

---

## 🚀 Features

-   Manage **Categories** (Add, Edit, Delete)
-   Manage **Events** with price, capacity, and schedule
-   Book **Events** with seat count and total price calculation
-   **Soft deletes** supported for safe data removal
-   Clean JSON API responses using **API Resources**
-   Relationships between `Users`, `Events`, and `Bookings`
-   Built using **Laravel 11** + **MySQL**
-   Includes **Postman Collection** for API testing

---

## 🛠️ Installation & Setup

Follow these steps to run the project locally:

```bash
# 1️⃣ Clone the repository
git clone https://github.com/yourusername/event-project.git
cd event-project

# 2️⃣ Install PHP dependencies
composer install

# 7️⃣ Serve the application
php artisan serve


## Structure
event-project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CategoryController.php
│   │   │   ├── EventController.php
│   │   │   └── BookingController.php
│   │   └── Resources/
│   │       ├── CategoryResource.php
│   │       ├── EventResource.php
│   │       └── BookingResource.php
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Event.php
│   │   └── Booking.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── create_categories_table.php
│   │   ├── create_events_table.php
│   │   └── create_bookings_table.php
│   └── seeders/
├── routes/
│   └── api.php
├── .env
├── composer.json
└── README.md

```
