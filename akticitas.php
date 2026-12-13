
<?php
include "config/koneksi.php";

$jadwal = mysqli_query($conn, "
    SELECT jadwal.*, mata_kuliah.nama_matkul
    FROM jadwal
    JOIN mata_kuliah
    ON jadwal.id_matkul = mata_kuliah.id_matkul
    ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
    'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai
");

$tugas = mysqli_query($conn, "
    SELECT tugas.*, mata_kuliah.nama_matkul
    FROM tugas
    JOIN mata_kuliah
    ON tugas.id_matkul = mata_kuliah.id_matkul
    ORDER BY tanggal_deadline ASC
");

$rutinitas = mysqli_query($conn, "
    SELECT * FROM rutinitas
    ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
    'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Activities | Daily Schedule</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f3fc;
            color: #30263d;
        }

        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #ddd;
        }

        .logo {
            color: #7656a8;
            font-size: 24px;
            font-weight: bold;
        }

        nav a {
            text-decoration: none;
            color: #30263d;
            margin-left: 20px;
        }

        nav a:hover {
            color: #7656a8;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #7656a8;
            margin-bottom: 30px;
        }

        h2 {
            color: #7656a8;
            margin-bottom: 15px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px #e5dfee;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #7656a8;
            color: white;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 5px;
                display: inline-block;
            }

            .container {
                margin: 20px auto;
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Daily Schedule</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Me</a>
        <a href="activities.php">My Activities</a>
        <a href="admin/login.php">Admin</a>
    </nav>
</header>

<div class="container">

    <h1>My Activities</h1>

    <div class="section">
        <h2>Jadwal Kuliah</h2>

        <table>
            <tr>
                <th>Mata Kuliah</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Ruangan</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($jadwal)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_matkul']); ?></td>
                <td><?= htmlspecialchars($row['hari']); ?></td>
                <td>
                    <?= htmlspecialchars(substr($row['jam_mulai'], 0, 5)); ?>
                    -
                    <?= htmlspecialchars(substr($row['jam_selesai'], 0, 5)); ?>
                </td>
                <td><?= htmlspecialchars($row['ruangan']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="section">
        <h2>Daftar Tugas</h2>

        <table>
            <tr>
                <th>Nama Tugas</th>
                <th>Mata Kuliah</th>
                <th>Deadline</th>
                <th>Status</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($tugas)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_tugas']); ?></td>
                <td><?= htmlspecialchars($row['nama_matkul']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_deadline']); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="section">
        <h2>Rutinitas Harian</h2>

        <table>
            <tr>
                <th>Kegiatan</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Kategori</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($rutinitas)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_kegiatan']); ?></td>
                <td><?= htmlspecialchars($row['hari']); ?></td>
                <td>
                    <?= htmlspecialchars(substr($row['jam_mulai'], 0, 5)); ?>
                    -
                    <?= htmlspecialchars(substr($row['jam_selesai'], 0, 5)); ?>
                </td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

<footer>
    <p>&copy; 2026 Daily Schedule. All Rights Reserved.</p>
</footer>

</body>
</html>
