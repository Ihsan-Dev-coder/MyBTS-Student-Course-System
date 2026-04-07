# MyBTS - Student & Course Management System

## 📌 Project Overview
**MyBTS** is a specialized management platform tailored for Moroccan BTS institutions. It centralizes the academic relationship between administration, faculty, and students. The project facilitates the entire student lifecycle—from the initial public admission request to the daily management of digital course materials and assignments.

## 🏗️ Core Architecture
The system is built on **Laravel 12**, utilizing a modern **Model-View-Controller (MVC)** pattern to ensure high performance, security, and clean code separation.

### Key Technical Pillars:
* **Role-Based Access Control (RBAC):** Three distinct middleware layers (Admin, Teacher, Student) to protect sensitive data and provide unique dashboards.
* **Automated Workflow:** Integration with **Gmail SMTP** to automatically notify students and provide credentials upon admission acceptance.
* **Secure Data Handling:** Uses **Eloquent ORM** for database integrity and **Bcrypt** for encrypted password management.
* **Resource Management:** A centralized **Laravel Storage system** (with public symlinks) for organizing and serving PDF courses and assignments.

## 🚀 Main Functionalities

### 🛡️ Administrator Suite
* **Admission Processing:** Review public applications and instantly convert them into registered student accounts.
* **Staff Oversight:** Complete management of teacher profiles and departmental assignments (DAI, PME, EII, ESA).
* **System Integrity:** Full control over the user database and system-wide configurations.

### 👨‍🏫 Teacher Hub
* **Digital Classroom:** Upload and manage course materials (PDFs) filtered by specific fields of study.
* **Task Assignment:** Create student assignments with detailed descriptions, downloadable files, and specific due dates.
* **Profile Personalization:** Manage professional descriptions and profile images.

### 👨‍🎓 Student Portal
* **Resource Library:** Access a dedicated dashboard to download courses and assignments specific to their department.
* **Academic Tracking:** Monitor upcoming assignment deadlines and submission requirements.
* **Self-Service Security:** Update personal passwords with built-in verification of the current password.

## 💻 Tech Stack
* **Backend:** PHP 8.2+ (Laravel 12 Framework)
* **Frontend:** Blade Templating, Bootstrap 5 (Responsive Design)
* **Database:** MySQL
* **Authentication:** Laravel Breeze
* **Services:** Gmail SMTP for automated mailing

---
