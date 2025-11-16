<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan dan Peta</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 40px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2b44ff;
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.15);
            margin-bottom: 30px;
            font-size: 2.4em;
            font-weight: 700;
            letter-spacing: 1.2px;
        }
        
        h2 {
            text-align: center;
            color: #2b44ff;
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.15);
            margin-top: 40px;
            margin-bottom: 20px;
            font-size: 2em;
            font-weight: 700;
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
            margin-bottom: 30px;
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
        
        /* Map Section Styles */
        .map-container {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-top: 40px;
        }
        .map-container h2 {
            margin-top: 0; /* Override global h2 style */
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        #map {
            height: 500px;
            width: 100%;
            border-radius: 8px; /* Keep radius for the map corners */
        }
        </style>
        
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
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
        
        // Query ambil data
        $sql = "SELECT * FROM data_kecamatan ORDER BY id ASC";
        $result = $conn->query($sql);

        echo "<h1>Data Kecamatan Kabupaten Sleman</h1>";
        echo "<a class='button' href='input/index.html'>Input Data</a>";

        $mapData = []; // Initialize array for map data

        if ($result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>No</th>
                        <th>Kecamatan</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Luas (km²)</th>
                        <th>Jumlah Penduduk</th>
                        <th colspan='2'>Aksi</th>
                    </tr>";
            $no = 1;

            while($row = $result->fetch_assoc()) {
                // Add data for the map markers
                $mapData[] = [
                    'kecamatan' => $row['kecamatan'],
                    'latitude' => $row['latitude'],
                    'longitude' => $row['longitude']
                ];

                // Display data in the table
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row["kecamatan"]."</td>
                        <td>".$row["longitude"]."</td>
                        <td>".$row["latitude"]."</td>
                        <td align='right'>".$row["luas"]."</td>
                        <td align='right'>".$row["jumlah_penduduk"]."</td>
                        <td><a class='btn-delete' href='delete.php?id=".$row["id"]."'>Hapus</a></td>
                        <td><a class='btn-edit' href='edit/index.php?id=".$row["id"]."'>Edit</a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "Tidak ada data ditemukan.";
        }
        ?>

        <div class="map-container">

            <h2>Peta Lokasi Kecamatan</h2>

            <div id="map"></div>

        </div>

        

        <script>

            // Initialize the map

            var map = L.map('map').setView([-7.75, 110.36], 11);

        

            // Add OpenStreetMap tile layer

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                attribution: '&copy; OpenStreetMap contributors'

            }).addTo(map);

        

            // Get data from PHP

            var data = <?php echo json_encode($mapData); ?>;

        

            // Add markers to the map

            if (data) {
                data.forEach(function (item) {
                    L.marker([item.latitude, item.longitude])
                        .addTo(map)
                        .bindPopup("<b>" + item.kecamatan + "</b>");
                });
            }

        </script>

        <?php
        $conn->close();
        ?>
        </body>
        </html>