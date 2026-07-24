# HRMSS - Human Resource Management System

A comprehensive, multi-tenant **Human Resource & Payroll Management System** built on the **TALL Stack** (Tailwind CSS, Alpine.js, Laravel 11+, Livewire 4). 

Designed for multi-company operations, role-based access control, attendance tracking, leave management, automated payroll generation with PDF payslips, and task-based performance leaderboards.

---

## 🌟 Key Features

### 🏢 1. Multi-Company & Tenant Isolation
* **Company Registration & Onboarding**: Public signup workflow for new companies.
* **Automatic Data Scoping**: Built-in `BelongsToCompany` global scope ensuring complete database isolation per company.
* **Company Profile & Settings**: Custom department, designation, and salary component configurations per company.

### 🔐 2. Role-Based Portals (RBAC)
* Powered by `spatie/laravel-permission` with distinct access tiers:
  * **Admin / HR Portal**: Full access to employee directory, attendance approvals, leave management, task assignments, and payroll processing.
  * **Employee Portal (`/my/*`)**: Dedicated self-service dashboard for employees to submit leave requests, request attendance corrections, view assigned tasks, and download payslips.

### 👥 3. Employee Management
* Complete employee directory with profile management, department & designation mapping, CNIC records, contact details, and employment statuses.

### ⏱️ 4. Daily Attendance & Corrections
* **Real-time Tracking**: Monitor daily employee check-ins, check-outs, presence, absence, late arrivals, and leave status.
* **Interactive Dashboard Summary**: Real-time status cards on the main HR dashboard and attendance pages.
* **Attendance Correction Requests**: Employee-initiated attendance requests subject to HR review and approval.

### 🌴 5. Leave Request System
* Leave application submission for employees with real-time balance tracking.
* HR management dashboard for reviewing, approving, or rejecting leave applications.

### 💰 6. Payroll & PDF Payslips
* Flexible base salary, earnings allowances, and deduction components.
* One-click monthly payroll processing run.
* Dynamic, downloadable **PDF Payslips** generated via `barryvdh/laravel-dompdf`.

### 📊 7. Task Management & Performance Leaderboard
* Task creation, assignment, file attachments, and due-date tracking.
* Real-time **Employee Performance Leaderboard** computing scores based on task completion and quality ratings.

---

## 🛠️ Tech Stack

* **Framework**: [Laravel 11+](https://laravel.com)
* **Frontend Reactivity**: [Livewire 4](https://livewire.laravel.com) & [Alpine.js](https://alpinejs.dev)
* **Styling**: [Tailwind CSS 4](https://tailwindcss.com)
* **Database**: MySQL / SQLite (with Eloquent ORM)
* **Role Management**: [Spatie Laravel-Permission](https://spatie.be/docs/laravel-permission)
* **PDF Generator**: [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf)
* **Asset Bundler**: [Vite](https://vitejs.dev)

---

## 🚀 Getting Started (Local Development)

### Prerequisites
* PHP >= 8.3
* Composer >= 2.0
* Node.js >= 18.x & npm

### Installation Steps

1. **Clone the repository**:
   ```bash
   git clone https://github.com/your-repo/HRMSS.git
   cd HRMSS/HR-Management
   ```

2. **Install PHP & Node dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment File**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Database Migrations & Seeders**:
   ```bash
   php artisan migrate --seed
   ```

5. **Start Local Development Servers**:
   ```bash
   npm run dev
   # In another terminal:
   php artisan serve
   ```
   Or launch concurrently using composer:
   ```bash
   composer run dev
   ```

---

## 🔐 Environment Configuration (.env)

Make sure to configure your mail server settings for employee invites and notifications:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 🚀 Deployment

For detailed production deployment instructions (cPanel / shared hosting / VPS, SSL, environment optimization, cron backups, and email setup), please check [DEPLOYMENT_NOTES.md](file:///c:/Users/awais/Desktop/HRMSS/HR-Management/DEPLOYMENT_NOTES.md).

## 🔒 License & Ownership

Copyright &copy; {{ date('Y') }} PayTrack HRMSS. All rights reserved. Proprietary and confidential. Unauthorized copying, distribution, or reproduction of this software is strictly prohibited.
