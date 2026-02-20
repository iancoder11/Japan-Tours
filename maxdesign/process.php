<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "japan_tours";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) { die("Koneksi Gagal"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // --- VALIDASI KEAMANAN ---
    if (empty($name) || empty($phone)) {
        echo "Nama dan Nomor Telepon wajib diisi!";
        exit;
    }

    $sql = "INSERT INTO bookings (name, phone, comment) VALUES ('$name', '$phone', '$comment')";

    if ($conn->query($sql) === TRUE) {
        echo "Success! We will contact you soon.";
    } else {
        echo "Sorry, a system error occurred.";
    }
}
$conn->close();
?>