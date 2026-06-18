```markdown
# Laravel Change Request & Infrastructure Audit System

A secure, full-stack enterprise web application engineered to automate internal corporate workflows, technical ticketing, and server monitoring compliance logs. 

---

## 🚀 Key Features

### 1. Change Request Management Module
* **Technical Ticketing:** Log, categorize, and route internal development/infrastructure requests.
* **Department Segmentation:** Seamless grouping across various operational modules (`DEV`, `Network/Infrastructure`, `GIS/Support`).
* **Live Admin Dashboard:** Dynamic priority status tracking (`Action Required`, `Assigned to Engineer`) with custom priority weights (`High`, `Medium`, `Low`).

### 2. System Backup Audit Portal
* **Advanced Date Filtering:** High-performance boundary-filtered search query tools for data matching.
* **Compliance Reporting:** Instant translation of filtered system data tables into official, downloadable **PDF Reports**.
* **Verification Media System:** Secure image evidence upload pipelines to audit backup validation logs.

### 3. Core Architecture & UX Optimizations
* **Role-Based Access Control (RBAC):** Granular middleware guards enforcing route security and database row access limits.
* **Server-Side Request Validation:** Enforces strict parameters on registration, data entry, and multi-date forms.
* **Integrated SMTP Mail System:** Automatic triggers handling system email updates and status notification logs.
* **Zero-Reload Visibility Toggles:** Optimized UI performance leveraging client-side JavaScript DOM manipulation for instant data table toggles.
* **F5 Parameter Auto-Reset:** Session performance handler that automatically purges active URL filter parameters upon a manual page refresh (F5).

---

## 🛠️ Tech Stack
* **Backend:** PHP (Laravel MVC Framework)
* **Frontend:** Blade Templating Engine, Tailwind CSS, JavaScript (Vanilla DOM)
* **Database:** MySQL
* **Security & Auth:** Authentication, Request Validation, Role-Based Access Control (RBAC) Middleware
* **Mailing:** SMTP Protocol Integration (Automated Notifications)
* **Document Rendering:** Dompdf / Laravel PDF Package

---

## ⚙️ Installation & Setup

1. **Clone the Repository:**
```bash
   git clone [https://github.com/your-username/laravel-change-request-form.git](https://github.com/your-username/laravel-change-request-form.git)
   cd laravel-change-request-form

```

2. **Install Dependencies:**

```bash
   composer install
   npm install && npm run dev

```

3. **Environment Setup:**
Copy the example environment file and configure your database and SMTP mail credentials:

```bash
   cp .env.example .env
   php artisan key:generate

```

4. **Run Database Migrations & Seeders:**

```bash
   php artisan migrate --seed

```

5. **Link Storage (for image verifications):**

```bash
   php artisan storage:link

```

6. **Start the Application:**

```bash
   php artisan serve

```

```

```