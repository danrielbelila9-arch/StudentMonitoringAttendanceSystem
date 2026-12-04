STUDENT MANAGEMENT SYSTEM — QR-BASED ATTENDANCE
Technology: PHP, MySQL, XAMPP

INSTALLATION
1. Install XAMPP.
2. Copy the extracted student-management-system folder into C:\xampp\htdocs\
3. Open XAMPP Control Panel and Start Apache and MySQL.
4. Open http://localhost/phpmyadmin
5. Import database/student_management.sql (choose the SQL file and click Import).
6. Check config.php. Default XAMPP MySQL username=root and password is blank.
7. Open http://localhost/student-management-system/setup_admin.php
8. Create the teacher/admin account. After creating it, DELETE setup_admin.php.
9. Open http://localhost/student-management-system/login.php and log in.
10. Students can register from the registration page, then log in using their Student ID.

QR SCANNING
- Teacher: Admin Dashboard > Open QR Scanner > Start Camera.
- Student: log in and show the QR code on the dashboard.
- Scan using a laptop webcam or cellphone camera.
- QR scanning library and QR generation library load from CDNs, so internet is needed for those libraries.
- Browser camera access requires localhost or HTTPS. For a phone accessing a PC-hosted site over Wi-Fi, configure HTTPS on the server; plain HTTP on a LAN IP is generally blocked by browsers.
- If phone and server are separate devices, both must be on the same network and the site must be served securely (HTTPS).

ATTENDANCE RULES
- Scan time at or before configured late time = Present.
- Scan after configured late time = Late.
- One record per student per date. Re-scanning does not create duplicates.
- At end of day, teacher clicks Close Attendance / Mark Absent. This inserts Absent records for students with no scan.
- Set the late cutoff under Admin Dashboard > Settings.
- The app does not automatically run a background midnight job; teacher must close attendance at the end of the day.

SECURITY / DEPLOYMENT NOTES
- Change the default MySQL credentials if needed.
- Use HTTPS for real deployments.
- Do not expose setup_admin.php after initial setup.
- Student self-registration only verifies unique Student ID; the school should distribute/verify IDs to prevent unauthorized registrations.
- This is a starter academic project. Add backups, audit logs, rate limits, and stronger account verification before production use.
