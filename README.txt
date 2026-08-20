FRESHSHARE - FOOD INVENTORY & COMMUNITY SHARING SYSTEM

Technology:
- PHP 8+
- MySQL/MariaDB
- PDO
- HTML5
- CSS3
- JavaScript
- Bootstrap 5.3

HOW TO RUN WITH XAMPP
1. Start Apache and MySQL from XAMPP.
2. Copy the FoodShare_Project folder into C:\xampp\htdocs\
3. Open phpMyAdmin: http://localhost/phpmyadmin/
4. Import database.sql.
5. Check db.php. The default XAMPP MySQL settings are root with an empty password.
6. Open: http://localhost/FoodShare_Project/
7. Create an account from Register.
8. Add food items, check expiry status, and share surplus food.

MAIN FILES
- index.php          Home page
- register.php       User registration
- login.php          Secure login
- logout.php         Logout
- dashboard.php      User dashboard
- add_food.php       Create inventory item
- inventory.php      Read/search/filter inventory
- edit_food.php      Update inventory item
- delete_food.php    Delete inventory item
- share_food.php     Create surplus-food listing
- community.php      Public shared-food list
- request_food.php   Send a sharing request
- my_requests.php    View user's requests
- db.php             PDO database connection
- functions.php      Reusable security/UI/helper functions
- database.sql       Database schema

SECURITY USED
- password_hash/password_verify
- PDO prepared statements
- session-based authentication
- session_regenerate_id after login
- CSRF tokens for state-changing forms/links
- htmlspecialchars output escaping
- ownership checks for user-specific records

NOTE
The system is intentionally kept close to the teaching examples supplied in the lab: PHP + PDO, sessions, prepared statements, simple forms, CRUD, HTML/CSS/JS and Bootstrap.
