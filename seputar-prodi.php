<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seputar Program Studi - HIMA HEI</title>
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
        
        .container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        
        /* Tombol Kembali */
        .kembali { display: inline-block; margin: 20px; text-decoration: none; color: var(--primary); font-weight: 600; }
        .kembali:hover { color: var(--accent); }

        /* Header Judul */
        .header-prodi { text-align: center; margin-bottom: 40px; }
        .header-prodi h2 { color: var(--primary); font-size: 2.2rem; margin-bottom: 15px; }
        .header-prodi p { max-width: 700px; margin: 0 auto; color: #64748b; font-size: 1.1rem; }

        /* Grid Kartu Informasi */
        .grid-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
        
        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
            border-top: 4px solid var(--accent);
            transition: transform 0.3s;
        }
        .card:hover { transform: translateY(-5px); }
        .card h3 { color: var(--primary); margin-bottom: 15px; font-size: 1.3rem; display: flex; align-items: center; gap: 10px; }
        
        /* Ikon sederhana dari karakter Teks */
        .ikon { font-size: 1.5rem; }
    </style>
</head>
<body>

    <a href="index.php" class="kembali">&larr; Kembali ke Beranda</a>

    <div class="container">
        
        <div class="header-prodi">
            <h2>Hukum Ekonomi Islam (Muamalah)</h2>
            <p>Program studi yang memadukan ilmu hukum positif dan prinsip-prinsip ekonomi syariah untuk mencetak ahli hukum yang kompeten di industri keuangan dan bisnis modern.</p>
        </div>

        <div class="grid-info">
            <!-- Kartu 1 -->
            <div class="card">
                <h3><span class="ikon">🎓</span> Gelar Akademik</h3>
                <p>Lulusan program studi ini akan mendapatkan gelar <strong>Sarjana Hukum (S.H.)</strong> yang diakui secara nasional untuk terjun ke berbagai profesi hukum.</p>
            </div>

            <!-- Kartu 2 -->
            <div class="card">
                <h3><span class="ikon">📚</span> Fokus Pembelajaran</h3>
                <p>Mempelajari Fiqih Muamalah, Hukum Perikatan, Hukum Perbankan Syariah, hingga Penyelesaian Sengketa Ekonomi, baik di pengadilan maupun arbitrase.</p>
            </div>

            <!-- Kartu 3 -->
            <div class="card">
                <h3><span class="ikon">💼</span> Prospek Karier</h3>
                <p>Peluang kerja terbuka luas sebagai Hakim Pengadilan Agama, Pengacara, Dewan Pengawas Syariah (DPS), Legal Officer di Perusahaan, hingga Praktisi Perbankan Syariah.</p>
            </div>
        </div>

    </div>

</body>
</html>