# Commercial License Management System
### Hail Region Municipality — Electronic Services Portal

A PHP/MySQL web application that allows citizens to submit commercial license applications online and enables municipal administrators to review, process, and update request statuses through a dedicated dashboard.

---

## Features

### Public Portal
- **Home page** with live statistics (total, approved, pending, rejected requests)
- **License application form** — submit new applications with document uploads
- **Request tracking** — look up a request by its `REQ######` number or commercial registration number

### Admin Dashboard
- Secure login with bcrypt-hashed passwords
- View all submitted requests in a sortable table
- Update request status (Received → Under Review → Approved / Rejected)
- View full request details in a modal
- View and download attached documents

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.x |
| Database | MySQL / MariaDB (via PDO) |
| Frontend | Vanilla HTML/CSS/JS |
| Icons | Font Awesome 6 |
| Server | Apache (XAMPP) |

---

## Project Structure

```
license-management-system/
├── index.php                  # Public home page with statistics
├── apply.php                  # License application form
├── track.php                  # Request tracking page (UI)
├── track_request.php          # AJAX endpoint for tracking requests
├── get_documents.php          # AJAX endpoint to fetch documents
├── update.php                 # One-time utility: re-hash admin password
├── login.php                  # Admin login page
│
├── admin/
│   ├── dashboard.php          # Admin dashboard (requests table + stats)
│   ├── get_request_details.php# AJAX endpoint for request details
│   ├── update_status.php      # AJAX endpoint to update request status
│   └── logout.php             # Session destroy + redirect
│
├── includes/
│   ├── db_connection.php      # PDO database connection
│   └── functions.php          # Shared helper functions
│
├── css/
│   └── style.css              # Global stylesheet
│
├── js/
│   └── script.js              # Shared frontend JavaScript
│
├── uploads/                   # Uploaded document files
│   └── index.html             # Directory listing protection
│
└── license_management.sql     # Database schema + seed data
```

---

## Installation

### Prerequisites
- XAMPP (or any Apache + PHP 8+ + MySQL stack)
- PHP PDO and PDO_MySQL extensions enabled

### Steps

1. **Clone / copy** the project folder into `C:\xampp\htdocs\license-management-system\`

2. **Create the database**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Create a new database named `license_management`
   - Import `license_management.sql`

3. **Configure database credentials** in `includes/db_connection.php`:
   ```php
   $servername = "localhost";
   $username   = "root";
   $password   = "";          // change if your MySQL has a password
   $dbname     = "license_management";
   ```

4. **Ensure the `uploads/` directory is writable** by Apache:
   - On Windows/XAMPP this is usually automatic
   - On Linux: `chmod 775 uploads/`

5. **Access the application:**
   - Public portal: `http://localhost/license-management-system/`
   - Admin login: `http://localhost/license-management-system/login.php`

### Default Admin Credentials
| Field | Value |
|---|---|
| Username | `admin` |
| Password | `admin123` |

> **Important:** Change the default password immediately in a production environment. Use `update.php` to re-hash a new password, then delete or restrict access to that file.

---

## Known Issues & Incomplete Functionality

### 🐛 Bugs

1. **Status mismatch between admin and database (critical)**
   - The database stores statuses in Arabic (`مستلم`, `تحت التدقيق`, `موافق عليه`, `مرفوض`)
   - The admin dashboard status dropdown sends English values (`Received`, `Under Review`, `Approved`, `Rejected`)
   - `update_status.php` translates English → Arabic before saving, which works — but `dashboard.php` reads raw Arabic values from the DB and tries to map them using `get_status_color()` which also expects Arabic. However, the status `<select>` options are in English and the `selected` attribute check (`$request['status'] == 'Received'`) will **never match** the Arabic value stored in the DB, so the dropdown always shows "Change Status" instead of the current status.

2. **`get_documents.php` is not protected by admin authentication**
   - It lacks a `check_admin_login()` call, so any unauthenticated user who knows a `request_id` can fetch the list of uploaded file paths via a direct GET request.

3. **`get_status_color()` returns a CSS modifier string (`primary`, `warning`, etc.) but `dashboard.php` wraps it as `status-primary`, `status-warning`, etc.**
   - The actual CSS classes defined in `style.css` are likely `status-received`, `status-approved`, etc. This may cause status badge styling to break in the admin table.

4. **`upload_file()` uses a relative path `"uploads/"`**
   - When called from `apply.php` at the project root this works, but the path is relative to the CWD of the PHP process, not the file. If the working directory ever differs, uploads will fail silently (the file won't be found and no error is surfaced to the user, though the DB record is still created).

5. **`apply.php` does not validate that `license_end_date` is after `license_start_date`**
   - A user can submit a license with an end date in the past or earlier than the start date. There is no client-side or server-side check for this.

6. **`update.php` is a publicly accessible password-reset utility**
   - Visiting `http://localhost/license-management-system/update.php` resets the admin password to `admin123` with no authentication required. This file must be deleted or access-restricted after initial setup.

### ⚠️ Incomplete / Missing Functionality

1. **No email or SMS notifications**
   - Applicants receive their request number on-screen after submission, but there is no email confirmation, and no notification when the admin updates the status.

2. **No pagination on the admin requests table**
   - All requests are fetched with `SELECT * FROM requests` and rendered in one table. This will become slow and unusable with hundreds or thousands of records.

3. **No search or filter on the admin dashboard**
   - Admins cannot filter requests by status, date range, or activity type.

4. **No admin notes / rejection reason**
   - The `requests` table has a `notes` column, but there is no UI for admins to write notes and no display for applicants to see a rejection reason.

5. **No license renewal workflow**
   - The home page mentions "renew an existing license" but the application form treats every submission as a new application. There is no dedicated renewal path, and the duplicate commercial registration check would block renewal attempts.

6. **No applicant authentication**
   - Citizens submit applications anonymously. There is no applicant account system, so a person cannot view a history of all their own requests without the exact request number.

7. **No file type validation on the client side**
   - The file input has `accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"` but this is bypassable. Server-side MIME type validation (not just extension checking) is missing in `upload_file()`.

8. **No CSRF protection**
   - All POST forms (`apply.php`, `login.php`) and AJAX endpoints lack CSRF token verification.

9. **`admin/logout.php` not reviewed** — assumed to call `session_destroy()` and redirect, but the file was not read during this analysis.

10. **Average processing time is hardcoded**
    - `track.php` displays "3-5 working days" as a static string, not calculated from actual data.

---

## Security Notes for Production

- Delete or password-protect `update.php` after setup
- Change the default `admin` / `admin123` credentials immediately
- Add CSRF tokens to all forms
- Use HTTPS
- Restrict direct browser access to the `uploads/` folder (serve files through a PHP proxy that checks authentication)
- Add server-side MIME type validation for uploaded files
- Consider adding rate limiting to the tracking and login endpoints

---

## License

This project is developed for educational 
