## PHP Backend (XAMPP) Setup

1. Copy the `backend` folder into your XAMPP `htdocs` directory, e.g.:
   - `C:\\xampp\\htdocs\\spacelink-backend` (Windows)

2. Create the database and tables:
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Create a new database named `spacelink`
   - Import or run the SQL in `schema.sql`

3. Adjust configuration if needed:
   - Edit `config.php` and update:
     - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
     - `BASE_URL` if you use a different folder name

4. Backend endpoints (JSON responses):
   - `POST /signup.php` — user signup (first/second name, email, phone, password)
   - `POST /admin_signup.php` — space-owner signup (adds phone + national ID ticket)
   - `POST /login.php` — returns `{ token, user }` where token equals the user id
   - `GET /current_user.php` and `/user_details.php` — read profile via `Authorization: Bearer <id>`
   - `POST /spaces.php`, `PATCH /space_detail.php?id=...`, etc. for space CRUD
   - `POST /create_booking.php`, `POST /create_payment.php` for bookings/payments
   - `GET /admins.php`, `POST /add_admin.php`, `PATCH /update_admin_status.php` for owner verification


