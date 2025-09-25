<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pribadi Anda | Rizma Rinjani</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header class="hero">
        <div class="hero-content">
            <h1>Halo, Saya Rizma Rinjani</h1>
            <p>Seorang mahasiswi yang bersemangat dalam kreativitas dan inovasi digital. .</p>
            <nav class="navbar">
                <a href="#keluarga">Keluarga</a>
                <a href="#pendidikan">Pendidikan</a>
                <a href="#pengalaman">Pengalaman</a>
                <a href="#galeri">Galeri</a>
            </nav>
        </div>
    </header>

    <main class="container">
        
        <section id="keluarga" class="section">
            <h2><i class="icon fas fa-users"></i> Histori Keluarga</h2>
            <div class="card">
                <h3>Asal Usul dan Latar Belakang</h3>
                <p>Saya lahir dan besar di Bandung. Keluarga saya memiliki latar belakang di bidang Pendidikan. Saya adalah anak ke - 2 dari dua bersaudara. Keluarga adalah fondasi utama yang mengajarkan saya tentang kejujuran dan ketekunan.</p>
            </div>
        </section>

        <section id="pendidikan" class="section">
            <h2><i class="icon fas fa-graduation-cap"></i> Riwayat Pendidikan</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <h4>2027 | Politeknik Manufaktur Bandung </h4>
                    <p>Jurusan: TEKNIK OTOMASI MANUFAKTUR DAN MEKATRONIKA. Fokus utama pada Informatika Industri.</p>
                </div>
                <div class="timeline-item">
                    <h4>2023 | SMAN 1 LEMBANG</h4>
                    <p>Jurusan: Kurikulum Merdeka. Tempat awal pengembangan minat saya di dunia teknologi.</p>
                </div>
            </div>
        </section>

        <section id="pengalaman" class="section">
            <h2><i class="icon fas fa-briefcase"></i> Pengalaman</h2>
            <div class="card">
                <h3>Pernah menjadi Sekretaris Ekstrakurikuler Fotografi Pholisment, mengelola administrasi dan dokumentasi kegiatan.</h3>
                <p class="period">2021-2022</p>
                <ul>
                    <li>Mengatur jadwal rapat serta membantu kelancaran program kerja.</li>
                    <li>Mendokumentasikan setiap kegiatan dengan hasil foto yang berkualitas.</li>
                </ul>
            </div>
            <div class="card">
                <h3>Fotografer & Editing Foto</h3>
                <p class="period">2019 - Sekarang </p>
                <ul>
                    <li>Memotret pemandangan dan momen tertentu dengan kamera maupun ponsel.</li>
                    <li>Mengelola akun Instagram pribadi untuk memamerkan hasil karya fotografi.</li>
                    
                </ul>
            </div>
        </section>

        <section id="galeri" class="section">
            <h2><i class="icon fas fa-images"></i> Galeri</h2>
            <div class="gallery">
                <?php
                $photos = ["keluarga.jpg", "hobby.jpg", "wisuda.jpg", "proyek.jpg" ];
                foreach ($photos as $photo) {
                    // Pastikan Anda membuat folder bernama 'img'
                    echo '<img src="img/' . $photo . '" alt="Foto ' . pathinfo($photo, PATHINFO_FILENAME) . '">';
                }
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Profil Pribadi Rizma Rinjani . Didesain untuk tugas praktik.</p>
    </footer>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>