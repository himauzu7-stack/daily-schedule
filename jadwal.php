
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../config/koneksi.php';

// Simpan jadwal
if (isset($_POST['simpan'])) {
    $id_matkul = (int) $_POST['id_matkul'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruangan = $_POST['ruangan'];
    $keterangan = $_POST['keterangan'];

    if ($jam_selesai <= $jam_mulai) {
        die("Jam selesai harus setelah jam mulai. <a href='jadwal.php'>Kembali</a>");
    }

    $cek = mysqli_prepare($conn,
        "SELECT id_jadwal FROM jadwal
         WHERE hari = ? AND ruangan = ?
         AND jam_mulai < ? AND jam_selesai > ?");

    mysqli_stmt_bind_param(
        $cek, "ssss", $hari, $ruangan, $jam_selesai, $jam_mulai
    );
    mysqli_stmt_execute($cek);
    $bentrok = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($bentrok) > 0) {
        die("Jadwal di ruangan tersebut bentrok. <a href='jadwal.php'>Kembali</a>");
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO jadwal
        (id_matkul, hari, jam_mulai, jam_selesai, ruangan, keterangan)
        VALUES (?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "isssss",
        $id_matkul, $hari, $jam_mulai,
        $jam_selesai, $ruangan, $keterangan
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: jadwal.php");
        exit;
    } else {
        echo "Gagal menyimpan jadwal.";
    }
}

// Hapus jadwal
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM jadwal WHERE id_jadwal = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: jadwal.php");
    exit;
}

$matkul = mysqli_query($conn,
    "SELECT * FROM mata_kuliah ORDER BY nama_matkul");

$result = mysqli_query($conn,
    "SELECT jadwal.*, mata_kuliah.nama_matkul,
    mata_kuliah.kode_matkul
    FROM jadwal
    JOIN mata_kuliah
    ON jadwal.id_matkul = mata_kuliah.id_matkul
    ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), jam_mulai");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jadwal Harian | Daily Schedule</title>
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
h2 { color: #62428f; margin-bottom: 20px; }
label { display: block; margin-top: 12px; }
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
th { background: #7656a8; color: white; }
a { color: #7656a8; text-decoration: none; }
.kembali { display: inline-block; margin-top: 20px; }
</style>
</head>
<body>
<div class="container">

<h2>Jadwal Harian</h2>

<form method="POST">

<label>Mata Kuliah</label>
<select name="id_matkul" required>
<option value="">Pilih Mata Kuliah</option>
<?php while ($m = mysqli_fetch_assoc($matkul)) { ?>
<option value="<?= (int)$m['id_matkul'] ?>">
<?= htmlspecialchars($m['kode_matkul'] . ' - ' . $m['nama_matkul']) ?>
</option>
<?php } ?>
</select>

<label>Hari</label>
<select name="hari" required>
<option value="">Pilih Hari</option>
<?php
$hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
foreach ($hariList as $hari) {
    echo '<option value="' . $hari . '">' . $hari . '</option>';
}
?>
</select>

<label>Jam Mulai</label>
<input type="time" name="jam_mulai" required>

<label>Jam Selesai</label>
<input type="time" name="jam_selesai" required>

<label>Ruangan</label>
<input type="text" name="ruangan" required>

<label>Keterangan</label>
<textarea name="keterangan"></textarea>

<button type="submit" name="simpan">Simpan Jadwal</button>
</form>

<h2 style="margin-top:30px;">Daftar Jadwal</h2>

<table>
<tr>
<th>Mata Kuliah</th>
<th>Hari</th>
<th>Jam</th>
<th>Ruangan</th>
<th>Keterangan</th>
<th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= htmlspecialchars($row['nama_matkul']) ?></td>
<td><?= htmlspecialchars($row['hari']) ?></td>
<td><?= htmlspecialchars(substr($row['jam_mulai'],0,5) . ' - ' . substr($row['jam_selesai'],0,5)) ?></td>
<td><?= htmlspecialchars($row['ruangan']) ?></td>
<td><?= htmlspecialchars($row['keterangan'] ?? '') ?></td>
<td>
<a href="?hapus=<?= (int)$row['id_jadwal'] ?>"
onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

<a class="kembali" href="dashboard.php">← Kembali ke Dashboard</a>
</div>
</body>
</html>
