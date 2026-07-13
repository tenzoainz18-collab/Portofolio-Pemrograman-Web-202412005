<?php
include 'koneksi.php';

// Mengambil data dari form
$id = $_POST['ID'];
$nama = $_POST['Nama'];
$jabatan = $_POST['Jabatan'];
$email = $_POST['Email'];

// Query untuk memperbarui data
$sql = "UPDATE karyawan SET Nama='$nama', Jabatan='$jabatan', Email='$email' WHERE ID=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
$conn->close();