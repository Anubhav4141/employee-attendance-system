PEOPLEPULSE — Employee Attendance & Performance Management

Requirements
- PHP 8.2+ (tested target: PHP 8.5)
- PDO SQLite extension enabled
- No Composer / Node / MySQL required

Run
1. Open this folder in Command Prompt.
2. Run: php -S localhost:8000
3. Open: http://localhost:8000/
4. Login with:
   Admin: admin@peoplepulse.local / Admin@123
   Manager: manager@peoplepulse.local / Manager@123
   Employee: employee@peoplepulse.local / Employee@123

The application automatically initializes and seeds the SQLite database if the users table is empty.

Main modules
- Role-based authentication
- Admin: employees, departments, attendance, leaves, criteria, performance, goals, reports
- Manager: team, attendance, leaves, performance, goals
- Employee: attendance, leaves, performance, goals
- Responsive UI
- CSRF protection
- Prepared statements
- Attendance CSV export
