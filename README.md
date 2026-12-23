UNIRIDE - UNIVERSITY STUDENT CARPOOLING SYSTEM
Technologies: HTML, CSS, JavaScript, PHP, MySQL (XAMPP)

INSTALLATION
1. Copy the folder "university-carpooling" into:
   C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Choose Import and import:
   database/university_carpooling.sql
   (The SQL creates the database and its four tables.)
5. If your MySQL username/password is different from XAMPP defaults,
   edit config/database.php.
6. Open:
   http://localhost/university-carpooling/

ADMIN ACCOUNT
1. Register a normal account through the website.
2. Open phpMyAdmin > university_carpooling > SQL.
3. Run this query, replacing the email:
   UPDATE users SET role='Admin' WHERE email='your-email@example.com';
4. Log out and log in again. The admin dashboard will appear.

NOTES
- Public registration always creates Student accounts.
- Passenger seats are from 1 to 7; each accepted request uses one seat.
- A driver can mark a past trip as Completed from My Trips.
- Ratings are available between participants after trip completion.
- Payment, live GPS tracking and in-app chat are outside this MVP.
- This is a student project starter. Test all flows locally before submission.
