BUS RESERVATION SYSTEM - API CONNECTED VERSION

Architecture:
WEB APP ----\
             > BusAPI ---- MySQL database: bus_reservation
DESKTOP ----/

Important:
- The web app and desktop app no longer connect directly to MySQL.
- Only the PHP API connects to the database.
- If the API is not running, the web app and desktop app will stop/show an API connection error.

Folders:
1. BusAPI
   PHP API. Connects to MySQL.
2. BusWeb_API
   PHP web application. Calls BusAPI only.
3. BusDesktop_API
   C# WinForms desktop application. Calls BusAPI only.
4. database/bus_reservation.sql
   MySQL database file.

Default login:
username: admin
password: admin123

HOW TO RUN:

1. Start XAMPP
   - Start Apache
   - Start MySQL

2. Import database
   - Open http://localhost/phpmyadmin
   - Create database: bus_reservation
   - Import database/bus_reservation.sql

3. Run API first
   Open CMD:
   cd C:\path\to\bus_api_connected_FINAL\BusAPI
   C:\xampp\php\php.exe -S localhost:5000

   Keep this CMD open.

4. Test API
   Open:
   http://localhost:5000/api/health.php

   Expected:
   {"success":true,"status":"running","message":"Bus Reservation API Running"}

5. Run Web App
   Copy BusWeb_API folder to:
   C:\xampp\htdocs\BusWeb_API

   Open:
   http://localhost/BusWeb_API

6. Run Desktop App
   Open:
   BusDesktop_API\BusReservationWinForms.sln

   Press F5 in Visual Studio.

Run order:
1. XAMPP Apache + MySQL
2. BusAPI
3. BusWeb_API
4. BusDesktop_API
