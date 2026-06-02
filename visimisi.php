<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi & Misi - HIMA HEI</title>
    <style>
        /* Variabel Warna */
        :root {
            --primary: #0f172a; 
            --accent: #10b981; 
            --bg: #f8fafc;
            --text: #334155;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background-color: var(--bg); color: var(--text); line-height: 1.6; }
        
        .container { max-width: 900px; margin: 40px auto; padding: 20px; }
        
        /* Tombol Kembali */
        .kembali { display: inline-block; margin: 20px; text-decoration: none; color: var(--primary); font-weight: 600; }
        .kembali:hover { color: var(--accent); }

        /* Kotak Visi */
        .visi-box { 
            text-align: center; 
            background: white; 
            padding: 50px 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.04); 
            margin-bottom: 50px; 
            border-top: 5px solid var(--accent); 
        }
        .visi-box h2 { color: var(--primary); margin-bottom: 20px; font-size: 2.2rem; }
        .visi-box p { font-size: 1.3rem; font-weight: 500; color: var(--text); max-width: 700px; margin: 0 auto; }

        /* Kotak Misi */
        .misi-section h2 { color: var(--primary); text-align: center; margin-bottom: 30px; font-size: 2.2rem; }
        .misi-list { display: grid; gap: 20px; counter-reset: angka-misi; }
        
        .misi-item { 
            background: white; 
            padding: 25px 25px 25px 70px; 
            border-radius: 8px; 
            position: relative; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
        }
        
        /* Penomoran Otomatis pada Misi */
        .misi-item::before { 
            content: counter(angka-misi); 
            counter-increment: angka-misi; 
            position: absolute; 
            left: 20px; 
            top: 25px; 
            background: var(--accent); 
            color: white; 
            width: 30px; 
            height: 30px; 
            border-radius: 50%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            font-weight: bold; 
        }
    </style>
</head>
<body>

    <a href="index.php" class="kembali">&larr; Kembali ke Beranda</a>

    <div class="container">
        
        <div class="visi-box">
            <h2>Visi</h2>
            <p>"Menjadi wadah organisasi mahasiswa yang unggul, berintegritas, dan progresif dalam mengembangkan keilmuan Hukum Ekonomi Islam di tingkat nasional."</p>
        </div>

        <div class="misi-section">
            <h2>Misi</h2>
            <div class="misi-list">
                <div class="misi-item">
                    Meningkatkan kualitas akademik dan intelektual mahasiswa melalui kajian, diskusi, dan seminar seputar Hukum Ekonomi Islam.
                </div>
                <div class="misi-item">
                    Membangun karakter mahasiswa yang berakhlaqul karimah dan berpedoman pada nilai-nilai syariah.
                </div>
                <div class="misi-item">
                    Menjalin kerja sama dan kemitraan strategis dengan berbagai lembaga, baik di dalam maupun di luar kampus.
                </div>
                <div class="misi-item">
                    Mengoptimalkan peran mahasiswa dalam pengabdian kepada masyarakat terkait penerapan literasi ekonomi syariah.
                </div>
            </div>
        </div>

    </div>

</body>
</html>