
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../config/koneksi.php';

// Menyimpan mata kuliah
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_matkul'];
    $nama = $_POST['nama_matkul'];
    $sks = (int) $_POST['sks'];
    $dosen = $_POST['dosen'];
    $kelas = $_POST['kelas'];
    $semester = (int) $_POST['id_semester'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO mata_kuliah
        (kode_matkul, nama_matkul, sks, dosen, kelas, id_semester)
        VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "ssissi",
        $kode, $nama, $sks, $dosen, $kelas, $semester
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: mata_kuliah.php");
        exit;
    } else {
        echo "Gagal menyimpan mata kuliah: " . htmlspecialchars(mysqli_error($conn));
    }
}

// Menghapus mata kuliah
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM mata_kuliah WHERE id_matkul = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: mata_kuliah.php");
    exit;
}

// Mengambil data semester untuk pilihan
$semesterList = mysqli_query($conn,
    "SELECT * FROM semester ORDER BY id_semester DESC");

// Mengambil daftar mata kuliah
$result = mysqli_query($conn,
    "SELECT mata_kuliah.*, semester.nama_semester,
    semester.tahun_ajaran
    FROM mata_kuliah
    LEFT JOIN semester
    ON mata_kuliah.id_semester = semester.id_semester
    ORDER BY mata_kuliah.id_matkul DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Mata Kuliah | Daily Schedule</title>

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
input, select {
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

<h2>Data Mata Kuliah</h2>

<form method="POST">

    <label>Kode Mata Kuliah</label>
    <input type="text" name="kode_matkul" required>

    <label>Nama Mata Kuliah</label>
    <input type="text" name="nama_matkul" required>

    <label>Jumlah SKS</label>
    <input type="number" name="sks" min="1" max="6" required>

    <label>Nama Dosen</label>
    <input type="text" name="dosen" required>

    <label>Kelas</label>
    <input type="text" name="kelas" required>

    <label>Semester</label>
    <select name="id_semester" required>
        <option value="">Pilih Semester</option>
        <?php while ($s = mysqli_fetch_assoc($semesterList)) { ?>
            <option value="<?= (int)$s['id_semester'] ?>">
                <?= htmlspecialchars($s['nama_semester'] . ' - ' . $s['tahun_ajaran']) ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit" name="simpan">Simpan Mata Kuliah</button>
</form>

<h2 style="margin-top:30px;">Daftar Mata Kuliah</h2>

<table>
<tr>
    <th>Kode</th>
    <th>Nama Mata Kuliah</th>
    <th>SKS</th>
    <th>Dosen</th>
    <th>Kelas</th>
    <th>Semester</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['kode_matkul']) ?></td>
    <td><?= htmlspecialchars($row['nama_matkul']) ?></td>
    <td><?= (int)$row['sks'] ?></td>
    <td><?= htmlspecialchars($row['dosen']) ?></td>
    <td><?= htmlspecialchars($row['kelas']) ?></td>
    <td><?= htmlspecialchars(($row['nama_semester'] ?? '-') . ' - ' . ($row['tahun_ajaran'] ?? '-')) ?></td>
    <td>
        <a href="?hapus=<?= (int)$row['id_matkul'] ?>"
           onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>

</table>

<a class="kembali" href="dashboard.php">← Kembali ke Dashboard</a>

</div>
</body>
</html>
