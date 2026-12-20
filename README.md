# 💰 Personal Finance Tracker

A secure, full-stack personal finance management web application built with PHP and MySQL. It enables users to manage their income, track expenses, set category-based budgets, and monitor their financial activities through a centralized dashboard.

<p align="center">
  <a href="https://finance-tracker.ethiodeploy.app/">
    <img src="https://img.shields.io/badge/Live%20Demo-EthioDeploy-8A2BE2?style=for-the-badge" alt="Live Demo"/>
  </a>
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript"/>
</p>

## 🚀 Live Demo

**Try the application:** [Personal Finance Tracker](https://finance-tracker.ethiodeploy.app/)

Create an account to explore the application's features.

## ✨ Features

### 🔐 User Authentication
- User registration and login.
- Secure password hashing.
- JWT-based authentication.
- Protected application pages.
- Logout functionality.

### 💵 Income Management
- Add and manage income entries.
- View recorded income.
- Track income by date.
- View monthly income reports.

### 💳 Expense Management
- Add and edit expenses.
- Organize expenses using custom categories.
- Track transactions by date.
- View expense history.

### 🎯 Budget Management
- Create expense categories.
- Set budgets for individual categories.
- Monitor spending against allocated budgets.
- Receive budget-exceeded warnings.

### 📊 Financial Dashboard & Reports
- View total income and expenses.
- Monitor overall financial balance.
- Generate monthly financial reports.
- View transaction history.
- Generate PDF financial reports.

## 🛠️ Technologies Used

| Category | Technologies |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Authentication | JSON Web Tokens (JWT) |
| Dependency Management | Composer |
| PDF Generation | FPDF |
| Deployment | EthioDeploy |
| Version Control | Git and GitHub |

## 📂 Project Structure

```text
finance-tracker/
│
├── api/                 # Backend API endpoints
├── auth/                # Authentication configuration and handling
├── config/              # Database configuration
├── css/                 # Stylesheets
├── fpdf/                # PDF generation library
├── includes/            # Reusable PHP components
├── js/                  # Frontend JavaScript files
├── screenshots/         # Application screenshots (planned)
│
├── add_expense.php      # Expense management
├── add_income.php       # Income management
├── categories.php       # Category management
├── dashboard.php        # Financial dashboard
├── expenses.php         # Expense overview
├── index.php            # Application entry point
├── login.php            # Login page
├── month_report.php     # Monthly financial report
├── register.php         # Registration page
├── report.php           # Financial reports
├── set_budget.php       # Budget management
├── transaction.php      # Transaction history
├── view_income.php      # Income overview
│
├── composer.json        # PHP dependencies
├── composer.lock        # Dependency lock file
├── .gitignore
└── README.md
```

## ⚙️ Installation & Setup

Follow these steps to run the application locally.

### Prerequisites

Make sure you have the following installed:

- PHP
- MySQL
- Composer
- Apache server (XAMPP recommended)

### 1. Clone the repository

```bash
git clone https://github.com/aaronth1756-max/finance-tracker.git
```

Navigate into the project directory:

```bash
cd finance-tracker
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the database

- Start Apache and MySQL using XAMPP.
- Create a MySQL database named `finance_tracker`.
- Create the required database tables using the application's database schema.
- Configure the database connection in `config/db.php`.

### 4. Configure authentication

Configure the JWT secret key in the authentication configuration file under the `auth/` directory.

Use a strong, private secret key. Do not commit production credentials or secrets to GitHub.

### 5. Run the application

Place the project inside your XAMPP `htdocs` directory.

Start Apache and MySQL, then open:

```text
http://localhost/finance-tracker/
```

## 🔒 Security

The application incorporates:

- Password hashing using PHP's password hashing functions.
- JWT-based authentication.
- Protected application pages.
- Prepared SQL statements for database operations.
- User-specific financial data access.

## 🔮 Future Improvements

- Email verification.
- Password reset functionality.
- Interactive financial charts and analytics.
- CSV export.
- Dark mode.
- Multi-currency support.

## 👨‍💻 Author

**Aaron Thomas**

Computer Science & Engineering Student  
Cochin University of Science and Technology (CUSAT)

- 🔗 GitHub: [Visit My GitHub Profile](https://github.com/aaronth1756-max)
- 💼 LinkedIn: [Connect With Me](https://www.linkedin.com/in/aaron-thomas-45030a32b/)
- 📧 Email: [aaronth1756@gmail.com](mailto:aaronth1756@gmail.com)

---

<p align="center">
  ⭐ If you find this project interesting, consider giving it a star!
</p>
