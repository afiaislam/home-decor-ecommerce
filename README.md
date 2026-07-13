# DecoCrafto - Home Decor E-commerce Website

DecoCrafto is a full-stack home decor e-commerce website developed using **PHP, MySQL, HTML5, CSS3, and JavaScript**.

The platform allows users to explore home decor products, view product details, create an account, log in, add products to their cart, and complete the checkout process through a clean and responsive interface.

---

## Live Demo

🌐 Website: https://home-decor.gamer.gd

---

## Screenshot

![DecoCrafto Home Page](screenshots/home-page.png)

---

# Features

### User Authentication

- User registration
- User login
- User account management

### Product Management

- Browse home decor products
- View product details
- Display product information dynamically

### Shopping Features

- Add products to cart
- Manage cart items
- Checkout process

### Other Features

- Responsive user interface
- Dynamic content using PHP
- MySQL database integration

---

# Technologies Used

| Technology | Purpose                       |
| ---------- | ----------------------------- |
| HTML5      | Structure of the website      |
| CSS3       | Styling and responsive design |
| JavaScript | Client-side interactions      |
| PHP        | Backend development           |
| MySQL      | Database management           |

---

# Project Structure

```text
DecoCrafto/
│
├── photo/
├── screenshots/
│   └── home-page.png
│
├── index.php
├── login.php
├── signup.php
├── product-details.php
├── cart.php
├── checkout.php
│
├── db.php
├── style.css
├── script.js
│
├── home_decor.sql
├── README.md
└── .gitignore
```

---

# Installation & Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/afiaislam/home-decor-ecommerce.git
```

### 2. Move Project to XAMPP

Copy the project folder into the XAMPP `htdocs` directory.

Example:

```text
C:\xampp\htdocs\DecoCrafto
```

### 3. Start XAMPP

Start:

- Apache
- MySQL

from the XAMPP Control Panel.

### 4. Create Database

Open phpMyAdmin and create a database:

```text
home_decor
```

### 5. Import Database

Import the SQL file:

```text
home_decor.sql
```

### 6. Configure Database Connection

Open `db.php` and update your database credentials:

```php
<?php

$host = "localhost";
$db = "home_decor";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
```

### 7. Run the Application

Open your browser:

```text
http://localhost/DecoCrafto/
```

---

# Database

The project uses MySQL for storing and managing:

- User information
- Product details
- Cart data
- Order information

Database file:

```text
home_decor.sql
```

---

# Future Improvements

Future updates may include:

- Product search functionality
- Product category filtering
- Wishlist system
- Admin dashboard
- Online payment integration
- Order tracking
- Customer reviews and ratings

---

# Author

**Afia Islam**

Computer Science & Engineering Student

---

# License

This project is developed for educational and portfolio purposes.
