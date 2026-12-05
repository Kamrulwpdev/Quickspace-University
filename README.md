# 🎓 Quickspace University — Multi-Tenant University Management & Admissions Portal

A comprehensive, full-stack **University Management System (UMS)** built with **Laravel** and **Tailwind CSS**. Designed to streamline academic program showcases, online student admissions, administrative screening workflows, student financial ledgers, and multi-tenant system operations.

---
## 👨‍💻 Developed By

* ** Developer:** Kamrul Hasan
* **LinkedIn Profile:** [linkedin.com/in/kamrul-wpdev](https://www.linkedin.com/in/kamrul-wpdev/)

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

<table>
  <tr>
    <td width="50%">
      <img src="screenshots/Screenshot_1.jpg" alt="Admissions Screening Portal" />
      <p align="center"><strong>Admissions Screening Portal</strong></p>
    </td>
    <td width="50%">
      <img src="screenshots/Screenshot_2.jpg" alt="Application Review & Modal" />
      <p align="center"><strong>Application Review & Modal</strong></p>
    </td>
  </tr>
  <tr>
    <td width="50%">
      <img src="screenshots/Screenshot_3.jpg" alt="Student Financial Ledger" />
      <p align="center"><strong>Student Financial Ledger</strong></p>
    </td>
    <td width="50%">
      <img src="screenshots/Screenshot_4.jpg" alt="Academic Programs Management" />
      <p align="center"><strong>Academic Programs Management</strong></p>
    </td>
  </tr>
  <tr>
    <td width="50%">
      <img src="screenshots/Screenshot_5.jpg" alt="Applicant Registration & Portal" />
      <p align="center"><strong>Applicant Registration & Portal</strong></p>
    </td>
    <td width="50%">
      <img src="screenshots/Screenshot_6.jpg" alt="Admin Dashboard Overview" />
      <p align="center"><strong>Admin Dashboard Overview</strong></p>
    </td>
  </tr>
</table>

---

## 🚀 Local Installation & Setup

1. **Clone the repository**
   ```bash
   git clone [https://github.com/Kamrulwpdev/Quickspace-University.git](https://github.com/Kamrulwpdev/Quickspace-University.git)
   cd Quickspace-University
