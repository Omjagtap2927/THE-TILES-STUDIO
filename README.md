# The Tiles Studio – Complete E-Commerce Website

> A full-featured PHP & MySQL based e-commerce platform for browsing and purchasing tiles, bathroom products, kitchen products, wall tiles, floor tiles, and granites. Includes user authentication, shopping cart, checkout (Cash on Delivery & Online Payment), order management, feedback system, and an admin dashboard.

**GitHub Repository:** https://github.com/Omjagtap2927/THE-TILES-STUDIO.git
### 👥 Project Contributors
- **[Omkar Jagtap](https://github.com/Omjagtap2927)** – Full-Stack Development, Backend Architecture & Database
- **[Rutuja Pawar](https://github.com/rutujadpawar)** – UI/UX Design (User & Admin Interfaces)

---


## 📋 Table of Contents

1. [Overview](#overview)
2. [Features](#features)
3. [Tech Stack](#tech-stack)
4. [Project Structure](#project-structure)
5. [Database Setup](#database-setup)
6. [Installation & Setup](#installation--setup)
7. [Usage](#usage)
8. [Admin Panel](#admin-panel)
9. [File Descriptions](#file-descriptions)
10. [Screenshots Guide](#screenshots-guide)
11. [Contributing](#contributing)

---

## ✨ Features

### Customer Features
- 🏠 **Home Page** – Hero slider with featured categories and staff introduction
- 🛍️ **Product Catalog** – Browse Bathroom, Kitchen, Wall Tiles, Floor Tiles, and Granites
- 🔍 **Product Details** – Dedicated view pages for each product
- 🛒 **Shopping Cart** – Add, update quantity, and remove items; session-based cart
- 💳 **Checkout** – Cash on Delivery or Online Payment with shipping address form
- 🧾 **Order History** – View past orders (My Orders page)
- 🔐 **User Authentication** – Secure registration and login with hashed passwords
- 📝 **Feedback** – Submit customer feedback/reviews
- 📍 **Location** – Google Map integration for store location
- 📱 **Responsive Design** – Mobile-friendly UI with Swiper sliders and Font Awesome icons

### Admin Features

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | PHP 7.x / 8.x |
| **Database** | MySQL / MariaDB |
| **Frontend** | HTML5, CSS3, JavaScript |
| **Styling** | Custom CSS (`css/style.css`), Font Awesome 5/6 |
| **Sliders/Carousels** | Swiper.js (v7) |
| **PDF Generation** | jsPDF (for admin feedback export) |
| **Server** | Apache (XAMPP) |
| **Icons** | Font Awesome |

---

## 📁 Project Structure

```
The Tiles Studio 2/
├── about.php                  # About Us page with reviews carousel
├── admin_dashboard.php        # Admin panel (users, products, orders, feedback)
├── admin_delete_product.php   # Delete product from admin
├── admin_login.php            # Admin login page
├── admin_logout.php           # Admin logout
├── Cart.php                   # Shopping cart page
├── checkout.php               # Checkout & order placement
├── COD.php                    # Cash on Delivery handler
├── config.php                 # Database connection configuration
├── customerlogin.php          # Customer login handler
├── customersignup.php         # Customer registration handler
├── feedback.php               # Feedback form page
├── feedback_form.php          # Feedback form processing
├── functions.php              # Helper functions (check_login, random_num)
├── home.php                   # Home page (landing)
├── img.php                    # Images gallery page
├── index.php                  # Redirect to home.php
├── location.php               # Store location / Google Map
├── login.php                  # Customer login page
├── login2.php                 # Alternate login page
├── logout.php                 # Customer logout
├── my_orders.php              # User order history
├── onlinepay.php              # Online payment page
├── package.php                # Packages page

---

## 🗄️ Database Setup

### 1. Start Apache & MySQL
Open **XAMPP Control Panel** and start:
- Apache
- MySQL

### 2. Create Databases
Open phpMyAdmin (`http://localhost/phpmyadmin`) and create the following databases:

```sql
-- Main application database
CREATE DATABASE table;

-- Products database
CREATE DATABASE Products_details;

-- Feedback database
CREATE DATABASE feedback_db;
```

### 3. Create Tables

**Users table** (in `table` database):
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
```

**Orders table** (in `Products_details` database):
```sql
CREATE TABLE `order` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50),
    name VARCHAR(100),
    number VARCHAR(20),
    email VARCHAR(100),
    method VARCHAR(50),
    street VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100),

---

## 🚀 Installation & Setup

### Step 1: Download / Clone the Project
```bash
# Using Git
git clone https://github.com/Omjagtap2927/THE-TILES-STUDIO.git

# Or download the ZIP and extract to your htdocs folder
```

### Step 2: Place in htdocs
Copy the project folder to your XAMPP htdocs directory:
```
C:\xampp\htdocs\The Tiles Studio 2\
```

### Step 3: Configure Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create the databases and tables as shown in [Database Setup](#database-setup)
3. Update `config.php` if your MySQL credentials differ:
```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'table');

---

## 💻 Usage

### For Customers
1. Visit `home.php` – browse the homepage
2. Click **Products** to view categories
3. Click **Show More** under any category to see products
4. Click **View** on a product to see details
5. Add products to cart from product pages
6. Go to **Cart** to review and adjust items
7. Click **Check Out** to enter shipping details and place order
8. Choose **Cash on Delivery** or **Online Payment**
9. View your orders in **My Orders** (after login)
10. Submit feedback via the **Feedback** link

### For Administrators

---

## 🛠️ Admin Panel

The admin panel is located at `admin_dashboard.php` and includes:

| Tab | Description |
|-----|-------------|
| 📊 Dashboard | Overview stats: users, products, orders, feedback |
| 👥 Users | List of registered users with delete option |
| 📦 Products | Product catalog with images, names, prices |
| 📋 Orders | All customer orders with invoice PDF links |
| 💬 Feedback | Customer feedback entries with PDF export |

---

## 📄 File Descriptions

### Core Pages
| File | Purpose |
|------|---------|
| `index.php` | Redirects to `home.php` |
| `home.php` | Landing page with slider, staff, and product categories |
| `about.php` | About us, company info, customer reviews |
| `products.php` | Main product categories listing |
| `Cart.php` | Shopping cart with quantity controls and checkout |
| `checkout.php` | Order form with shipping & payment details |
| `payment.php` | Payment processing |
| `onlinepay.php` | Online payment page |
| `COD.php` | Cash on Delivery handler |
| `my_orders.php` | User's order history |
| `login.php` | Customer login |
| `register.php` | Customer registration |
| `logout.php` | Customer logout |
| `welcome.php` | Welcome page after login |
| `feedback.php` / `feedback_form.php` | Customer feedback system |
| `location.php` | Store location with Google Map |
| `img.php` | Image gallery |

### Admin Pages
| File | Purpose |
|------|---------|
| `admin_login.php` | Admin authentication |
| `admin_dashboard.php` | Main admin panel with tabs |
| `admin_delete_product.php` | Delete a product |
| `admin_logout.php` | Admin logout |

### Product Detail Pages
| File | Category |
|------|----------|
| `show_more.php` | Bathroom Products |
| `show_more2.php` | Kitchen Products |
| `show_more3.php` | Wall Tiles |
| `show_more4.php` | Floor Tiles |
| `show_more5.php` | Granites |
| `Viewbathtub.php` | Bathtub details |
| `Viewmirror.php` | Mirror details |
| `Viewsink.php` | Sink details |
| `Viewshower.php` | Shower details |
| `Viewaccessories.php` | Accessories details |
| `Viewkitchensink.php` | Kitchen sink details |

---

## 📸 Screenshots Guide

To add your own screenshots to this README:

1. Run the application locally
2. Navigate to each page and take screenshots:
   - Home page (`http://localhost/.../home.php`)
   - Products page (`http://localhost/.../products.php`)
   - Cart page (`http://localhost/.../Cart.php`)
   - Checkout page (`http://localhost/.../checkout.php`)
   - Login/Register pages
   - Admin dashboard (`http://localhost/.../admin_login.php`)
3. Save screenshots as `.jpg` or `.png` in the `images/` folder
4. Update the image paths in the [Screenshots](#screenshots) section at the top of this README


---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Bug Reports & Feature Requests

---

## 📞 Contact

**Created by:**
- Mr. Omkar Jagtap
- Miss. Rutuja Pawar

**Store Location:**
Plot No.C 1/1-B, Akkalkot Road MIDC, Solapur MIDC, Solapur - 413006, Opposite MIDC Post Office

**Contact:**
- 📞 +91-8669212719
- 📞 +91-9822217705
- 📧 omjagtap2991@gmail.com
- 📧 rutujapawar434@gmail.com

**Social Media:**
- 📘 [Facebook](http://www.facebook.com/Tile-Studio-Solapur-143028776306069/)
- 📷 [Instagram](http://instagram.com/tile_studio_solapur?igshid=YmMyMTA2M2Y)
- 🐦 Twitter (via `twitter.php`)
- 📋 [JustDial](https://www.justdial.com/Solapur/Tile-Studio-Opposite-MIDC-Post-Office-Solapur-MIDC/9999PX217-X217-160511181317-Q6E2_BZDET)

---

## 🙏 Acknowledgments

- [Swiper.js](https://swiperjs.com/) – Touch slider library
- [Font Awesome](https://fontawesome.com/) – Icons
- [jsPDF](https://github.com/MrRio/jsPDF) – PDF generation for admin feedback export
- [Bootstrap](https://getbootstrap.com/) – Login/register form styling
- [Online Logo Maker](https://onlinelogomaker.com) – Logo design

---

⭐ **If you found this project helpful, please consider giving it a star on GitHub!**
Use the GitHub Issues tab to report bugs or request new features.

---

## 📄 License

This project is created for educational/mini-project purposes. All rights reserved by the creators.
Example markdown syntax:
```markdown
![Home Page](./images/home-screenshot.jpg)
```
| `Viewkitchenwall.php` | Kitchen wall details |

### Utilities
| File | Purpose |
|------|---------|
| `config.php` | Database connection |
| `functions.php` | Helper functions (`check_login`, `random_num`) |
| `update_cart.php` | AJAX cart update endpoint |
| `save_invoice.php` | Save invoice PDFs |
| `css/style.css` | Main stylesheet |
| `js/script.js` | Custom JavaScript |
| `Readme.txt` | Font installation instructions |

To generate feedback PDFs, the admin panel uses **jsPDF** library (loaded via CDN).
1. Go to `login.php` and click **Login as Admin** (or go directly to `admin_login.php`)
2. Login with:
   - **Username:** `admin`
   - **Password:** `admin123`
3. Use the sidebar to manage:
   - **Dashboard** – view statistics
   - **Users** – manage customer accounts
   - **Products** – manage product catalog
   - **Orders** – view orders and download invoices
   - **Feedback** – view and export customer feedback to PDF
```

### Step 4: Run the Application
Open your browser and navigate to:
```
http://localhost/The%20Tiles%20Studio%202/
```
Or directly:
```
http://localhost/The%20Tiles%20Studio%202/home.php
```

### Step 5: Install Fonts (Optional)
For custom fonts used in the logo, see `Readme.txt`:
1. Download fonts from the links in `Readme.txt`
2. Double-click each `.ttf` file and click **Install**
    pin_code VARCHAR(20),
    total_products TEXT,
    total_price DECIMAL(10,2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    invoice_filename VARCHAR(255)
);
```

**Image/Products table** (in `Products_details` database):
```sql
CREATE TABLE image (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pname VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT,
    image VARCHAR(255)
);
```

**Feedback table** (in `feedback_db` database):
```sql
CREATE TABLE feedback_form (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50),
    lname VARCHAR(50),
    mailid VARCHAR(100),
    country VARCHAR(100),
    subject TEXT
);
```

> ⚠️ **Note:** The `config.php` file uses default XAMPP credentials: username `root`, password empty `''`. Update if your setup differs.
├── payment.php                # Payment processing
├── products.php               # Products listing page
├── README.md                  # This file
├── register.php               # Customer registration page
├── reset-password.php         # Password reset page
├── save_invoice.php           # Save generated invoice
├── show_more.php              # Bathroom products detail
├── show_more2.php             # Kitchen products detail
├── show_more3.php             # Wall tiles detail
├── show_more4.php             # Floor tiles detail
├── show_more5.php             # Granites detail
├── update_cart.php            # AJAX cart quantity update
├── Viewaccessories.php        # View bathroom accessories
├── Viewbathtub.php            # View bathtub products
├── Viewkitchensink.php        # View kitchen sink products
├── Viewkitchenwall.php        # View kitchen wall products
├── Viewmirror.php             # View mirror products
├── Viewshower.php             # View shower products
├── Viewsink.php               # View sink products
├── welcome.php                # Welcome page after login
├── css/
│   └── style.css              # Main stylesheet
├── images/                    # All product & UI images
│   ├── bathroom/
│   ├── floor/
│   ├── granite/
│   ├── home page image 3/
│   ├── kitchen/
│   └── wall/
├── invoices/                  # Generated invoice PDFs
├── js/
│   └── script.js              # Custom JavaScript
└── Readme.txt                 # Font installation instructions
```
- 🔐 **Admin Login** – Secure admin panel access
- 👥 **User Management** – View and delete registered users
- 📦 **Product Management** – View and delete products
- 📋 **Order Management** – View all orders with invoice download
- 💬 **Feedback Management** – View customer feedback and export to PDF
- 📊 **Dashboard Stats** – Overview cards for users, products, orders, and feedback
12. [License](#license)
13. [Contact](#contact)

---

## 🎯 Overview

**The Tiles Studio** is a PHP-based online tile store that allows customers to browse products by category, add items to a shopping cart, place orders with Cash on Delivery (COD) or online payment, and manage their account. Store administrators have access to a dedicated dashboard to manage users, products, orders, and customer feedback.

The project was created by **Mr. Omkar Jagtap** and **Miss. Rutuja Pawar** as a college/mini-project.

### 👤 About Us
![About](./images/aboutus.jpg)
*About page with company details, contact info, and customer reviews carousel.*

### 🔐 Login & Register
![Login](./images/login.jpg)
*User login and registration pages with secure password hashing.*

### 🛠️ Admin Dashboard
> 📸 **Screenshot placeholder** – Add `images/admin.jpg` after running the app locally.
*Admin panel for managing users, products, orders, and feedback with PDF export.*
