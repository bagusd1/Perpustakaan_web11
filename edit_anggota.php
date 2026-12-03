<?php

require_once "koneksi.php";

$id = $_GET['id'];

// prepare wajib ya ini
$query = "SELECT * FROM anggota WHERE id=?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param ($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

//memeriksa apakahdata ditemukan
//if (mysqli_num_rows($result) == 0) {
//die ("data anggota tidak ditemukan")}

//ubah data
$row = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Pendaftaran Anggota Perpustakaan</h1>
    <a href="data.php">
        <button>Lihat Data Anggota</button>
    </a>

    <form action="proses_update.php" method="post">

        <input type="hidden" name="id" value="<?= $row['id']?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" placeholder="Contoh: 2026001"
        value=<?= htmlspecialchars($row["no_anggota"]); ?>><br>

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap"
        value=<?= htmlspecialchars($row["nama_lengkap"]); ?> ><br>

        <label for="email">Email</label>
        <input type="text" id="email" name="email" placeholder="nama@email.com"
        value=<?= htmlspecialchars($row["email"]);?> ><br>

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx"
        value=<?= htmlspecialchars($row["no_hp"]); ?>> <br>

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa"
               <?= $row['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>
               Mahasiswa</option>
            <option value="Dosen"
             <?= $row['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>
             Dosen</option>
            <option value="Tenaga Kependidikan"
             <?= $row['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : ""; ?>>
             Tenaga Kependidikan</option>
        </select><br>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"
            required><?= htmlspecialchars($row["alamat"]); ?></textarea>

        <br>
        <button type="submit">Ubah</button>
    </form>
</body>
</html>
