<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit</title>
    <style>
        /* Global Style */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f4ff, #e6f0ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Container Form */
        .form-container {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            transition: transform 0.3s;
        }

        .form-container:hover {
            transform: translateY(-5px);
        }

        h2 {
            color: #1a3dff;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.1);
        }

        /* Form Fields */
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus {
            border-color: #1a3dff;
            box-shadow: 0 0 8px rgba(26, 61, 255, 0.2);
            outline: none;
        }

        /* Submit Button */
        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background-color: #1a3dff;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #0f2acc;
            transform: translateY(-2px);
        }

        /* Informasi Error */
        #informasi {
            margin-top: 15px;
            color: #ff4d4f;
            font-weight: bold;
            text-align: center;
        }

        @media (max-width: 600px) {
            .form-container {
                padding: 30px 20px;
            }
            h2 {
                font-size: 1.6rem;
            }
            input[type="submit"] {
                font-size: 1rem;
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Form Edit</h2>

    <?php
    // Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "latihan_8";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    if (!isset($_GET['id'])) {
        echo "<p>ID tidak ditemukan di URL.</p>";
        exit;
    }

    $id = intval($_GET['id']);
    $sql = "SELECT * FROM data_kecamatan WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    ?>
        <form action="edit.php" method="post" onsubmit="return validateForm(event)">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label for="kec">Kecamatan:</label>
            <input type="text" id="kec" name="kecamatan" value="<?php echo $row['kecamatan']; ?>">

            <label for="long">Longitude:</label>
            <input type="text" id="long" name="longitude" value="<?php echo $row['longitude']; ?>">

            <label for="lat">Latitude:</label>
            <input type="text" id="lat" name="latitude" value="<?php echo $row['latitude']; ?>">

            <label for="luas">Luas:</label>
            <input type="text" id="luas" name="luas" value="<?php echo $row['luas']; ?>">

            <label for="jml_pddk">Jumlah Penduduk:</label>
            <input type="text" id="jml_pddk" name="jumlah_penduduk" value="<?php echo $row['jumlah_penduduk']; ?>">

            <input type="submit" value="Simpan">
        </form>

        <p id="informasi"></p>

        <script>
        function validateForm(event) {
            let luas = document.getElementById("luas").value;
            let text = "";
            if (isNaN(luas) || luas < 1) {
                text = "Data luas harus berupa angka dan tidak boleh negatif.";
                document.getElementById("informasi").innerHTML = text;
                event.preventDefault();
                return false;
            }
            return true;
        }
        </script>
    <?php
    } else {
        echo "<p>Data dengan ID tersebut tidak ditemukan.</p>";
    }
    $conn->close();
    ?>
</div>

</body>
</html>
