
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../config/koneksi.php';

$edit_data = null;

// Ambil data untuk diedit
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM semester WHERE id_semester = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($hasil);
}

// Simpan semester
if (isset($_POST['simpan'])) {
    $nama_semester = $_POST['nama_semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO semester (nama_semester, tahun_ajaran, status)
        VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sss",
        $nama_semester, $tahun_ajaran, $status
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: semester.php");
        exit;
    }
}

// Update semester
if (isset($_POST['update'])) {
    $id = (int) $_POST['id_semester'];
    $nama_semester = $_POST['nama_semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($conn,
        "UPDATE semester SET nama_semester=?,
        tahun_ajaran=?, status=? WHERE id_semester=?"
    );

    mysqli_stmt_bind_param($stmt, "sssi",
        $nama_semester, $tahun_ajaran, $status, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: semester.php");
        exit;
    }
}

// Hapus semester
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM semester WHERE id_semester=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: semester.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM semester");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Semester</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f7f3fc;
    padding: 25px;
    color: #30263d;
}

.container {
    background: white;
    padding: 25px;
    border-radius: 12px;
    max-width: 1000px;
    margin: auto;
}

h2 {
    color: #7656a8;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    box-sizing: border-box;
    border: 1px solid #ddd;
    border-radius: 6px;
}

button {
    background: #7656a8;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

th {
    background: #7656a8;
    color: white;
}

.edit {
    color: #7656a8;
    text-decoration: none;
}

.hapus {
    color: red;
    text-decoration: none;
}

.kembali {
    display: inline-block;
    margin-top: 20px;
    color: #7656a8;
    text-decoration: none;
}

@media(max-width: 700px) {
    .container {
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<div class="container">

<h2>Data Semester</h2>

<form method="POST">

    <?php if ($edit_data) { ?>
        <input type="hidden" name="id_semester"
        value="<?= $edit_data['id_semester'] ?>">
    <?php } ?>

    Nama Semester
    <select name="nama_semester" required>
        <option value="">Pilih Semester</option>

        <option value="Ganjil"
        <?= (($edit_data['nama_semester'] ?? '') == 'Ganjil') ? 'selected' : '' ?>>
        Ganjil</option>

        <option value="Genap"
        <?= (($edit_data['nama_semester'] ?? '') == 'Genap') ? 'selected' : '' ?>>
        Genap</option>

        <option value="Pendek"
        <?= (($edit_data['nama_semester'] ?? '') == 'Pendek') ? 'selected' : '' ?>>
        Pendek</option>
    </select>

    Tahun Ajaran
    <input type="text" name="tahun_ajaran"
    placeholder="Contoh: 2026/2027" required
    value="<?= htmlspecialchars($edit_data['tahun_ajaran'] ?? '') ?>">

    Status
    <select name="status" required>
        <option value="">Pilih Status</option>

        <option value="Aktif"
        <?= (($edit_data['status'] ?? '') == 'Aktif') ? 'selected' : '' ?>>
        Aktif</option>

        <option value="Tidak Aktif"
        <?= (($edit_data['status'] ?? '') == 'Tidak Aktif') ? 'selected' : '' ?>>
        Tidak Aktif</option>
    </select>

    <?php if ($edit_data) { ?>
        <button type="submit" name="update">Update Semester</button>
        <a href="semester.php">Batal</a>
    <?php } else { ?>
        <button type="submit" name="simpan">Simpan Semester</button>
    <?php } ?>

</form>

<h2>Daftar Semester</h2>

<table>
<tr>
    <th>No</th>
    <th>Nama Semester</th>
    <th>Tahun Ajaran</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['nama_semester']) ?></td>
    <td><?= htmlspecialchars($row['tahun_ajaran']) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
    <td>
        <a class="edit"
        href="semester.php?edit=<?= $row['id_semester'] ?>">Edit</a>

        |

        <a class="hapus"
        href="semester.php?hapus=<?= $row['id_semester'] ?>"
        onclick="return confirm('Yakin ingin menghapus semester?')">
        Hapus</a>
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