<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../koneksi.php';
$koneksi = mysqli_connect("localhost", "root", "", "db_himahei");

// --- FITUR KELOLA ANGGOTA ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM anggota WHERE id='$id'");
    header("Location: admin.php"); exit;
}

if (isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $jabatan = htmlspecialchars($_POST['jabatan']);
    $angkatan = htmlspecialchars($_POST['angkatan']);
    
    if (!empty($_POST['id'])) {
        mysqli_query($koneksi, "UPDATE anggota SET nama='$nama', jabatan='$jabatan', angkatan='$angkatan' WHERE id='".$_POST['id']."'");
    } else {
        mysqli_query($koneksi, "INSERT INTO anggota (nama, jabatan, angkatan) VALUES ('$nama', '$jabatan', '$angkatan')");
    }
    header("Location: admin.php"); exit;
}

$edit_id = $edit_nama = $edit_jabatan = $edit_angkatan = "";
if (isset($_GET['edit'])) {
    $data_edit = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id='".$_GET['edit']."'");
    if ($row = mysqli_fetch_assoc($data_edit)) {
        $edit_id = $row['id']; $edit_nama = $row['nama']; $edit_jabatan = $row['jabatan']; $edit_angkatan = $row['angkatan'];
    }
}

// --- PENGAMBILAN DATA UNTUK TABEL ---
$query_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id DESC");
$query_pendaftar = mysqli_query($koneksi, "SELECT * FROM pendaftaran ORDER BY waktu_daftar DESC");
$query_pesan = mysqli_query($koneksi, "SELECT * FROM pesan_kontak ORDER BY waktu_kirim DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - HIMA HEI</title>
    <style>
        :root { --primary: #0f172a; --accent: #10b981; --bg: #f8fafc; --text: #334155; --border: #e2e8f0; --danger: #ef4444; --warning: #f59e0b; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background-color: var(--bg); color: var(--text); padding: 30px 20px; line-height: 1.6; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h2 { color: var(--primary); margin-bottom: 20px; border-bottom: 2px solid var(--accent); padding-bottom: 10px; font-size: 1.5rem; }
        
        .form-anggota { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; margin-bottom: 25px; align-items: end; }
        .form-anggota input { padding: 10px; border: 1px solid var(--border); border-radius: 5px; width: 100%; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; color: white; cursor: pointer; font-weight: bold; text-decoration: none; font-size: 0.9rem; }
        .btn-simpan { background: var(--accent); } .btn-edit { background: var(--warning); padding: 6px 12px; } .btn-hapus { background: var(--danger); padding: 6px 12px; }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; white-space: nowrap; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid var(--border); }
        th { background-color: var(--primary); color: white; }
    </style>
    <a href="logout.php" style="color: red; text-decoration: none; font-weight: bold; display: inline-block; margin-bottom: 20px;">➔ Keluar / Logout</a>
</head>
<body>

    <!-- 1. KELOLA ANGGOTA -->
    <div class="container">
        <h2>👥 Kelola Anggota HMP</h2>
        <form method="POST" class="form-anggota">
            <input type="hidden" name="id" value="<?= $edit_id; ?>">
            <div><label>Nama</label><input type="text" name="nama" value="<?= $edit_nama; ?>" required></div>
            <div><label>Jabatan</label><input type="text" name="jabatan" value="<?= $edit_jabatan; ?>" required></div>
            <div><label>Angkatan</label><input type="number" name="angkatan" value="<?= $edit_angkatan; ?>" required></div>
            <button type="submit" name="simpan" class="btn btn-simpan"><?= $edit_id ? 'Update' : 'Tambah'; ?></button>
        </form>
        <div class="table-responsive">
            <table>
                <tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Angkatan</th><th>Aksi</th></tr>
                <?php $no = 1; while($row = mysqli_fetch_assoc($query_anggota)) : ?>
                <tr>
                    <td><?= $no++; ?></td><td><?= $row['nama']; ?></td><td><?= $row['jabatan']; ?></td><td><?= $row['angkatan']; ?></td>
                    <td>
                        <a href="?edit=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="?hapus=<?= $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Hapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- 2. DATA PENDAFTAR -->
    <div class="container">
        <h2>📋 Data Pendaftar Baru</h2>
        <div class="table-responsive">
            <table>
                <tr><th>No</th><th>Nama</th><th>Smt/Kelas</th><th>No. HP</th><th>Email</th><th>File KTP</th><th>Waktu</th></tr>
                <?php $no = 1; while($row = mysqli_fetch_assoc($query_pendaftar)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama_lengkap']; ?></td>
                    <td><?= $row['semester']; ?> - <?= $row['kelas']; ?></td>
                    <td><?= $row['nomor_hp']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><a href="../uploads/<?= $row['file_ktp']; ?>" target="_blank">Lihat KTP</a></td>
                    <td><?= $row['waktu_daftar']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- 3. PESAN MASUK -->
    <div class="container">
        <h2>💌 Pesan Masuk (Hubungi Kami)</h2>
        <div class="table-responsive">
            <table>
                <tr><th>No</th><th>Pengirim</th><th>Email</th><th>Pesan</th><th>Waktu</th></tr>
                <?php $no = 1; while($row = mysqli_fetch_assoc($query_pesan)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td style="white-space: normal; min-width: 300px;"><?= nl2br($row['pesan']); ?></td>
                    <td><?= $row['waktu_kirim']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</body>
</html>