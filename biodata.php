
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../config/koneksi.php';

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
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "ssssssss",
        $name, $tempat_lahir, $tanggal_lahir,
        $jenis_kelamin, $alamat, $pendidikan,
        $hobi, $deskripsi
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Biodata berhasil disimpan!');</script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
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
    font-family: Arial;
    background: #faf7ff;
    padding: 25px;
}
.container {
    background: white;
    padding: 25px;
    border-radius: 12px;
}
input, textarea, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    box-sizing: border-box;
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
</style>
</head>
<body>

<div class="container">
<h2>Data Biodata Mahasiswa</h2>

<form method="POST">
    Nama Lengkap
    <input type="text" name="name" required>

    Tempat Lahir
    <input type="text" name="tempat_lahir" required>

    Tanggal Lahir
    <input type="date" name="tanggal_lahir" required>

    Jenis Kelamin
    <select name="jenis_kelamin" required>
        <option value="">Pilih Jenis Kelamin</option>
        <option value="Perempuan">Perempuan</option>
        <option value="Laki-laki">Laki-laki</option>
    </select>

    Alamat
    <textarea name="alamat" required></textarea>

    Pendidikan
    <input type="text" name="pendidikan" required>

    Hobi
    <textarea name="hobi"></textarea>

    Deskripsi
    <textarea name="deskripsi"></textarea>

    <button type="submit" name="simpan">Simpan Biodata</button>
</form>

<h2>Daftar Biodata</h2>

<table>
<tr>
    <th>Nama</th>
    <th>Tempat Lahir</th>
    <th>Tanggal Lahir</th>
    <th>Jenis Kelamin</th>
    <th>Alamat</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['tempat_lahir']) ?></td>
    <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
    <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
    <td><?= htmlspecialchars($row['alamat']) ?></td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>