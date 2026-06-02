<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah - HIMA HEI</title>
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
        
        /* Tata Letak Utama */
        .container { max-width: 800px; margin: 40px auto; padding: 20px; }
        h2 { color: var(--primary); font-size: 2.5rem; text-align: center; margin-bottom: 50px; font-weight: 800; }
        
        /* Desain Timeline */
        .timeline { 
            position: relative; 
            border-left: 3px solid var(--accent); 
            margin-left: 20px; 
            padding-left: 30px; 
        }
        .timeline-item { margin-bottom: 40px; position: relative; }
        
        /* Titik Bulat pada Timeline */
        .timeline-item::before {
            content: ''; 
            position: absolute; 
            left: -39px; 
            top: 5px; 
            width: 15px; 
            height: 15px;
            background: white; 
            border: 3px solid var(--accent); 
            border-radius: 50%;
        }
        
        /* Konten Timeline */
        .timeline-date { font-weight: bold; color: var(--accent); margin-bottom: 8px; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }
        .timeline-title { color: var(--primary); font-size: 1.4rem; margin-bottom: 10px; }
        .timeline-content { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        
        /* Tombol Kembali */
        .kembali { display: inline-block; margin: 20px; text-decoration: none; color: var(--primary); font-weight: 600; }
        .kembali:hover { color: var(--accent); }
    </style>
</head>
<body>

    <a href="index.php" class="kembali">&larr; Kembali ke Beranda</a>
    
    <div class="container">
        <h2>Sejarah Perjalanan HIMA HEI</h2>
        
        <div class="timeline">
            <!-- Item Sejarah 1 -->
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-date">Tahun 2010</div>
                    <h3 class="timeline-title">Gagasan Awal</h3>
                    <p>Berawal dari diskusi sekelompok mahasiswa yang peduli terhadap perkembangan ekonomi syariah, muncul gagasan untuk membentuk wadah khusus bagi mahasiswa Hukum Ekonomi Islam.</p>
                </div>
            </div>
            
            <!-- Item Sejarah 2 -->
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-date">Tahun 2012</div>
                    <h3 class="timeline-title">Pendirian Resmi</h3>
                    <p>HIMA HEI secara resmi disahkan oleh Dekanat Fakultas Syariah sebagai organisasi mahasiswa tingkat program studi yang independen dan profesional.</p>
                </div>
            </div>
            
            <!-- Item Sejarah 3 -->
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-date">Masa Kini</div>
                    <h3 class="timeline-title">Bergerak dan Berdampak</h3>
                    <p>Hingga saat ini, HIMA HEI terus aktif menyelenggarakan berbagai seminar nasional, kajian rutin, serta pengabdian masyarakat untuk membumikan nilai-nilai ekonomi Islam.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>