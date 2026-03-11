# CRM System - Customer Relationship Management

A lightweight, user-friendly CRM (Customer Relationship Management) system built with PHP and MySQL. Manage your leads, track customer interactions, and monitor your sales pipeline effectively.

![CRM System](https://img.shields.io/badge/PHP-8.0%2B-blue) ![MySQL-5.7%2B-blue) ![License-MIT-green)

## ✨ Features

### 🔐 Authentication & Security
- Secure login system with session management
- Role-based access control (Admin & User)
- Admin-only user management

### 📊 Dashboard & Analytics
- Real-time statistics overview
- Total leads count
- Lead status breakdown (New, Contacted, Converted)
- Search functionality across all lead fields

### 👥 Lead Management
- Add, edit, and delete leads
- Track lead status (New, Contacted, Converted)
- Lead source tracking (Website, Social Media, Referral, Advertisement, Cold Call, Other)
- Follow-up date scheduling
- Notes for each lead
- Ownership-based edit/delete permissions

### 👤 User Management
- Admin can create new users
- Admin can manage existing users
- User roles: Admin and User

### 📁 Export & Reporting
- Export leads to CSV format
- Download with timestamp

## 📁 Project Structure

```
FUTURE_FS_02/
├── index.php                  # Login page
├── dashboard.php              # Main dashboard
├── setup_database.php         # Database setup script
├── export_csv.php             # CSV export functionality
├── update_database.sql        # Database updates
├── TODO.md                    # Project todo list
├── config/
│   └── db.php                 # Database connection
├── auth/
│   ├── login.php              # Login processing
│   ├── logout.php             # Logout functionality
│   ├── register.php           # User registration (admin only)
│   └── manage_users.php       # User management
├── leads/
│   ├── add_lead.php           # Add new lead form
│   ├── save_lead.php          # Save lead processing
│   ├── edit_lead.php          # Edit lead form
│   ├── update_lead.php        # Update lead processing
│   └── delete_lead.php        # Delete lead processing
├── includes/
│   ├── header.php             # Common header
│   └── footer.php             # Common footer
└── assets/
    └── css/
        └── style.css          # Styling
```

## 🚀 Installation

### Prerequisites
- XAMPP (or any PHP + MySQL stack)
- PHP 8.0 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Start XAMPP Services**
   - Start Apache
   - Start MySQL

2. **Setup Database**
   - Open your browser
   - Navigate to: `http://localhost/FUTURE_FS_02/setup_database.php`
   - This will create the `crm_system` database and required tables

3. **Access the Application**
   - Open: `http://localhost/FUTURE_FS_02/`
   - Login with default admin credentials:
     - **Username:** admin
     - **Password:** admin

## 🔑 Default Credentials

| Role  | Username | Password |
|-------|----------|----------|
| Admin | admin    | admin    |

> ⚠️ **Important:** Change the default admin password after first login for security!

## 💻 Usage Guide

### Logging In
1. Enter your username and password
2. Click "Login"
3. You'll be redirected to the dashboard

### Adding a New Lead
1. Click "Add Lead" button on the dashboard
2. Fill in the lead details (name, email, phone)
3. Select status and lead source
4. Set follow-up date if needed
5. Add any notes
6. Click "Save Lead"

### Editing a Lead
1. Click the edit icon (✏️) on the lead row
2. Modify the desired fields
3. Click "Update Lead"

> **Note:** Users can only edit/delete leads they created. Admins can edit/delete all leads.

### Managing Users (Admin Only)
1. Click "Manage Users" in the dashboard
2. Click "Add User" to create new users
3. Set username, email, password, and role
4. Click "Create User"

### Exporting Leads
1. Click "Export" button on the dashboard
2. A CSV file will be downloaded automatically

## 🔧 Technology Stack

- **Backend:** PHP 8.0+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Icons:** Font Awesome 6.0
- **Fonts:** Poppins (Google Fonts)

## 📝 Database Schema

### Leads Table
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment ID |
| name | VARCHAR(100) | Lead name |
| email | VARCHAR(100) | Lead email |
| phone | VARCHAR(20) | Phone number |
| status | VARCHAR(20) | Lead status |
| lead_source | VARCHAR(100) | Source of lead |
| follow_up_date | DATE | Follow-up date |
| notes | TEXT | Additional notes |
| created_by | VARCHAR(100) | Created by user |
| created_at | TIMESTAMP | Creation time |

### Users Table
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment ID |
| username | VARCHAR(50) | Username |
| email | VARCHAR(100) | Email address |
| password | VARCHAR(255) | Password |
| role | VARCHAR(20) | User role |
| created_at | TIMESTAMP | Creation time |

## 🔒 Security Notes

- This is a basic CRM implementation for demonstration/learning purposes
- In production, consider implementing:
  - Password hashing (using `password_hash()`)
  - Prepared statements for all SQL queries
  - Input validation and sanitization
  - CSRF protection
  - HTTPS encryption

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open source and available under the MIT License.

---

<p align="center">Built with ❤️ using PHP & MySQL</p>

