
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../config/koneksi.php';

// Menyimpan absensi
if (isset($_POST['simpan'])) {
    $id_matkul = (int) $_POST['id_matkul'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status_kehadiran'];
    $keterangan = $_POST['keterangan'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO absensi
        (id_matkul, tanggal, status_kehadiran, keterangan)
        VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "isss",
        $id_matkul, $tanggal, $status, $keterangan
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: absensi.php");
        exit;
    } else {
        echo "Gagal menyimpan absensi.";
    }
}

// Menghapus absensi
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM absensi WHERE id_absensi = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: absensi.php");
    exit;
}

// Mengambil daftar mata kuliah
$matkul = mysqli_query($conn,
    "SELECT * FROM mata_kuliah ORDER BY nama_matkul");

// Mengambil data absensi
$result = mysqli_query($conn,
    "SELECT absensi.*, mata_kuliah.nama_matkul
    FROM absensi
    JOIN mata_kuliah
    ON absensi.id_matkul = mata_kuliah.id_matkul
    ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Absensi | Daily Schedule</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f7f3fc;
    padding: 25px;
    color: #393047;
}
.container {
    background: white;
    padding: 25px;
    border-radius: 15px;
}
h2 {
    color: #62428f;
    margin-bottom: 20px;
}
label {
    display: block;
    margin-top: 12px;
}
input, select, textarea {
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    box-sizing: border-box;
    border: 1px solid #ddd;
    border-radius: 7px;
}
button {
    background: #7656a8;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 7px;
    margin-top: 18px;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}
th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}
th {
    background: #7656a8;
    color: white;
}
a {
    color: #7656a8;
    text-decoration: none;
}
.kembali {
    display: inline-block;
    margin-top: 20px;
}
</style>
</head>

<body>
<div class="container">

<h2>Data Absensi Kuliah</h2>

<form method="POST">

    <label>Mata Kuliah</label>
    <select name="id_matkul" required>
        <option value="">Pilih Mata Kuliah</option>

        <?php while ($m = mysqli_fetch_assoc($matkul)) { ?>
        <option value="<?= (int)$m['id_matkul'] ?>">
            <?= htmlspecialchars($m['nama_matkul']) ?>
        </option>
        <?php } ?>
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <label>Status Kehadiran</label>
    <select name="status_kehadiran" required>
        <option value="">Pilih Kehadiran</option>
        <option value="Hadir">Hadir</option>
        <option value="Izin">Izin</option>
        <option value="Sakit">Sakit</option>
        <option value="Alpa">Alpa</option>
    </select>

    <label>Keterangan</label>
    <textarea name="keterangan"></textarea>

    <button type="submit" name="simpan">
        Simpan Absensi
    </button>

</form>

<h2 style="margin-top:30px;">Daftar Absensi</h2>

<table>
<tr>
    <th>Mata Kuliah</th>
    <th>Tanggal</th>
    <th>Status Kehadiran</th>
    <th>Keterangan</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['nama_matkul']) ?></td>
    <td><?= htmlspecialchars($row['tanggal']) ?></td>
    <td><?= htmlspecialchars($row['status_kehadiran']) ?></td>
    <td><?= htmlspecialchars($row['keterangan'] ?? '') ?></td>
    <td>
        <a href="?hapus=<?= (int)$row['id_absensi'] ?>"
           onclick="return confirm('Yakin ingin menghapus absensi ini?')">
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
