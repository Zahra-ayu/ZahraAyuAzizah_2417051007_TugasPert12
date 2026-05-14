<?php
session_start();
include 'koneksi.php';

if ($_SESSION['nama'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    mysqli_query($conn, "UPDATE users SET
        nama='$nama',
        password='$password'
        WHERE id='$id'
    ");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h1>Edit Data Pengguna</h1>

    <form method="POST">
        <p style="margin-bottom: 0;">Nama Pengguna:</p>
        <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>

        <br><br>

        <p style="margin-bottom: 0;">Password Baru:</p>
        <input type="password" name="password" placeholder="Password baru" required>

        <br><br><br>

        <button type="submit" name="update">
            Simpan Perubahan
        </button>

        <br><br>
        <a href="dashboard.php">
            <button type="button">Batal</button>
        </a>
    </form>
</body>
</html>