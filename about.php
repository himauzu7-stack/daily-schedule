
<?php
include "config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM biodata ORDER BY id_biodata DESC LIMIT 1");
$biodata = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me | Daily Schedule</title>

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
            max-width: 750px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px #ddd;
        }

        h1 {
            color: #7656a8;
            text-align: center;
            margin-bottom: 25px;
        }

        .profile p {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            line-height: 1.5;
        }

        .label {
            font-weight: bold;
            color: #7656a8;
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
                margin: 25px 15px;
                padding: 20px;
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

    <h1>About Me</h1>

    <?php if ($biodata) { ?>

    <div class="profile">

        <p><span class="label">Nama:</span>
            <?= htmlspecialchars($biodata['name']); ?></p>

        <p><span class="label">Tempat Lahir:</span>
            <?= htmlspecialchars($biodata['tempat_lahir']); ?></p>

        <p><span class="label">Tanggal Lahir:</span>
            <?= htmlspecialchars($biodata['tanggal_lahir']); ?></p>

        <p><span class="label">Jenis Kelamin:</span>
            <?= htmlspecialchars($biodata['jenis_kelamin']); ?></p>

        <p><span class="label">Alamat:</span>
            <?= htmlspecialchars($biodata['alamat']); ?></p>

        <p><span class="label">Pendidikan:</span>
            <?= htmlspecialchars($biodata['pendidikan']); ?></p>

        <p><span class="label">Hobi:</span>
            <?= htmlspecialchars($biodata['hobi']); ?></p>

        <p><span class="label">Tentang Saya:</span>
            <?= nl2br(htmlspecialchars($biodata['deskripsi'])); ?></p>

    </div>

    <?php } else { ?>

        <p style="text-align:center;">
            Biodata belum tersedia. Silakan tambahkan melalui halaman Admin.
        </p>

    <?php } ?>

</div>

<footer>
    <p>&copy; 2026 Daily Schedule. All Rights Reserved.</p>
</footer>

</body>
</html>
