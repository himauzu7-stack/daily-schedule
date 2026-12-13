
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../config/koneksi.php';

// Simpan tugas
if (isset($_POST['simpan'])) {
    $id_matkul = (int) $_POST['id_matkul'];
    $nama_tugas = $_POST['nama_tugas'];
    $deskripsi = $_POST['deskripsi'];
    $deadline = $_POST['tanggal_deadline'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO tugas
        (id_matkul, nama_tugas, deskripsi, tanggal_deadline, status)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "issss",
        $id_matkul, $nama_tugas, $deskripsi, $deadline, $status
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: tugas.php");
        exit;
    } else {
        echo "Gagal menyimpan tugas.";
    }
}

// Hapus tugas
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM tugas WHERE id_tugas = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: tugas.php");
    exit;
}

// Daftar mata kuliah
$matkul = mysqli_query($conn,
    "SELECT * FROM mata_kuliah ORDER BY nama_matkul");

// Daftar tugas
$result = mysqli_query($conn,
    "SELECT tugas.*, mata_kuliah.nama_matkul
    FROM tugas
    JOIN mata_kuliah
    ON tugas.id_matkul = mata_kuliah.id_matkul
    ORDER BY tanggal_deadline ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Tugas | Daily Schedule</title>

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
    border: 0;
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

<h2>Data Tugas Kuliah</h2>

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

<label>Nama Tugas</label>
<input type="text" name="nama_tugas" required>

<label>Deskripsi Tugas</label>
<textarea name="deskripsi"></textarea>

<label>Tanggal Deadline</label>
<input type="date" name="tanggal_deadline" required>

<label>Status Tugas</label>
<select name="status" required>
<option value="Belum Dikerjakan">Belum Dikerjakan</option>
<option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
<option value="Selesai">Selesai</option>
</select>

<button type="submit" name="simpan">Simpan Tugas</button>

</form>

<h2 style="margin-top:30px;">Daftar Tugas</h2>

<table>
<tr>
<th>Mata Kuliah</th>
<th>Nama Tugas</th>
<th>Deskripsi</th>
<th>Deadline</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= htmlspecialchars($row['nama_matkul']) ?></td>
<td><?= htmlspecialchars($row['nama_tugas']) ?></td>
<td><?= htmlspecialchars($row['deskripsi'] ?? '') ?></td>
<td><?= htmlspecialchars($row['tanggal_deadline']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
<a href="?hapus=<?= (int)$row['id_tugas'] ?>"
onclick="return confirm('Yakin ingin menghapus tugas ini?')">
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
