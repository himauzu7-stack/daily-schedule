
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
        "SELECT * FROM biodata WHERE id_biodata = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($hasil);
}

// Simpan biodata baru
if (isset($_POST['simpan'])) {
    $name = $_POST['name'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $pendidikan = $_POST['pendidikan'];
    $hobi = $_POST['hobi'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO biodata
        (name, tempat_lahir, tanggal_lahir, jenis_kelamin,
        alamat, pendidikan, hobi, deskripsi)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "ssssssss",
        $name, $tempat_lahir, $tanggal_lahir,
        $jenis_kelamin, $alamat, $pendidikan,
        $hobi, $deskripsi
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: biodata.php");
        exit;
    } else {
        echo "Gagal menyimpan biodata.";
    }
}

// Update biodata
if (isset($_POST['update'])) {
    $id = (int) $_POST['id_biodata'];

    $name = $_POST['name'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $pendidikan = $_POST['pendidikan'];
    $hobi = $_POST['hobi'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = mysqli_prepare($conn,
        "UPDATE biodata SET
        name=?, tempat_lahir=?, tanggal_lahir=?,
        jenis_kelamin=?, alamat=?, pendidikan=?,
        hobi=?, deskripsi=?
        WHERE id_biodata=?"
    );

    mysqli_stmt_bind_param(
        $stmt, "ssssssssi",
        $name, $tempat_lahir, $tanggal_lahir,
        $jenis_kelamin, $alamat, $pendidikan,
        $hobi, $deskripsi, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: biodata.php");
        exit;
    } else {
        echo "Gagal memperbarui biodata.";
    }
}

// Hapus biodata
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM biodata WHERE id_biodata = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: biodata.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM biodata");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Biodata</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #faf7ff;
    padding: 25px;
    color: #30263d;
}

.container {
    background: white;
    padding: 25px;
    border-radius: 12px;
    max-width: 1100px;
    margin: auto;
}

h2 {
    color: #7656a8;
}

input, textarea, select {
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

.aksi a {
    text-decoration: none;
    margin-right: 8px;
}

.edit {
    color: #7656a8;
}

.hapus {
    color: red;
}

.kembali {
    display: inline-block;
    margin-top: 20px;
    color: #7656a8;
    text-decoration: none;
}

@media (max-width: 700px) {
    .container {
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<div class="container">

<h2>Data Biodata Mahasiswa</h2>

<form method="POST">

    <?php if ($edit_data) { ?>
        <input type="hidden" name="id_biodata"
        value="<?= $edit_data['id_biodata'] ?>">
    <?php } ?>

    Nama Lengkap
    <input type="text" name="name" required
    value="<?= htmlspecialchars($edit_data['name'] ?? '') ?>">

    Tempat Lahir
    <input type="text" name="tempat_lahir" required
    value="<?= htmlspecialchars($edit_data['tempat_lahir'] ?? '') ?>">

    Tanggal Lahir
    <input type="date" name="tanggal_lahir" required
    value="<?= htmlspecialchars($edit_data['tanggal_lahir'] ?? '') ?>">

    Jenis Kelamin
    <select name="jenis_kelamin" required>
        <option value="">Pilih Jenis Kelamin</option>

        <option value="Perempuan"
        <?= (($edit_data['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : '' ?>>
        Perempuan</option>

        <option value="Laki-laki"
        <?= (($edit_data['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'selected' : '' ?>>
        Laki-laki</option>
    </select>

    Alamat
    <textarea name="alamat" required><?= htmlspecialchars($edit_data['alamat'] ?? '') ?></textarea>

    Pendidikan
    <input type="text" name="pendidikan" required
    value="<?= htmlspecialchars($edit_data['pendidikan'] ?? '') ?>">

    Hobi
    <textarea name="hobi"><?= htmlspecialchars($edit_data['hobi'] ?? '') ?></textarea>

    Deskripsi
    <textarea name="deskripsi"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>

    <?php if ($edit_data) { ?>
        <button type="submit" name="update">Update Biodata</button>
        <a href="biodata.php">Batal</a>
    <?php } else { ?>
        <button type="submit" name="simpan">Simpan Biodata</button>
    <?php } ?>

</form>

<h2>Daftar Biodata</h2>

<table>
<tr>
    <th>Nama</th>
    <th>Tempat Lahir</th>
    <th>Tanggal Lahir</th>
    <th>Jenis Kelamin</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['tempat_lahir']) ?></td>
    <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
    <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
    <td><?= htmlspecialchars($row['alamat']) ?></td>

    <td class="aksi">
        <a class="edit"
        href="biodata.php?edit=<?= $row['id_biodata'] ?>">
        Edit</a>

        <a class="hapus"
        href="biodata.php?hapus=<?= $row['id_biodata'] ?>"
        onclick="return confirm('Yakin ingin menghapus biodata?')">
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