
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include "../config/koneksi.php";

// Tambah rutinitas
if (isset($_POST['simpan'])) {
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $kategori = $_POST['kategori'];
    $keterangan = $_POST['keterangan'];

    if ($jam_selesai <= $jam_mulai) {
        echo "<script>alert('Jam selesai harus setelah jam mulai!');</script>";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO rutinitas
            (nama_kegiatan, hari, jam_mulai, jam_selesai, kategori, keterangan)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "ssssss",
            $nama_kegiatan, $hari, $jam_mulai,
            $jam_selesai, $kategori, $keterangan
        );

        mysqli_stmt_execute($stmt);
        header("Location: rutinitas.php");
        exit;
    }
}

// Hapus rutinitas
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM rutinitas WHERE id_rutinitas = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: rutinitas.php");
    exit;
}

// Ambil data rutinitas
$data = mysqli_query($conn,
    "SELECT * FROM rutinitas
    ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
    'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rutinitas</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f3fc;
            margin: 0;
            padding: 30px;
            color: #30263d;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #ddd;
        }

        h2 {
            color: #7656a8;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 15px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            background: #7656a8;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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

        .hapus {
            color: #d33;
            text-decoration: none;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #7656a8;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Rutinitas Harian</h2>
    <p>Atur kegiatan sehari-harimu di sini.</p>

    <form method="POST">

        <label>Nama Kegiatan</label>
        <input type="text" name="nama_kegiatan"
               placeholder="Contoh: Belajar" required>

        <label>Hari</label>
        <select name="hari" required>
            <option value="">Pilih Hari</option>
            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>
            <option>Sabtu</option>
            <option>Minggu</option>
        </select>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">Pilih Kategori</option>
            <option>Kuliah</option>
            <option>Belajar</option>
            <option>Pribadi</option>
            <option>Istirahat</option>
            <option>Ibadah</option>
            <option>Lainnya</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan"
                  placeholder="Keterangan kegiatan"></textarea>

        <button type="submit" name="simpan">
            Simpan Rutinitas
        </button>

    </form>

    <h2>Daftar Rutinitas</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kegiatan</th>
            <th>Hari</th>
            <th>Waktu</th>
            <th>Kategori</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_kegiatan']); ?></td>
            <td><?= htmlspecialchars($row['hari']); ?></td>
            <td>
                <?= htmlspecialchars(substr($row['jam_mulai'], 0, 5)); ?>
                -
                <?= htmlspecialchars(substr($row['jam_selesai'], 0, 5)); ?>
            </td>
            <td><?= htmlspecialchars($row['kategori']); ?></td>
            <td><?= htmlspecialchars($row['keterangan'] ?? ''); ?></td>
            <td>
                <a class="hapus"
                   href="rutinitas.php?hapus=<?= $row['id_rutinitas']; ?>"
                   onclick="return confirm('Yakin ingin menghapus rutinitas ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <a class="kembali" href="dashboard.php">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>