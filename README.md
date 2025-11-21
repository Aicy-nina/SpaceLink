# SpaceLink

## Project Description (2025)
SpaceLink is a refreshed 2025 marketplace for discovering, booking, and managing unique spaces for meetings, events, shoots, and celebrations. Hosts publish their venues while clients search, book, and simulate payments directly from the web app.

## Core Roles
- **User / Client** – signs up, browses listings, books a space, and tracks bookings.
- **Space Owner** – submits a verification document, then adds, edits, and manages their spaces (including viewing related bookings).

## Tech Overview
| Layer            | Technology                                      |
|------------------|-------------------------------------------------|
| Frontend         | React 18, React Router 6, Bootstrap 5           |
| Backend          | PHP 8 (vanilla) served via XAMPP                |
| Database         | MySQL (via phpMyAdmin / XAMPP)                  |
| Forms & Auth     | Formik, Yup, localStorage session management    |

## Getting Started

### 1. Clone & Install Frontend
```bash
git clone <repo-url> spacelink
cd spacelink/client
npm install
```

### 2. Set Up PHP Backend with XAMPP
1. Copy the `backend` folder into your XAMPP `htdocs` directory, e.g. `C:\xampp\htdocs\spacelink-backend`.
2. Open `http://localhost/phpmyadmin`, create a database named `spacelink`.
3. Import `backend/schema.sql`.
4. Update `backend/config.php` if your DB credentials differ from the defaults.
5. Start Apache & MySQL from the XAMPP control panel.

> Backend endpoints will now live at `http://localhost/spacelink-backend/*.php`.

### 3. Run the Frontend
```bash
cd spacelink/client
npm start
```
The React dev server runs on `http://localhost:3000` and proxies API calls to the PHP backend defined in `src/apiConfig.js`.

### 4. Smooth Signup Checklist
- Ensure Apache+MySQL are running.
- Confirm `http://localhost/spacelink-backend/signup.php` returns a JSON error when hit directly (means PHP is running).
- Every account now requires a 10-digit phone number. Space owners also provide their national ID (no PDF upload needed). Successful signup redirects you to `Login`.

## Login Experience
- **User dashboard** – profile info, booking list, and payment simulation tools.
- **Space Owner dashboard** – adds new spaces, edits listings, views bookings per space, and handles admin verifications.

## Contacts
- Gmail: SpaceLink@rentspace.com
- Facebook: SpaceLink@rentspace
