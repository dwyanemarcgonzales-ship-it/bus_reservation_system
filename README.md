# Bus Reservation System

Ready-to-run starter project using:

- PHP + MySQL web app
- C# Windows Forms desktop app
- One shared MySQL database

## Default login

Username: `admin`  
Password: `admin123`

## Database setup

1. Open XAMPP.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Import `database/bus_reservation.sql`.

## Web app setup

1. Copy the `web` folder to your XAMPP `htdocs` folder.
2. Example path:

```text
C:\xampp\htdocs\bus-web
```

3. Open:

```text
http://localhost/bus-web
```

4. If your database password is not empty, edit:

```text
web/api/config.php
```

## C# Windows Forms desktop setup

1. Open Visual Studio 2022.
2. Open:

```text
desktop/BusReservationWinForms/BusReservationWinForms.csproj
```

3. Restore NuGet packages.
4. Run the project.

The desktop app uses the same MySQL database as the PHP web app.

## Important

If MySQL is not on the same computer, update the connection string in:

```text
desktop/BusReservationWinForms/Database.cs
```

Change `localhost` to your server IP address.

## Fix notes
- Fixed PHP pages so `$pdo` is available globally after loading `web/api/config.php`.
- Updated C# WinForms input sections to use labeled fields and larger layout rows, so fields no longer overlap or become hidden.
- Updated demo trip seed so arrival time is after departure time.
