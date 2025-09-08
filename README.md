<Student TUON Phannarong>
<Student I46EIJ>
PHP Project Assignment

# PostApocaliptIK Shop - PHP E-Commerce Application

## Overview
The **PostApocaliptIK Shop** is a fully functional e-commerce web application built using **PHP** to simulate a post-apocalyptic survival gear store. This project was developed as part of a Web Programming course assignment at ELTE Faculty of Informatics, demonstrating proficiency in server-side programming, session management, data persistence, and user interface design. The application allows users to browse products, manage a shopping cart, make purchases, and register/login, with additional administrative features for managing inventory. It showcases my ability to design and implement a secure, user-friendly, and scalable web application using modern web development practices.

## Features
- **User Authentication**: Secure user registration and login system with password hashing (`password_hash` and `password_verify`) to ensure data security.
- **Product Management**: Admins can add, edit, and view products with details such as name, description, price, category, stock, and image filename.
- **Shopping Cart**: Users can add products to a cart, view cart contents with subtotals, and proceed to checkout, which updates product stock and user purchase history.
- **Product Filtering**: Browse products by category and price range, with dynamic filtering and validation to ensure accurate results.
- **Purchase History**: Users can view their purchase history, while admins can see all purchases for each product.
- **Responsive UI**: Built with **Bootstrap 5.3** for a consistent, mobile-friendly interface and custom CSS (`styles.css`) for a post-apocalyptic theme with dark backgrounds and green/gold accents.
- **Data Persistence**: Uses JSON files (`users.json` and `products.json`) for lightweight, file-based storage, managed through a custom `Storage` class.

## Technologies Used
- **PHP**: Core programming language for server-side logic, session management, and data processing.
- **Bootstrap 5.3**: Front-end framework for responsive design and UI components (e.g., navbar, cards, forms).
- **HTML/CSS**: Structured content and custom styling for a cohesive, themed user experience.
- **JavaScript**: Client-side interactivity, such as toggling quantity input forms on the product listing page.
- **JSON**: File-based data storage for users and products, ensuring portability and ease of use.
- **Object-Oriented Programming (OOP)**: Implemented through interfaces (`IFileIO`, `IStorage`) and classes (`FileIO`, `JsonIO`, `Storage`) for modular and maintainable code.

## Project Structure
- **index.php**: Homepage displaying all products with filtering options by category and price range.
- **cart.php**: Manages the shopping cart, allowing users to add items and proceed to checkout.
- **checkout.php**: Processes cart items, updates stock and purchase history, and clears the cart.
- **product.php**: Displays detailed product information, including purchase history for users and admins.
- **add_product.php**: Admin-only form to add new products with validation.
- **edit_product.php**: Admin-only form to update existing product details.
- **login.php/register.php**: Handles user authentication with secure password handling and input validation.
- **profile.php**: Displays user details and purchase history.
- **logout.php**: Terminates user sessions securely.
- **includes/Storage.php**: Custom class for managing JSON-based data storage, supporting CRUD operations for products and users, as well as purchase tracking.
- **includes/styles.css**: Custom CSS for a post-apocalyptic theme with dark backgrounds, green navigation, and gold accents.
- **storage/users.json**: Stores user data (username, email, hashed password, purchases, admin status).
- **storage/products.json**: Stores product data (name, description, price, category, stock, image, buyers).

## Key Implementation Details
- **Secure Authentication**: Passwords are hashed using PHP’s `password_hash` function, and sessions are used to maintain user state securely.
- **Data Validation**: Robust input validation on forms (e.g., ensuring positive integers for price/stock, valid email formats) to prevent invalid data entry.
- **Session Management**: Utilizes PHP sessions to track user login status, cart contents, and admin privileges.
- **File-Based Storage**: The `Storage` class abstracts JSON file operations, implementing interfaces for file I/O (`IFileIO`) and storage operations (`IStorage`). It handles product/user CRUD operations and purchase updates, ensuring data consistency.
- **Error Handling**: Comprehensive error messages for invalid inputs, failed logins, or unavailable products, displayed using Bootstrap alerts.
- **Dynamic UI**: JavaScript enhances interactivity (e.g., toggling quantity forms), while Bootstrap ensures a responsive, polished interface.

## Challenges and Solutions
- **Challenge**: Ensuring consistent data updates across users and products during purchases.
  - **Solution**: Implemented the `addPurchase` method in `Storage.php` to atomically update product stock, product buyers, and user purchase history in a single operation.
- **Challenge**: Preventing XSS vulnerabilities and ensuring secure data display.
  - **Solution**: Used `htmlspecialchars` consistently to escape user inputs and prevent cross-site scripting attacks.
- **Challenge**: Designing a scalable storage system without a database.
  - **Solution**: Developed a modular `Storage` class with JSON-based persistence, supporting flexible queries (`findAll`, `findOne`) and updates.

## How to Run
1. **Prerequisites**: PHP 7.4+ and a web server (e.g., Apache) with a configured document root.
2. **Setup**:
   - Clone the repository to your server’s document root.
   - Ensure the `storage/` directory is writable for `users.json` and `products.json`.
   - Verify that `includes/Storage.php` and `includes/styles.css` are in the correct directory.
3. **Access**: Open `index.php` in a browser to start browsing products. Register or log in as an admin (e.g., username: I46EIJ) to access admin features.
4. **Sample Data**:
   - Users: Admin (I46EIJ, i46eij@inf.elte.hu) and non-admin (JohnDoe, johndoe@gmail.com).
   - Products: 13 survival gear items across categories like Protection, Tools, and Medical.

## Learning Outcomes
This project demonstrates my proficiency in:
- **PHP Development**: Building a full-stack application with server-side logic, session management, and file-based storage.
- **Web Security**: Implementing secure authentication, input validation, and XSS prevention.
- **OOP Principles**: Designing modular, reusable code with interfaces and abstract classes.
- **Front-End Development**: Creating a responsive, user-friendly interface with Bootstrap and custom CSS.
- **Problem-Solving**: Addressing challenges like data consistency and dynamic UI interactions.

## Future Improvements
- Add a database (e.g., MySQL) for improved scalability and performance.
- Implement product search with advanced filtering (e.g., by name or keyword).
- Enhance admin features with product deletion and bulk updates.
- Add image upload functionality for product images.

## Contact
Developed by **Phannarong TUON** (I46EIJ) for a Web Programming course at ELTE Faculty of Informatics. For inquiries or feedback, please contact me at [i46eij@inf.elte.hu](mailto:i46eij@inf.elte.hu).

*© 2025 PostApocaliptIK Shop*