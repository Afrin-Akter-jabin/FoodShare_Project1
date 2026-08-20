# FoodShare – Food Inventory & Community Sharing System

## a. Introduction

Food can be wasted for a very ordinary reason: people simply forget what is already in their kitchen and notice an expiry date too late. FoodShare was designed as a small, practical web application to make that situation easier to manage. A user can keep a digital list of food items, record quantities and expiry dates, see which items need attention, and share surplus food with other people before it becomes unusable.

The project also demonstrates the main web engineering topics covered in the lab: user authentication, CRUD operations, relational database design, form validation, PHP sessions, PDO prepared statements, JavaScript interaction and responsive interface design.

## b. Objectives

- Create a secure registration and login system.
- Allow users to add, view, edit and delete food inventory records.
- Store food quantity, category, purchase date and expiry date in a relational database.
- Automatically classify food as Fresh, Expiring Soon or Expired.
- Allow users to list surplus food for community sharing.
- Allow another logged-in user to request available shared food.
- Use prepared SQL statements and password hashing for safer data handling.
- Build a responsive interface using HTML, CSS, JavaScript and Bootstrap.

## c. Implementation

### Technologies

- Frontend: HTML5, CSS3, JavaScript, Bootstrap 5.3
- Backend: PHP 8+
- Database: MySQL/MariaDB
- Database access: PHP PDO
- Local development: XAMPP

### Main Modules

1. Authentication Module – registration, login and logout.
2. Inventory Module – create, read, update and delete food records.
3. Expiry Module – calculates the number of days until expiry and displays a readable status.
4. Sharing Module – creates surplus-food listings and displays them in the community section.
5. Request Module – allows logged-in users to request available shared food.

### Database Relationship Design

`users` is the parent table for personal inventory and sharing records. One user can have many `food_items`. One food item can be used in a sharing listing. A sharing listing can receive requests from other users.

Main relationships:

- users 1 → many food_items
- users 1 → many shared_food
- food_items 1 → many shared_food
- shared_food 1 → many food_requests
- users 1 → many food_requests

### Security and Validation

Passwords are stored with `password_hash()` and verified with `password_verify()`. Database queries use PDO prepared statements. User-specific records are always checked against the current session user ID. CSRF tokens are used for state-changing requests, and output is escaped with `htmlspecialchars()` before being placed in HTML.

## d. Results

The completed system provides a working food inventory workflow. A new user can register and log in, add food items, search and filter the inventory, update or remove records, and immediately see expiry status. A user can also share suitable surplus food. The community page shows currently available listings and allows another user to send a request.

The interface is responsive and uses reusable navigation, cards, tables, forms and Bootstrap components. The database keeps user and food information connected through foreign-key relationships.

## e. Ethical Framework

The system considers both user safety and responsible software development. User passwords are not stored in plain text. Personal records are protected through session-based access checks. SQL injection risk is reduced through prepared statements, while CSRF tokens help protect state-changing requests. User-provided text is escaped before display to reduce cross-site scripting risk.

For accessibility, the interface uses readable text, clear labels, normal HTML form controls and responsive layouts. The project does not use audio or video content, so media-specific alternatives are not applicable.

The project also follows academic integrity principles: external libraries such as Bootstrap are identified in the code, and the final report should cite any external sources used for factual claims, design guidance or security standards.

## f. Conclusion

FoodShare turns a simple food-waste problem into a practical web application. The final system combines authentication, CRUD operations, relational database design, expiry tracking and community sharing in one place. The project also gives practical experience with PHP, PDO, MySQL, JavaScript, Bootstrap and basic web security. In a future version, the system could include email notifications, image uploads, location-based sharing, approval workflows, mobile notifications and an administrator panel.
