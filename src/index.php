
<?php
$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

try {
    $koneksi = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db",
        $user,
        $pass
    );

    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $koneksi->exec("
        CREATE TABLE IF NOT EXISTS buku (
            id SERIAL PRIMARY KEY,
            judul VARCHAR(150) NOT NULL,
            penulis VARCHAR(100) NOT NULL,
            kategori VARCHAR(100) NOT NULL
        )
    ");

    $pesan = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $judul = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $kategori = $_POST['kategori'];

        $sql = "INSERT INTO buku (judul, penulis, kategori)
                VALUES (:judul, :penulis, :kategori)";

        $stmt = $koneksi->prepare($sql);

        $stmt->execute([
            'judul' => $judul,
            'penulis' => $penulis,
            'kategori' => $kategori
        ]);

        $pesan = "Data buku berhasil disimpan!";
    }

    $data = $koneksi->query(
        "SELECT * FROM buku ORDER BY id DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data Buku</title>
</head>
<body>

    <h2>Input Data Buku</h2>

    <form method="POST">
        <input type="text" name="judul" placeholder="Masukkan judul buku" required>

        <input type="text" name="penulis" placeholder="Masukkan nama penulis" required>

        <input type="text" name="kategori" placeholder="Masukkan kategori buku" required>

        <button type="submit">Simpan</button>
    </form>

    <p><?= htmlspecialchars($pesan) ?></p>

    <h3>Data Buku</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($data as $buku): ?>
            <tr>
                <td><?= $buku['id'] ?></td>
                <td><?= htmlspecialchars($buku['judul']) ?></td>
                <td><?= htmlspecialchars($buku['penulis']) ?></td>
                <td><?= htmlspecialchars($buku['kategori']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
