<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIMA Hukum Ekonomi Syariah</title>
    <style>
        /* Pengaturan Dasar */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { line-height: 1.6; color: #333; }

        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; background: #004d40; padding: 15px 40px; color: white; }
        .navbar .logo { font-size: 1.5rem; font-weight: bold; letter-spacing: 1px; }
        .nav-links { list-style: none; display: flex; align-items: center; }
        .nav-links li { margin: 0 15px; position: relative; }
        .nav-links a { color: white; text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
        .nav-links a:hover { color: #80cbc4; }

        /* Dropdown Menu */
        .dropdown-content { 
            display: none; position: absolute; background-color: #ffffff; 
            min-width: 220px; box-shadow: 0px 8px 16px rgba(0,0,0,0.2); 
            z-index: 1; border-radius: 4px; top: 100%; left: 0; overflow: hidden;
        }
        .dropdown-content a { color: #333; padding: 12px 16px; display: block; border-bottom: 1px solid #eee; }
        .dropdown-content a:hover { background-color: #e0f2f1; color: #004d40; }
        .dropdown:hover .dropdown-content { display: block; }

        /* Tombol Pendaftaran */
        .btn-daftar { background: #ffca28; color: #004d40 !important; padding: 8px 20px; border-radius: 5px; font-weight: bold; }
        .btn-daftar:hover { background: #ffd54f; }

       /* Hero Section */
.hero { 
    /* Ganti 'foto-asli.jpg' dengan lokasi/nama file foto Anda */
    background: linear-gradient(rgba(2, 48, 32, 0.75), rgba(2, 48, 32, 0.75)), 
                url('aset/foto1.jpeg') no-repeat center center/cover; 
    height: 85vh; 
    display: flex; 
    flex-direction: column; 
    justify-content: center; 
    align-items: center; 
    color: white; 
    text-align: center; 
    padding: 0 20px; 
}
.hero h1 { font-size: 3rem; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 2px; }
.hero p { font-size: 1.2rem; margin-bottom: 30px; max-width: 800px; }
.btn-hero { padding: 12px 30px; background: #ffca28; color: #004d40; text-decoration: none; font-weight: bold; border-radius: 5px; font-size: 1.1rem; transition: 0.3s; }
.btn-hero:hover { background: #ffd54f; }
        /* Footer / Hubungi Kami */
        .footer { background: #212121; color: #ddd; text-align: center; padding: 40px 20px; }
        .footer h3 { color: white; margin-bottom: 15px; font-size: 1.5rem; }
        .footer p { margin: 8px 0; }
        .copyright { margin-top: 20px; padding-top: 20px; border-top: 1px solid #444; font-size: 0.9rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">HIMA HEI</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li class="dropdown">
                <a href="#tentang">Tentang </a>
                <div class="dropdown-content">
                    <a href="sejarah.php">Sejarah</a>
                    <a href="visimisi.php">Visi Misi</a>
                    <a href="seputar-prodi.php">Seputar Program Studi</a>
                </div>
            </li>
            <li><a href="hubungi-kami.php">Hubungi Kami</a></li>
            <li><a href="pendaftaran.php" class="btn-daftar">Pendaftaran</a></li>
        </ul>
    </nav>

    <section class="hero" id="home">
        <h1>Himpunan Mahasiswa<br>Hukum Ekonomi Syariah</h1>
        <p>Wadah aspirasi, inovasi, dan pergerakan mahasiswa Hukum Ekonomi Islam untuk mewujudkan generasi yang berintegritas, progresif, dan profesional.</p>
        <a href="pendaftaran.php" class="btn-hero">Mari Bergabung</a>
    </section>

    <footer class="footer" id="hubungi">
        <h3>Hubungi Kami</h3>
        <p>📧 Email: info@hima-hei.ac.id</p>
        <p>📞 Telepon/WA: +62 812 3456 7890</p>
        <p>📍 Alamat: Sekretariat HIMA HES, Gedung Fakultas Syariah Lantai 1</p>
        
        <div class="copyright">
            &copy; 2026 Himpunan Mahasiswa Hukum Ekonomi Syariah. All rights reserved.
        </div>
    </footer>

</body>
</html>