<?php
    require_once "koneksi.php";

    // mengambil id anggota
    $id = $_POST['id'];

    //membuat query delete
    $query = "DELETE FROM anggota WHERE id = ?";
    //menyiapkan prepared statement
    $stmt = mysqli_prepare($koneksi, $query);
    //mengikat parameter
    mysqli_stmt_bind_param($stmt, "i", $id);

    //menjalankan query delete
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: data.php");
        exit;
    } else {
        die("Gagal Menghapus Data: " .mysqli_stmt_error($stmt));
    }
?>