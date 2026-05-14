<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit;
}

if (isset($_GET['hapus'])) {
    if ($_SESSION['nama'] == 'admin') {
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
    a {
        padding: 3px 8px;
        margin: 0 2px;
        border: 1px solid black;
        text-decoration: none;
        color: black;
        background-color: #f0f0f0;
    }
    </style>
</head>
<body>
    <h1>Selamat Datang,
        <?php echo $_SESSION['nama'];?>
        !
    </h1>

    <a href="logout.php">Logout</a>
    <hr>

    <?php if ($_SESSION['nama'] == 'admin') { ?>

    <h2>Menu Admin: Kelola Pengguna</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

    <?php
    $data = mysqli_query($conn, "SELECT * FROM users");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">
                Edit
            </a>

            <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">
                Hapus
            </a>
        </td>
    </tr>

    <?php } ?>
    </table>
    <?php } ?>
</body>
</html>