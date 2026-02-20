<?php
// 1. KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db   = "japan_tours";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. LOGIKA HAPUS DATA
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM bookings WHERE id = $id";
    if ($conn->query($delete_sql) === TRUE) {
        header("Location: admin.php?msg=deleted");
        exit();
    }
}

// 3. AMBIL DATA PENDAFTAR
$sql = "SELECT * FROM bookings ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Japan Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f0f2f5; padding: 40px 20px; color: #333; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        h2 { color: #1a1a1a; }
        
        .stats { margin-bottom: 20px; font-size: 14px; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a1a1a; color: #fff; text-align: left; padding: 15px; font-weight: 600; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; }
        tr:hover { background: #fafafa; }
        
        .btn-delete { color: #ff4d4d; text-decoration: none; font-size: 14px; font-weight: bold; border: 1px solid #ff4d4d; padding: 5px 10px; border-radius: 5px; transition: 0.3s; }
        .btn-delete:hover { background: #ff4d4d; color: #fff; }
        
        .badge-date { font-size: 12px; color: #888; display: block; margin-top: 5px; }
        .comment-text { font-style: italic; color: #555; font-size: 14px; }
        
        .alert { padding: 10px 15px; background: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Pendaftar Tour Japan</h2>
        <a href="index.php" style="text-decoration: none; color: #007bff; font-size: 14px;">← Lihat Website</a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert">Data pendaftar berhasil dihapus!</div>
    <?php endif; ?>

    <div class="stats">
        Total: <strong><?php echo $result->num_rows; ?></strong> orang tertarik bergabung.
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Peserta</th>
                <th>Kontak (WA)</th>
                <th>Permintaan/Komentar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><strong>" . htmlspecialchars($row['name']) . "</strong><span class='badge-date'>" . date('d M Y, H:i', strtotime($row['created_at'])) . "</span></td>";
                    echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                    echo "<td class='comment-text'>\"" . htmlspecialchars($row['comment']) . "\"</td>";
                    echo "<td><a href='admin.php?delete_id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding: 40px; color: #999;'>Belum ada data pendaftar masuk.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
<?php $conn->close(); ?>