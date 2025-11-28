# 💰 Personal Expense Tracker

A modern, responsive web application for tracking personal expenses with an intuitive interface and comprehensive reporting features. Built with PHP, MySQL, and modern CSS for a professional user experience.

## 🚀 Technologies Used

### **Backend**
- **PHP 8.0+** - Server-side scripting and business logic
- **MySQL 8.0+** - Database management and data storage
- **PDO** - Database abstraction layer for secure queries
- **Sessions** - User authentication and state management

### **Frontend**
- **HTML5** - Semantic markup and structure
- **CSS3** - Modern styling with CSS Grid, Flexbox, and custom properties
- **JavaScript (ES6+)** - Client-side interactivity and form handling
- **Google Fonts (Inter)** - Modern typography

### **Security & Features**
- **Password Hashing** - PHP `password_hash()` for secure authentication
- **SQL Injection Protection** - Prepared statements with PDO
- **Input Sanitization** - XSS protection and data validation
- **Session Security** - Secure session management

### **Design System**
- **CSS Custom Properties** - Consistent design tokens
- **Responsive Design** - Mobile-first approach with breakpoints
- **Modern UI Components** - Glass morphism, gradients, and animations
- **Accessibility** - WCAG compliant color contrast and navigation

## 📊 Project Overview

The Personal Expense Tracker is a comprehensive financial management tool designed to help users monitor their spending habits, categorize expenses, and generate insightful reports. The application features a modern, professional interface with database views for optimized performance and real-time expense analytics.

### **Core Functionality**
- User registration and authentication system
- Expense creation, editing, and deletion
- Category-based expense organization
- Advanced filtering and search capabilities
- Interactive reports and analytics
- Responsive design for all devices

## ✨ Key Features

### **📈 Dashboard & Analytics**
- **Real-time Overview** - Current month spending summary
- **Visual Statistics** - Total expenses, daily averages, and trends
- **Quick Actions** - Fast expense entry with predefined amounts
- **Recent Activity** - Latest transactions at a glance

### **💳 Expense Management**
- **Smart Categories** - Pre-defined expense categories (Food, Transport, etc.)
- **Flexible Entry** - Custom amounts, descriptions, and dates
- **Bulk Operations** - Edit and delete multiple expenses
- **Search & Filter** - Find expenses by category, date range, or amount

### **📊 Advanced Reporting**
- **Category Breakdown** - Visual spending distribution by category
- **Daily Analysis** - Day-by-day expense tracking
- **Monthly Comparisons** - Period-over-period growth analysis
- **Data Export** - Print-friendly report generation

### **🔐 Security & Authentication**
- **Secure Login** - Encrypted password storage with bcrypt
- **Session Management** - Automatic logout and security headers
- **Input Validation** - Comprehensive data sanitization
- **Access Control** - User-specific data isolation

### **🎨 Modern UI/UX**
- **Glass Morphism** - Contemporary design with backdrop blur effects
- **Gradient Elements** - Beautiful color transitions and accents
- **Smooth Animations** - Micro-interactions and hover effects
- **Mobile Responsive** - Optimized for phones, tablets, and desktop

## 👥 User Roles

### **Individual User**
- **Personal Account** - Each user has their own secure account
- **Private Data** - All expenses are user-specific and isolated
- **Full Access** - Complete CRUD operations on personal expenses
- **Custom Categories** - Use predefined categories for expense classification

*Note: This is a single-user application. Each registered user manages their own expenses independently.*

## 📁 Project Structure

```
expense-tracker/
├── 📂 assets/
│   ├── 📂 css/
│   │   └── style.css              # Modern CSS with design system
│   ├── 📂 images/                 # Application images and icons
│   └── 📂 js/
│       └── main.js                # Client-side JavaScript
├── 📂 database/
│   ├── setup.sql                  # Database schema with views
│   └── sample_data.sql            # Test data with sample users
├── 📂 includes/
│   ├── auth.php                   # Authentication functions
│   ├── config.php                 # Database configuration
│   └── expenses.php               # Expense management functions
├── 📂 pages/
│   ├── 404.php                    # Error page
│   ├── add-expense.php            # Add new expense form
│   ├── dashboard.php              # Main dashboard
│   ├── edit-expense.php           # Edit expense form
│   ├── expenses.php               # Expense list and management
│   ├── login.php                  # User login form
│   ├── register.php               # User registration form
│   └── reports.php                # Analytics and reporting
├── .htaccess                      # Apache URL rewriting rules
├── index.php                      # Application entry point
└── README.md                      # This file
```

### **Key Directories**
- **`/assets/`** - Static resources (CSS, JS, images)
- **`/database/`** - SQL schema and sample data
- **`/includes/`** - PHP utility functions and configuration
- **`/pages/`** - Main application pages and views

## ⚙️ Setup Instructions

### **Prerequisites**
- **Web Server** - Apache 2.4+ or Nginx
- **PHP** - Version 8.0 or higher
- **MySQL** - Version 8.0 or higher
- **Extensions** - PDO, PDO_MySQL, Session support

### **Installation Steps**

1. **Clone or Download the Project**
   - Extract the project to your web server directory (e.g., `htdocs`, `www`, or `public_html`)
   - Ensure the folder is named `expense-tracker`

2. **Database Setup**
   - Create a MySQL database named `expense_tracker`
   - Import the database schema from `database/setup.sql`
   - Optionally import sample data from `database/sample_data.sql`

3. **Configure Database Connection**
   - Open `config/database.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'expense_tracker');
     define('DB_USER', 'root'); // Your MySQL username
     define('DB_PASS', ''); // Your MySQL password
     ```

4. **Access the Application**
   - Start your web server (Apache/Nginx) and MySQL service
   - Open your browser and navigate to: **`http://localhost/expense-tracker`**
   - The application will redirect you to the login page

5. **First Time Setup**
   - Register a new account or use the sample credentials provided below
   - Start tracking your expenses!

## 🖥️ Usage

### **Getting Started**
1. **Register Account** - Create your personal account on the registration page
2. **Login** - Access your dashboard with your credentials
3. **Add First Expense** - Click "Add Expense" to record your first transaction
4. **Explore Dashboard** - View your spending summary and quick stats

### **Daily Workflow**
1. **Record Expenses** - Add transactions as they occur
2. **Categorize Spending** - Use appropriate categories for organization
3. **Review Dashboard** - Check daily/weekly spending patterns
4. **Generate Reports** - Analyze spending trends monthly

### **Sample Login Credentials**
```
Username: john_doe     | Email: john@example.com    | Password: password123
Username: jane_smith   | Email: jane@example.com    | Password: password123  
Username: demo_user    | Email: demo@example.com    | Password: password123
```

### **Navigation**
- **Dashboard** - Overview and quick actions
- **Expenses** - List, search, and manage transactions  
- **Add Expense** - Create new expense entries
- **Reports** - Analytics and spending insights

## 🎯 Intended Use

### **Personal Finance Management**
- Track daily expenses and spending patterns
- Monitor budget adherence and financial goals
- Identify spending trends and optimization opportunities
- Generate reports for tax preparation or budget planning

### **Educational Purposes**
- Learn modern PHP development practices
- Understand database design with views and optimization
- Study responsive web design and CSS architecture
- Explore user authentication and security implementations

### **Small Business**
- Freelancer expense tracking
- Small team project budgets
- Simple business expense categorization
- Basic financial reporting needs

### **Development Learning**
- **PHP/MySQL** - Server-side development patterns
- **Security** - Authentication and data protection
- **UI/UX** - Modern interface design principles
- **Database** - Optimized queries and view usage

## 🔐 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).