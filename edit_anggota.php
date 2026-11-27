<!--
NAMA  : MEI ANDRIANI
NIM   : 250202020
KELAS : TI 2A
-->

<?php
require_once "koneksi.php";

$id = $_GET['id'];

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

//if (mysqli_num_rows($result) === 0) {
//   die("Data anggota tidak ditemukan.");
//}


//merubh result menjadi array asosiatif
$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        label.pilihan { display: inline; font-weight: normal; margin-right: 16px; }
        input[type="text"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32;
                    padding: 10px; width: 320px;}
    </style>
</head>
<body>
    <h1>Edit Data Anggota</h1>
    
    <button><a href="data_anggota.php">Lihat Data Anggota</a></button>

    <form action="proses_update.php" method="POST">
        
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']); ?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota"
        value="<?=htmlspecialchars($data['no_anggota']); ?>" required>

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap"
            value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>

        <label for="email">Email</label>
        <input type="text" id="email" name="email"
            value="<?= htmlspecialchars($data['email']); ?>" required>

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp"
            value="<?= htmlspecialchars($data['no_hp']); ?>"
            maxlength="15" required>

        <label for="jenis_anggota">Jenis Anggota</label>
        <select name="jenis_anggota" id="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa"
                <?= $data['jenis_anggota'] == 'Mahasiswa' ? 'selected' : ""; ?>>
                Mahasiswa
            </option>
            <option value="Dosen"
                <?= $data['jenis_anggota'] == 'Dosen' ? 'selected' : ""; ?>>
                Dosen
            </option>
            <option value="Tenaga Kependidikan"
                <?= $data['jenis_anggota'] == 'Tenaga Kependidikan' ? 'selected' : ""; ?>>
                Tenaga Kependidikan
            </option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat" rows="4"><?= htmlspecialchars($data['alamat']); ?></textarea>

        <button type="submit">Simpan</button>
    </form>
    
</body>
</html>