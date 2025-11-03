<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kecamatan</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #007bff;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            color: #2c3e50;
        }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
            width: 100%;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 4px rgba(0,123,255,0.5);
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            text-align: center;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-save {
            background-color: #28a745;
        }

        .btn-save:hover {
            background-color: #218838;
        }

        .btn-back {
            background-color: #6c757d;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }

    </style>
</head>
<body>
<?php
$conn = new mysqli("localhost", "root", "", "latihan_8");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM data_kecamatan WHERE id=$id");

if ($result->num_rows == 0) {
    echo "<div class='container'><h2>Data tidak ditemukan.</h2><a class='btn btn-back' href='index.php'>Kembali</a></div>";
    exit;
}

$row = $result->fetch_assoc();
?>

<div class="container">
    <h1>Edit Data Kecamatan</h1>
    <form method="POST" action="">
        <label>Kecamatan</label>
        <input type="text" name="kecamatan" value="<?php echo $row['kecamatan']; ?>" required>

        <label>Longitude</label>
        <input type="text" name="longitude" value="<?php echo $row['longitude']; ?>" required>

        <label>Latitude</label>
        <input type="text" name="latitude" value="<?php echo $row['latitude']; ?>" required>

        <label>Luas (km²)</label>
        <input type="number" step="0.01" name="luas" value="<?php echo $row['luas']; ?>" required>

        <label>Jumlah Penduduk</label>
        <input type="number" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>" required>

        <div class="button-container">
            <a href="index.php" class="btn btn-back">← Kembali</a>
            <input type="submit" name="update" value="Simpan Perubahan" class="btn btn-save">
        </div>
    </form>
</div>

<?php
if (isset($_POST['update'])) {
    $kecamatan = $_POST['kecamatan'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $luas = $_POST['luas'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    $conn->query("UPDATE data_kecamatan SET 
        kecamatan='$kecamatan',
        longitude='$longitude',
        latitude='$latitude',
        luas='$luas',
        jumlah_penduduk='$jumlah_penduduk'
        WHERE id=$id");

    echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
}
$conn->close();
?>
</body>
</html>
