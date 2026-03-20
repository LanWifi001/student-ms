# 📦 Product Management System (Laravel CRUD)

This project is a transformed version of the original Student Management System, repurposed into a **Product Management System** to handle inventory and cataloging.

## 🛠️ Project Overview

The application provides a full **CRUD** (Create, Read, Update, Delete) interface for managing products. It uses Laravel 11/12, Eloquent ORM for database interactions, and Vite for asset processing.

### Key Modifications:

  * **Entity Migration:** Changed the core entity from `Student` to `Product`.
  * **Mass Assignment:** Configured the `Product` model with `$fillable` attributes for secure data entry.
  * **Logic Flow:** Refactored the Controller and Routes to handle product data (name, price, stock, etc.).

-----

## 🗄️ Database Schema

Based on the `App\Models\Product` model, the database table includes:

| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | BigInt | Primary Key |
| `name` | String | Commercial name of the product |
| `description`| Text | Detailed info/specs of the item |
| `price` | Decimal | Unit price (formatted to 2 decimal places) |
| `stock` | Integer | Current quantity available in the warehouse |
| `category` | String | Product grouping (e.g., Electronics, Apparel) |
| `timestamps` | Datetime | Created and Updated tracking |

-----

## 🚀 Getting Started

1.  **Clone & Install:**

    ```bash
    git clone <your-repo-link>
    composer install
    npm install
    ```

2.  **Environment Configuration:**

      * Create your `.env` file and set your `DB_DATABASE`.
      * Run `php artisan key:generate`.

3.  **Database Setup:**
    Run the following to refresh the schema and populate it with the new Product data:

    ```bash
    php artisan migrate:fresh --seed
    ```

4.  **Launch:**

    ```bash
    php artisan serve
    # In a separate terminal:
    npm run dev
    ```

-----

## 📸 CRUD Demonstration

![A screenshot of the project](public/1.png)
![A screenshot of the project](public/2.png)
![A screenshot of the project](public/3.png)