<?php
include 'koneksi.php'; // Menyambungkan ke database

$notifikasi = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);
    
    // Memasukkan data ke tabel pesan_kontak
    $query = "INSERT INTO pesan_kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    
    if (mysqli_query($koneksi, $query)) {
        $notifikasi = "<div class='alert'>Terima kasih, <strong>$nama</strong>! Pesan Anda telah terkirim.</div>";
    } else {
        $notifikasi = "<div class='alert' style='background: #fee2e2; color: #991b1b;'>Gagal mengirim pesan.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - HIMA HEI</title>
    <style>
        :root { --primary: #0f172a; --accent: #10b981; --bg: #f8fafc; --text: #334155; --border: #e2e8f0; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background-color: var(--bg); color: var(--text); line-height: 1.6; }
        .container { max-width: 1000px; margin: 50px auto; padding: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        @media (max-width: 768px) { .container { grid-template-columns: 1fr; } }
        .kontak-info h2 { color: var(--primary); font-size: 2.2rem; margin-bottom: 15px; }
        .kontak-info p { margin-bottom: 25px; color: #64748b; }
        .info-item { margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border); }
        .info-item h4 { color: var(--primary); margin-bottom: 5px; }
        .form-box { background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid var(--border); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem; }
        .btn-submit { background: var(--accent); color: white; padding: 12px 24px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; width: 100%; }
        .btn-submit:hover { background: #059669; }
        .alert { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .kembali { display: inline-block; margin: 20px; text-decoration: none; color: var(--primary); font-weight: 600; }
    </style>
</head>
<body>
    <a href="index.php" class="kembali">&larr; Kembali ke Beranda</a>
    <div class="container">
        <div class="kontak-info">
            <h2>Sapa Kami!</h2>
            <p>Punya pertanyaan seputar program studi, keanggotaan, atau ingin berkolaborasi? Jangan ragu untuk menghubungi kami.</p>
            <div class="info-item"><h4>📍 Sekretariat</h4><p>Gedung Fakultas Syariah Lantai 1</p></div>
            <div class="info-item"><h4>📧 Email</h4><p>info@hima-hei.ac.id</p></div>
            <div class="info-item"><h4>📞 WhatsApp / Telepon</h4><p>+62 812 3456 7890</p></div>
        </div>
        <div class="form-box">
            <?= $notifikasi; ?>
            <form method="POST">
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
                <div class="form-group"><label>Alamat Email</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Pesan Anda</label><textarea name="pesan" rows="5" required></textarea></div>
                <button type="submit" class="btn-submit">Kirim Pesan</button>
            </form>
        </div>
    </div>
</body>
</html>