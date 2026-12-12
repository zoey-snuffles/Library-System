# 📚 Zoey's Library — Library Management System

![HTML](https://img.shields.io/badge/HTML-5-E34F26)
![CSS](https://img.shields.io/badge/CSS-3-1572B6)
![PHP](https://img.shields.io/badge/PHP-777BB4)
![MySQL](https://img.shields.io/badge/MySQL-4479A1)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24)
![Project](https://img.shields.io/badge/Project-University%20Coursework-E8B4CB)

## 📖 About the Project

A full-stack, database-driven library management system developed as part of my Computer Science degree at Technological University Dublin.

The website is designed to simulate an online library, allowing users to create accounts, browse available books, make reservations and manage their reserved books through a user-friendly interface.

This project provided an opportunity to apply my knowledge of web development, relational databases and server-side programming within a practical application.

## ✨ Key Features

- **User Registration** — Create an account with input validation and duplicate username prevention.
- **User Authentication** — Log in and maintain authenticated sessions.
- **Book Catalogue** — Browse the library's collection of books.
- **Search Functionality** — Search for books by title, author or category.
- **Pagination** — Display a maximum of five search results per page.
- **Book Reservations** — Reserve available books and prevent duplicate reservations of the same book.
- **Reservation Management** — View and manage personal book reservations.
- **Book Returns** — Return reserved books and automatically update their availability.
- **Form Validation** — Validate user input and provide appropriate error messages.
- **Consistent Interface** — Maintain a cohesive design throughout the website.

## 💻 Technologies

| Technology | Purpose |
|---|---|
| HTML | Website structure |
| CSS | Styling and interface design |
| PHP | Server-side logic |
| MySQL | Relational database management |
| XAMPP | Local development environment |
| phpMyAdmin | Database administration |
| Git & GitHub | Version control |

## 🗃️ Database Architecture

The system uses a relational MySQL database consisting of four main entities:

| Entity | Purpose |
|---|---|
| Users | Stores registered user information |
| Books | Stores book details and availability |
| Categories | Organises books into categories |
| Reservations | Associates users with their reserved books |

Primary and foreign keys establish relationships between entities, maintaining data integrity and consistency throughout the application.

The reservation system communicates directly with the database to update book availability whenever a reservation is created or removed.

## ⚙️ Running the Project Locally

1. Install XAMPP.
2. Clone or download this repository.
3. Place the project inside the XAMPP `htdocs` directory.
4. Start Apache and MySQL through the XAMPP Control Panel.
5. Create and configure the database using phpMyAdmin.
6. Configure the database connection details.
7. Access the project through `localhost` in your browser.

## 🎯 Skills Developed

Throughout this project, I developed my understanding of:

- Full-stack web development
- Relational database design
- SQL queries and database manipulation
- PHP session management
- User authentication
- Form validation and error handling
- Search algorithms and pagination
- Frontend and backend integration
- Debugging and problem-solving
- Version control

## 🌱 Potential Future Improvements

- Administrative dashboard
- User borrowing history
- Reservation expiry notifications
- Book ratings and reviews
- Enhanced application security

## 🎓 Academic Context

This project was developed as part of my Computer Science degree at Technological University Dublin, demonstrating the practical application of web development and database management concepts.

---

Developed by **Zoey**, Computer Science student at TU Dublin. ♡
