
# 🎓 Quickspace University — Multi-Tenant University Management & Admissions Portal

A comprehensive, full-stack **University Management System (UMS)** built with **Laravel** and **Tailwind CSS**. Designed to streamline academic program showcases, online student admissions, administrative screening workflows, student financial ledgers, and multi-tenant system operations.

---

## ✨ Key Features

### 🌐 Public & Applicant Portal
* **Academic Programs Catalog (`/programs`):** Clean, structured browsing for prospective students to explore available degrees, departments, and course details.
* **Online Admissions Workflow (`/admissions`):** End-to-end applicant registration, portal login, application submission, and status tracking.

### 🛠️ Administrative & Staff Dashboard (`/admin`)
* **Centralized Admin Dashboard (`/admin/dashboard`):** Real-time overview of admissions metrics, active students, and institutional operations.
* **Admissions Screening Pipeline (`/admin/portal/admissions-screening`):** Dedicated review interface for administrators to evaluate, verify, and process incoming student applications.
* **Student Financial Ledger (`/admin/students/ledger`):**
  * **Balances Tracking:** Monitor student tuition fees, dues, and account balances in real time.
  * **Online Payments Reconciliation:** Audit and verify digital fee payments cleanly.

### ⚙️ Multi-Tenant & Superadmin Architecture
* **Tenant Isolation (`routes/tenant.php`):** Built with multi-tenancy support to scale across multiple campuses, faculties, or partner institutions.
* **Superadmin Control & System Logs (`routes/superadmin.php`):** System-wide oversight, log monitoring, and platform-level administration.

---

## 🧰 Tech Stack

* **Backend:** PHP 8.x, Laravel Framework
* **Frontend:** Blade Templating, Tailwind CSS, Vite
* **Database:** MySQL / MariaDB
* **Authentication & Testing:** Laravel Breeze / Custom Guards, PHPUnit Feature & Unit Test Suites

---

## 📸 Project Screenshots

![Screenshot 1](screenshots/Screenshot_1.jpg)
![Screenshot 2](screenshots/Screenshot_2.jpg)
![Screenshot 3](screenshots/Screenshot_3.jpg)
![Screenshot 4](screenshots/Screenshot_4.jpg)
![Screenshot 5](screenshots/Screenshot_5.jpg)
![Screenshot 6](screenshots/Screenshot_6.jpg)

---

## 🚀 Local Installation & Setup

1. **Clone the repository**
   ```bash
   git clone [https://github.com/Kamrulwpdev/Quickspace-University.git](https://github.com/Kamrulwpdev/Quickspace-University.git)
   cd Quickspace-University