# ResolveIQ – SaaS Support Ticket Management System

**ResolveIQ** is a Laravel-based SaaS Support Ticket Management System designed to simplify customer support operations. It provides a centralized platform where customers can raise support tickets, agents can manage assigned tickets, and administrators can monitor the complete support workflow.

The application uses role-based access control to provide separate dashboards and functionality for Admins, Agents, and Customers.

## 🚀 Key Features

### 🔐 Authentication & Security
- User Registration and Login
- Role-Based Access Control (Admin, Agent, Customer)
- Secure Logout
- Forgot Password with OTP Verification
- Change Password
- Profile Management

### 👨‍💼 Admin Panel
- Admin Dashboard with Overview Statistics
- Manage Users
- Manage Support Agents
- Manage All Support Tickets
- Assign Tickets to Agents
- Monitor Ticket Status
- View Ticket Conversations
- Reports and Analytics
- System Settings

### 🎧 Agent Panel
- Agent Dashboard
- View Assigned Tickets
- Manage Customer Support Requests
- Update Ticket Status
- View Ticket Conversations
- Reply to Customer Messages

### 👤 Customer Panel
- Customer Dashboard
- Create New Support Tickets
- View Personal Tickets
- Track Ticket Status
- Communicate with Support Agents
- Update Profile Information
- Change Password
- Recover Forgotten Password Using OTP

### 💬 Ticket Management & Communication
- Ticket Creation and Management
- Ticket Assignment
- Ticket Priority Management
- Ticket Status Tracking
- Two-Way Conversation Between Customers and Agents
- Ticket Reply History
- File Attachment Upload Feature (under development)

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend Programming |
| Laravel | Backend Framework |
| MySQL | Database |
| HTML5 | Page Structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive UI |
| JavaScript | Frontend Interactions |
| Blade | Laravel Templating Engine |
| Git & GitHub | Version Control |

## 🏗️ Project Architecture

ResolveIQ follows Laravel's MVC (Model-View-Controller) architecture.

- **Models:** Handle database operations and relationships.
- **Views:** Display dashboards, forms, and ticket conversations.
- **Controllers:** Handle application logic and requests.
- **Middleware:** Restrict access according to user roles.
- **Migrations:** Manage database structure.

### User Roles

| Role | Responsibilities |
|---|---|
| Admin | Manage users, agents, tickets, and reports |
| Agent | Handle assigned tickets and customer queries |
| Customer | Create tickets and communicate with support agents |

## ⚙️ Installation & Setup

Follow these steps to run ResolveIQ locally.

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/ResolveIQ-Laravel-SaaS.git
```

### 2. Navigate to the Project Directory

```bash
cd ResolveIQ-Laravel-SaaS
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

Copy `.env.example` and create a new `.env` file.

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Open the `.env` file and update your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=resolveiq
DB_USERNAME=root
DB_PASSWORD=
```

Create the `resolveiq` database in MySQL or phpMyAdmin.

### 7. Run Migrations

```bash
php artisan migrate
```

### 8. Start the Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## 📂 Project Structure

```text
ResolveIQ/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
│
├── database/
│   └── migrations/
│
├── resources/
│   └── views/
│       ├── admin/
│       ├── agent/
│       ├── customer/
│       └── tickets/
│
├── routes/
│   └── web.php
│
├── public/
├── storage/
├── tests/
├── .env.example
└── README.md
```

## 🔒 Security Notes

- Passwords are securely hashed.
- Role-based middleware protects restricted routes.
- Users can access only the tickets permitted by their roles.
- Environment credentials are stored in `.env`.
- Sensitive configuration files and private uploads should not be committed to GitHub.

## 🎯 Project Objective

The main objective of ResolveIQ is to improve customer support management by providing an organized ticketing workflow, efficient agent assignment, centralized communication, and administrative monitoring.

This project demonstrates practical implementation of Laravel MVC architecture, database relationships, authentication, middleware, CRUD operations, and role-based application development.

## 👨‍💻 Developer

**Nihal Kumar Singh**

- GitHub: [nihal090](https://github.com/nihal090)
- LinkedIn: [Nihal Kumar Singh](https://www.linkedin.com/in/nihal-kumar-singh-902030256/)

## 📌 Project Status

**Active Development**

ResolveIQ is being developed as a professional SaaS-based support ticket management application. Additional features and improvements are planned.

---

⭐ If you find this project useful, consider giving it a star!

## 📸 Project Screenshots

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.png)

### Customer Dashboard
![Customer Dashboard](screenshots/customer-dashboard.png)

### Agent Dashboard
![Agent Dashboard](screenshots/agent-dashboard.png)

### Ticket Conversation
![Ticket Conversation](screenshots/ticket-conversation.png)
