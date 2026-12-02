<?php

    require_once "koneksi.php";

    $id = $_GET['id'];

    //proses query update
    $query = "SELECT * FROM anggota WHERE id = ?";
    //menyiapkan prepared statement
    $stmt = mysqli_prepare($koneksi, $query);
    //mengikat parameter
    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $baris = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        label.pilihan { display: inline; font-weight: normal; margin-right: 16px; }
        input[type="text"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h2>Edit Data Anggota</h2>

    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id"
            value="<?= $baris['id'] ?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" name="no_anggota"
            value="<?= htmlspecialchars($baris['no_anggota']) ?>"
            maxlength="15" required>
        <br>

        <label for="nama_lengkap">Nama Anggota</label>
        <input type="text" name="nama_lengkap"
            value="<?= htmlspecialchars($baris['nama_lengkap']) ?>"
            maxlength="100" required>
        <br>

        <label for="email">Email</label>
        <input type="text" name="email"
            value="<?= htmlspecialchars($baris['email']) ?>"
            maxlength="100" required>
        <br>

        <label for="no_hp">Nomor HP </label>
        <input type="text" name="no_hp"
            value="<?= htmlspecialchars($baris['no_hp']) ?>"
            maxlength="15" required>
        <br>

        <label for="jenis_anggota">Jenis Anggota</label>
        <select name="jenis_anggota" required>

            <option value="Mahasiswa"
                <?= $baris['jenis_anggota'] == "Mahasiswa" ? "selected" : "" ?>>
                Mahasiswa
            </option>
            <option value="Dosen"
                <?= $baris['jenis_anggota'] == "Dosen" ? "selected" : "" ?>>
                Dosen
            </option>
            <option value="Tenaga Kependidikan"
                <?= $baris['jenis_anggota'] == "Tenaga Kependidikan" ? "selected" : "" ?>>
                Tenaga Kependidikan
            </option>

        </select>
        <br>

        <label for="alamat">Alamat</label>
        <input type="text" name="alamat"
            value="<?= htmlspecialchars($baris['alamat']) ?>"
            maxlength="255" required>
        <br>
        
        <button type="submit">Simpan</button>
    </form>
</body>
</html>