🛒 Online Computer Store

A full-stack web application for browsing, selecting, and purchasing computer products.

📖 Project Description

The Online Computer Store is a web-based ecommerce platform where users can browse computer hardware products such as laptops, desktops, graphics cards, memory, and accessories.

Users can create accounts, log in, add products to their shopping cart, and place orders.
Admin users can manage inventory by adding, editing, or deleting products, and can view all orders placed by customers.

This project was developed using HTML, CSS/Bootstrap, JavaScript, PHP, and MySQL, following secure coding practices such as password hashing and SQL prepared statements.

⭐ Features
👤 User Features

User registration

Secure login & logout

Browse products by category

View detailed product pages

Add/remove items from cart

Checkout and place orders

View order history

🛠️ Admin Features

Admin login

Add new products

Edit existing products

Delete products

View customer orders

Optional: manage user accounts

🧰 Technologies Used
Technology	Purpose
HTML5	Page structure
CSS3 / Bootstrap	Styling & responsive UI
JavaScript	Client-side interactions
PHP	Backend logic & server operations
MySQL	Database management
phpMyAdmin	Database GUI
XAMPP / LAMP	Local development environment
🗄️ Database Structure
💾 Suggested Tables

users (id, name, email, password, is_admin)

products (id, name, description, price, image_url, category, stock)

cart (id, user_id, product_id, quantity)

orders (id, user_id, total_price, order_date)

🔧 Setup Instructions
1. Clone the Repository
git clone https://github.com/your-username/online-computer-store.git
cd online-computer-store

2. Move Project Into XAMPP

Copy the project folder into:

C:\xampp\htdocs\

3. Start XAMPP Services

Start Apache

Start MySQL

4. Import Database

Open phpMyAdmin

Create a new database

Import the provided .sql file located in the project folder

5. Configure Database Connection

Edit db/conn.php or config.php:

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "your_database_name";

👩‍🎓 Student Information

Name: Bhanwarpreet Kaur
Student ID: 249636560