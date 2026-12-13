
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/../config/koneksi.php';

$username = "siti";
$password_baru = "Admin12345";

$hash = password_hash($password_baru, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn,
    "UPDATE admin SET password = ? WHERE unsername = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $hash, $username);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo "Password berhasil diperbarui!";
    echo "<br>Username: siti";
    echo "<br>Password: Admin12345";
} else {
    echo "Data admin tidak ditemukan atau password tidak berubah.";
}

mysqli_stmt_close($stmt);
?>
