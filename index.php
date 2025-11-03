<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 40px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2b44ff; /* Biru elegan yang tetap cerah */
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.15); /* Bayangan halus, tidak terlalu terang */
            margin-bottom: 30px;
            font-size: 2.4em;
            font-weight: 700;
            letter-spacing: 1.2px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        a.button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        a.button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background-color: #f2f6ff;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background-color: #e0a800;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-delete:hover {
            background-color: #bd2130;
        }
    </style>
</head>
<body>
<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan_8";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Hapus data jika parameter delete ada
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM data_kecamatan WHERE id=$id");
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
}

// Query ambil data
$sql = "SELECT * FROM data_kecamatan ORDER BY id ASC";
$result = $conn->query($sql);

echo "<h1>Data Kecamatan Kabupaten Sleman</h1>";
echo "<a class='button' href='input/index.html'>Input Data</a>";

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>No</th>
                <th>Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas (km²)</th>
                <th>Jumlah Penduduk</th>
                <th>Aksi</th>
            </tr>";
    
    $no = 1;
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$no++."</td>
                <td>".$row["kecamatan"]."</td>
                <td>".$row["longitude"]."</td>
                <td>".$row["latitude"]."</td>
                <td align='right'>".$row["luas"]."</td>
                <td align='right'>".$row["jumlah_penduduk"]."</td>
                <td>
                    <a class='btn-edit' href='edit.php?id=".$row["id"]."'>Edit</a>
                    <a class='btn-delete' href='index.php?delete=".$row["id"]."' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data ditemukan.";
}
$conn->close();
?>
</body>
</html>
