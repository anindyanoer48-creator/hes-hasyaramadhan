<?php
include 'koneksi.php'; // Menyambungkan ke database

$notifikasi = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $semester = htmlspecialchars($_POST['semester']);
    $kelas = htmlspecialchars($_POST['kelas']);
    $nohp = htmlspecialchars($_POST['nohp']);
    $alamat = htmlspecialchars($_POST['alamat']);

    // Proses Upload File KTP
    $nama_file = $_FILES['ktp']['name'];
    $tmp_file = $_FILES['ktp']['tmp_name'];
    $file_baru = time() . "_" . $nama_file; 
    
    // PENTING: Mengecek dan membuat folder otomatis jika belum ada
    $folder_upload = "uploads/";
    if (!is_dir($folder_upload)) {
        mkdir($folder_upload, 0777, true); 
    }
    
    $path = $folder_upload . $file_baru;

    // Memindahkan file dari penyimpanan sementara (tmp) ke folder uploads
    if (move_uploaded_file($tmp_file, $path)) {
        $query = "INSERT INTO pendaftaran (nama_lengkap, semester, kelas, nomor_hp, alamat_lengkap, email, file_ktp) 
                  VALUES ('$nama', '$semester', '$kelas', '$nohp', '$alamat', '$email', '$file_baru')";
        
        if (mysqli_query($koneksi, $query)) {
            $notifikasi = "<div class='alert'>Pendaftaran berhasil! Data Anda sedang kami proses.</div>";
        } else {
            $notifikasi = "<div class='alert error'>Gagal menyimpan data ke database.</div>";
        }
    } else {
        $notifikasi = "<div class='alert error'>Gagal mengunggah foto KTP. Sistem tidak dapat memindahkan file.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran HIMA HEI</title>
    <style>
        :root { --primary: #0f172a; --accent: #10b981; --bg: #f8fafc; --text: #334155; --border: #e2e8f0; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background-color: var(--bg); color: var(--text); }
        .kembali { position: absolute; top: 20px; left: 20px; text-decoration: none; color: white; background: rgba(0,0,0,0.5); padding: 8px 15px; border-radius: 5px; }
        .hero { background: linear-gradient(rgba(15,23,42,0.8), rgba(15,23,42,0.8)), url('https://via.placeholder.com/1200x400') center/cover; height: 40vh; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; }
        .form-container { max-width: 800px; margin: -50px auto 50px; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); position: relative; border-top: 5px solid var(--accent); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }
        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--primary); }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 6px; }
        .btn-submit { background: var(--accent); color: white; padding: 14px 24px; border: none; border-radius: 6px; font-weight: bold; width: 100%; margin-top: 10px; cursor: pointer; }
        .alert { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .alert.error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <a href="index.php" class="kembali">&larr; Kembali</a>
    <section class="hero">
        <h1>Formulir Pendaftaran</h1>
        <p>Lengkapi data diri Anda di bawah ini untuk bergabung.</p>
    </section>
    <div class="form-container">
        <?= $notifikasi; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
                <div class="form-group"><label>Alamat Email</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Semester</label><input type="number" name="semester" required></div>
                <div class="form-group"><label>Kelas</label><input type="text" name="kelas" required></div>
                <div class="form-group full-width"><label>Nomor HP / WA</label><input type="tel" name="nohp" required></div>
                <div class="form-group full-width"><label>Alamat Lengkap</label><textarea name="alamat" rows="3" required></textarea></div>
                <div class="form-group full-width"><label>Upload KTP (JPG/PNG)</label><input type="file" name="ktp" accept="image/*" required></div>
            </div>
            <button type="submit" class="btn-submit">Kirim Pendaftaran</button>
        </form>
    </div>
</body>
</html>