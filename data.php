<?php
session_start();
require_once "koneksi.php";
//require_once "auth.php";

$sql = "SELECT id, no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota ORDER BY id ASC";
$hasil = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota Perpustakaan Terdaftar</title>
</head>
<body>
    Selamat datang <?= $_SESSION['username']?></h1>
    <h2>Data Anggota Perpustakaan Terdaftar</h2>
    <!-- <form action="logout.php" method="POST" style="display:inline;"
        onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form> -->
    <a href="form_anggota.php">
        <button>Tambah Data Anggota</button>
    </a>

    <table border=1>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Hapus Data</th>
                <th>Edit Data</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($hasil && mysqli_num_rows($hasil) > 0) { ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row["no_anggota"]); ?></td>
                        <td><?php echo htmlspecialchars($row["nama_lengkap"]); ?></td>
                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><?php echo htmlspecialchars($row["no_hp"]); ?></td>
                        <td><?php echo htmlspecialchars($row["jenis_anggota"]); ?></td>
                        <td><?php echo htmlspecialchars($row["alamat"]); ?></td>
                        <td>
                            <form action="hapus_data.php" method="POST" style="display:inline;" 
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <input type="hidden" name="id" value="<?= $row['id'];?>">   
                                <button type="submit">Hapus</button>
                             </form>
                        </td>
                        <td>
                           <a href="edit_anggota.php?id=<?= $row['id']; ?>">
                            <Button>Edit</Button>
                           </a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data anggota.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>