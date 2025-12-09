<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM siswa WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    $query = "UPDATE siswa SET nama_lengkap='$nama_lengkap', nis='$nis', kelas='$kelas', jurusan='$jurusan' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header('Location: index.php');
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Siswa</h1>
    <form method="POST">
        <label>Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($row['nama_lengkap']); ?>" required><br>
        <label>NIS:</label>
        <input type="text" name="nis" value="<?php echo htmlspecialchars($row['nis']); ?>" required><br>
        <label>Kelas:</label>
        <input type="text" name="kelas" value="<?php echo htmlspecialchars($row['kelas']); ?>" required><br>
        <label>Jurusan:</label>
        <input type="text" name="jurusan" value="<?php echo htmlspecialchars($row['jurusan']); ?>" required><br>
        <button type="submit">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>