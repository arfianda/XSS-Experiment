<?php
// Menggunakan session untuk menyimpan komentar sementara (tanpa database)
session_start();
if (!isset($_SESSION['komentar'])) {
    $_SESSION['komentar'] = [];
}

// Menerima input form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['teks_komentar'])) {
    // VULNERABILITY: Input diterima dan langsung disimpan
    $_SESSION['komentar'][] = $_POST['teks_komentar'];
}

// Fitur reset untuk memudahkan eksperimen
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Eksperimen XSS - Buku Tamu</title>
</head>
<body>
    <h2>Buku Tamu (Rentan XSS)</h2>
    <form method="POST">
        <input type="text" name="teks_komentar" placeholder="Tulis pesan Anda..." required style="width: 300px;">
        <button type="submit">Kirim</button>
    </form>
    <br>
    <a href="index.php?reset=1"><button>Reset Komentar</button></a>
    <hr>
    <h3>Daftar Pesan:</h3>
    <ul>
        <?php
        foreach ($_SESSION['komentar'] as $komen) {
            // MITIGASI: Menggunakan htmlspecialchars untuk mengubah karakter khusus 
            // menjadi entitas HTML (contoh: < menjadi &lt;)
            $komentar_aman = htmlspecialchars($komen, ENT_QUOTES, 'UTF-8');
            
            // Sekarang cetak variabel yang sudah aman
            echo "<li>" . $komentar_aman . "</li>";
        }
        ?>
    </ul>
</body>
</html>