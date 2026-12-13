
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Daily Schedule</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f3fc;
            display: flex;
            min-height: 100vh;
            color: #393047;
        }

        .sidebar {
            width: 240px;
            background: #7656a8;
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 10px;
        }

        .sidebar p {
            color: #e6d9f5;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #987bbd;
        }

        .main-content {
            flex: 1;
            padding: 35px;
        }

        header {
            margin-bottom: 30px;
        }

        header h1 {
            color: #493466;
            margin-bottom: 8px;
        }

        .welcome {
            background: #e9dff7;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #62428f;
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(80,55,110,0.08);
        }

        .card h3 {
            color: #81788c;
            margin-bottom: 15px;
        }

        .card p {
            color: #7656a8;
            font-size: 30px;
            font-weight: bold;
        }

        .quote {
            margin-top: 25px;
            padding: 25px;
            background: white;
            border-radius: 15px;
            text-align: center;
        }

        .quote h3 {
            color: #7656a8;
            margin-bottom: 10px;
        }

        @media(max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2>Daily Schedule</h2>
        <p>ADMIN PANEL</p>

        <a href="dashboard.php">Dashboard</a>
        <a href="#">Data Pengguna</a>
        <a href="#">Data Biodata</a>
        <a href="#">Data Semester</a>
        <a href="#">Mata Kuliah</a>
        <a href="#">Jadwal</a>
        <a href="#">Tugas</a>
        <a href="#">Absensi</a>
        <a href="#">Rutinitas</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="main-content">

        <header>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di Daily Schedule!</p>
        </header>

        <section class="welcome">
            <h2>Kelola Aktivitas dengan Lebih Teratur ✨</h2>
            <p>Pantau dan kelola seluruh data Daily Schedule melalui halaman ini.</p>
        </section>

        <section class="cards">

            <div class="card">
                <h3>Total Pengguna</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Total Semester</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Total Mata Kuliah</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Total Jadwal</h3>
                <p>0</p>
            </div>

        </section>

        <section class="quote">
            <h3>Daily Reminder 🌷</h3>
            <p>"Small steps every day lead to big changes."</p>
        </section>

    </main>

</body>
</html>
