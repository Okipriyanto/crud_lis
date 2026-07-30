<?php
include_once("config.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Karena relasi ON DELETE CASCADE di SQL, order dan hasil tes pasien ini akan otomatis ikut terhapus
    $result = mysqli_query($koneksi, "DELETE FROM Patients WHERE patient_id=$id");

    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menghapus data pasien: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
    exit();
}
?>