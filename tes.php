<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Data Login</title>
</head>

<body>
    <h1>Pencarian Data Login</h1>
    <form action="" method="POST">
        <label for="search">Masukkan Kata Kunci:</label>
        <input type="text" id="search" name="search" required>
        <button type="submit">Cari</button>
    </form>

    <?php
    // Periksa apakah formulir telah disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Input dari pengguna
        $input = $_POST['search'];

        // Koneksi ke database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "sample";

        // Membuat koneksi
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Periksa koneksi
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        // Pisahkan input menjadi array kata kunci
        $kata_kunci_array = explode(" ", $input);

        // Bangun query SQL dinamis menggunakan LIKE untuk setiap kata
        $where_clauses = [];
        foreach ($kata_kunci_array as $kata) {
            $where_clauses[] = "akun LIKE ?";
        }

        // Gabungkan semua kondisi dengan operator OR
        $where_sql = implode(" OR ", $where_clauses);

        // Siapkan query SQL
        $sql = "SELECT * FROM login WHERE $where_sql";
        $stmt = $conn->prepare($sql);

        // Bind parameter untuk setiap kata kunci
        $params = [];
        foreach ($kata_kunci_array as $kata) {
            $params[] = "%" . $kata . "%";
        }
        $stmt->bind_param(str_repeat("s", count($params)), ...$params);

        // Eksekusi query
        $stmt->execute();
        $result = $stmt->get_result();

        // Proses hasil
        if ($result->num_rows > 0) {
            echo "<h2>Hasil Pencarian:</h2>";
            echo "<table border='1'>";
            echo "<tr><th>judul</th><th>deskripsi</th><th>gambar</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>{$row['judul']}</td><td>{$row['desk']}</td><td>{$row['gambar']}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Data tidak ditemukan.</p>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>
</body>

</html>