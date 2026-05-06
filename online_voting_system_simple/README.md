# 🗳️ Online Voting System (Simple)

A professional, secure, and feature-rich web-based voting platform designed to facilitate digital elections with administrative oversight and robust voter verification. Built with **PHP (XAMPP)**, **MySQL**, and **PHPMailer**, this system emphasizes security, transparency, and a modern user experience.

---

## 📑 Table of Contents
- [🚀 Key Features](#-key-features)
- [🛠️ Tech Stack](#️-tech-stack)
- [📐 System Architecture & Workflow](#-system-architecture--workflow)
- [🗄️ Database Schema](#️-database-schema)
- [🔒 Security & Verification](#-security--verification)
- [🔧 Installation & Configuration](#-installation--configuration)
- [🖥️ Admin Dashboard Details](#️-admin-dashboard-details)
- [📁 Project Structure](#-project-structure)
- [🚧 Future Enhancements](#-future-enhancements)

---

## 🚀 Key Features

### 👤 Voter Experience
- **Detailed Registration**: Collects name, surname, username, DOB (with age validation), state, city, phone, and voter ID.
- **Document Verification**: Mandatory upload of supporting identification (JPG, PNG, PDF) for admin review.
- **Two-Factor Authentication (2FA)**: Login is secured via a 6-digit OTP sent to the registered email address.
- **Smart Voting Logic**:
    - **Single Vote**: Prevents multiple votes by the same user using database-level constraints and session checks.
    - **Time-Bound Voting**: Voting is only accessible on the specific date configured by the administrator.
- **Live Election Results**: Real-time visualization of vote counts and percentages (if enabled by admin).

### 🛡️ Administrative Control
- **Unified Dashboard**: Real-time stats on registered candidates, total votes cast, and public visibility status.
- **Voter Approval Workflow**: Review pending registrations, inspect uploaded documents, and approve or reject voters.
- **Ballot Management**: Dynamic addition and removal of candidates.
- **Election Scheduling**: Set the official election date to restrict access outside of scheduled times.
- **Transparency Control**: Toggle live results visibility to maintain suspense or provide transparency.

---

## 🛠️ Tech Stack & Dependencies

### **Core Backend**
- **PHP 7.4+**: Utilizing procedural logic for simplicity with **Prepared Statements** for all database interactions.
- **MySQL (InnoDB)**: Chosen for its support of **ACID-compliant transactions**, which are critical for maintaining vote integrity.
- **PHPMailer**: A robust email library used for SMTP-based delivery of 2FA One-Time Passwords (OTPs).

### **Frontend & UI**
- **HTML5 & CSS3**: Custom "Government-style" UI using a modern dark/light theme with high-contrast elements for accessibility.
- **JavaScript (ES6)**: Handles client-side validation, dynamic UI updates (like the candidate search), and real-time visualization of results.
- **Responsive Design**: Optimized for desktop and mobile browsers to ensure voters can cast ballots from any device.

### **Development Environment**
- **XAMPP / WAMP**: Standard Windows-based local server environments.
- **Composer**: Used for managing the PHPMailer dependency.

---

## 📐 System Architecture & Workflow

### **1. User Flow (Voter Perspective)**
1.  **Landing**: Voter lands on `home.php` and explores live results (if enabled).
2.  **Registration**: New voter signs up at `signup.php`.
    - Mandatory fields: Personal details, Location, Voter ID.
    - **Document Upload**: Must upload a valid ID (JPG/PNG/PDF).
    - **Age Validation**: System automatically calculates age from DOB and blocks anyone under 18.
3.  **Approval Wait**: Account status is set to `pending`. Login is blocked until an admin approves the record.
4.  **Secure Login**:
    - Voter enters username and password.
    - System verifies credentials using `password_verify()`.
    - A 6-digit **OTP** is generated and emailed.
5.  **2FA Verification**: Voter enters the OTP at `verify_voter_otp.php`.
6.  **Casting the Ballot**:
    - Voter accesses `vote.php` (only allowed on the configured election date).
    - Voter selects a candidate and confirms their choice.
7.  **Completion**: Voter is redirected to `vote_success.php` and marked as `voted` in the database.

### **2. Administrative Flow**
1.  **Login**: Admin logs in using the 'Admin' role.
2.  **Voter Management**:
    - Admin reviews the `Voter Approvals` section.
    - Inspects uploaded documents to verify voter eligibility.
    - Approves or rejects the registration.
3.  **Ballot Configuration**:
    - Admin adds/removes candidates dynamically.
    - Changes are reflected immediately on the voter's ballot.
4.  **Election Control**:
    - Sets the **Official Voting Date**.
    - Toggles **Live Results** visibility for the public.

---

## 🔄 Data Flow Logic

### **The Voting Transaction**
To ensure that no vote is lost and no voter votes twice, the system uses a **Synchronous Transaction** in `vote.php`:

```sql
START TRANSACTION;
-- 1. Insert the vote record
INSERT INTO votes (voter_id, candidate_id) VALUES (?, ?);
-- 2. Update the voter's status
UPDATE voters SET voted = 1 WHERE id = ?;
COMMIT;
```
If either step fails (e.g., database connection drop), the entire process is rolled back, and the voter can try again, ensuring zero data corruption.

---

## 🗄️ Database Schema Deep-Dive

The system architecture revolves around 5 relational tables:

### **1. `voters`** (The User Core)
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | INT (PK) | Unique identifier. |
| `username` | VARCHAR | Unique login name. |
| `password` | VARCHAR | Bcrypt-hashed password string. |
| `status` | ENUM | `pending`, `approved`, or `rejected`. |
| `voted` | TINYINT | Flag (0 or 1) to prevent double voting. |
| `document_path`| VARCHAR | Local server path to the verification file. |

### **2. `admins`** (The Control Core)
| Column | Type | Description |
| :--- | :--- | :--- |
| `username` | VARCHAR | Unique admin login. |
| `password` | VARCHAR | Bcrypt-hashed password. |
| `email` | VARCHAR | Used for admin-level 2FA/OTPs. |

### **3. `candidates`** (The Ballot)
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | INT (PK) | Candidate ID. |
| `name` | VARCHAR | Display name of the candidate. |

### **4. `votes`** (The Transaction Log)
| Column | Type | Description |
| :--- | :--- | :--- |
| `voter_id` | INT (FK) | Links back to the `voters` table. |
| `candidate_id`| INT (FK) | Links back to the `candidates` table. |
| `voted_at` | TIMESTAMP | Audit trail for when the vote was cast. |

### **5. `voting_dates`** (System Configuration)
| Column | Type | Description |
| :--- | :--- | :--- |
| `voting_date` | DATE | The single day when `vote.php` is accessible. |
| `results_enabled`| TINYINT | Toggle for public visibility of `live_results.php`. |

---

## 🔒 Security Implementation Details

### **Bcrypt Password Hashing**
The system uses the industry-standard `PASSWORD_DEFAULT` algorithm in PHP, which implements **Bcrypt**. This ensures that even in the event of a database leak, passwords cannot be easily cracked.

### **SMTP-Based 2FA**
Login is not authorized until a 6-digit OTP is verified. This prevents unauthorized access even if a voter's password is compromised. The system connects to a secure SMTP server (e.g., Gmail) to deliver these codes.

### **Role-Based Access Control (RBAC)**
Every page uses session-based middleware:
- `admin.php` checks for `$_SESSION['is_admin']`.
- `vote.php` checks for `$_SESSION['voter_id']` AND `status == 'approved'`.

---

## 🔧 Installation & Detailed Setup

### **Step 1: Environment Setup**
1.  Download and install **XAMPP** (with PHP 7.4 or higher).
2.  Navigate to `C:\xampp\htdocs\` and clone this repository:
    ```bash
    git clone https://github.com/your-username/online_voting_system_simple.git
    ```

### **Step 2: Database Initialization**
1.  Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2.  Go to `http://localhost/phpmyadmin`.
3.  Create a new database named `online_voting_system`.
4.  Click on the **Import** tab and select the `database.sql` file from the project root.

### **Step 3: SMTP Configuration**
1.  Open `config.php` in a text editor.
2.  Configure your Gmail App Password:
    - Go to your Google Account -> Security -> **2-Step Verification**.
    - Scroll to the bottom and select **App Passwords**.
    - Generate a password for "Mail" and "Windows Computer".
3.  Update the constants in `config.php`:
    ```php
    define('SMTP_USER', 'your-email@gmail.com');
    define('SMTP_PASS', 'your-16-character-app-password');
    define('SENDER_EMAIL', 'your-email@gmail.com');
    ```

### **Step 4: Launching the System**
1.  Access the home page: `http://localhost/online_voting_system_simple/home.php`.
2.  **Default Admin Login**:
    - **Username**: `admin`
    - **Password**: `admin123`
3.  **Default Voter Login** (for testing):
    - **Username**: `sparsh123`
    - **Password**: `password123`

---

## 🖥️ Admin Dashboard Functionality

- **Live Stats**: Real-time counters for Candidates, Votes, and System Status.
- **Voter Verification Hub**: A dedicated section to review `pending` voters. Documents are displayed in an overlay for quick verification.
- **Candidate Management**: Simple CRUD operations for the ballot.
- **System Lockdown**: Setting the voting date to any date other than "today" will automatically block all voters from the ballot page.

---

## 📁 Project Structure & Map

- **`config.php`**: The heart of the system; handles DB connections, SMTP logic, and session starts.
- **`signup.php`**: Handles multi-part form data for voter registration and file uploads.
- **`login.php`**: Dual-role login portal for both Admins and Voters.
- **`vote.php`**: The secure voting logic with ACID transaction support.
- **`live_results.php`**: Data visualization page showing the current standings.
- **`static/`**: Contains `style.css` (custom gov theme) and `script.js` (frontend interactions).
- **`uploads/`**: Directory for storing voter identification documents.

---

## 🚧 Roadmap & Future Enhancements

- **Blockchain Ledger**: Implementing a private blockchain to make the `votes` table immutable and publicly auditable.
- **Biometric API**: Integrating facial recognition for voter registration.
- **Admin Audit Trail**: A new table to log every action taken by an administrator.
- **Automated Rejection Emails**: Automatically notify voters via email if their registration is rejected by the admin.

