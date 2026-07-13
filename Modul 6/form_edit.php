<?php
include 'koneksi.php';
$id = $_GET['id'];
$sql = "SELECT * FROM karyawan WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
    
<head>
    <title>Edit Karyawan</title>
</head>

<body>
    <h2>Form Edit Data Karyawan</h2>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="ID" value="<?php echo $row['ID']; ?>">
        Nama: <input type="text" name="Nama" value="<?php echo $row['Nama']; ?>" required><br><br>
        Jabatan: <input type="text" name="Jabatan" value="<?php echo $row['Jabatan']; ?>" required><br><br>
        Email: <input type="email" name="Email" value="<?php echo $row['Email']; ?>" required><br><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>