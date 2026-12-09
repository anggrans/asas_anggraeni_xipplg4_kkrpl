<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, Arial, sans-serif; }
        html { scroll-behavior: smooth; }
        body { color: #1e293b; background-color: #ffffff; line-height: 1.6; }
        .container { max-width: 1140px; margin: 0 auto; padding: 0 20px; }

        /* Navbar */
        .navbar { background: #0f172a; color: white; padding: 14px 0; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.15); }
        .nav-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-weight: 700; font-size: 18px; }
        .brand img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; background: white; padding: 2px; }
        .nav-links { display: flex; align-items: center; gap: 22px; list-style: none; }
        .nav-links a { color: #cbd5e1; text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: white; }
        .btn-login { background: #0d6efd; color: white !important; padding: 8px 20px; border-radius: 50px; font-weight: 600 !important; }
        .btn-login:hover { background: #0b5ed7; }

        /* Hero Section */
        .hero { background: linear-gradient(135deg, #0d6efd 0%, #0a2540 100%); color: white; padding: 80px 0; }
        .hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 40px; align-items: center; }
        .badge-pk { display: inline-block; background: #facc15; color: #0f172a; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 50px; margin-bottom: 16px; }
        .hero h1 { font-size: 40px; line-height: 1.2; margin-bottom: 16px; }
        .hero p { font-size: 16px; color: #e2e8f0; margin-bottom: 28px; }
        .hero-buttons { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-hero-primary { background: white; color: #0d6efd; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 15px; }
        .btn-hero-outline { border: 2px solid rgba(255,255,255,0.7); color: white; padding: 10px 24px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 15px; }
        .btn-hero-outline:hover { background: rgba(255,255,255,0.1); }
        .hero-img-box { text-align: center; }
        .hero-img-box img { width: 100%; max-width: 320px; border-radius: 20px; border: 4px solid white; box-shadow: 0 15px 35px rgba(0,0,0,0.25); }

        /* Sections */
        .section { padding: 70px 0; }
        .bg-light { background-color: #f8fafc; }
        .section-header { text-align: center; margin-bottom: 48px; }
        .section-header h2 { font-size: 28px; margin-bottom: 8px; color: #0f172a; }
        .section-header p { color: #64748b; font-size: 15px; }

        /* Grid Cards */
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .card { background: white; border-radius: 16px; padding: 28px 24px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; transition: transform 0.25s, box-shadow 0.25s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
        .icon-box { width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; }
        .bg-blue { background: #dbeafe; color: #1d4ed8; }
        .bg-green { background: #dcfce7; color: #15803d; }
        .bg-red { background: #fee2e2; color: #b91c1c; }
        .card h3 { font-size: 18px; margin-bottom: 10px; color: #0f172a; }
        .card p { font-size: 14px; color: #64748b; }

        /* Guru Card */
        .guru-img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; margin-bottom: 14px; border: 3px solid #e2e8f0; }
        .nip-text { font-size: 12px; color: #64748b; margin-bottom: 12px; }
        .badge-bidang { display: inline-block; background: #eff6ff; color: #1d4ed8; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 50px; }

        /* Profil Pembuat */
        .creator-card {
            max-width: 760px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .creator-img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #0d6efd;
            flex-shrink: 0;
        }
        .creator-info h3 {
            font-size: 22px;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .creator-role {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .creator-info p {
            font-size: 14px;
            color: #475569;
            margin-bottom: 14px;
        }
        .creator-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 13px;
            color: #64748b;
        }
        .creator-meta span strong {
            color: #1e293b;
        }

        /* Footer */
        .footer { background: #0f172a; color: white; text-align: center; padding: 32px 20px; }
        .footer p { font-size: 13px; color: #94a3b8; margin-top: 6px; }

        @media (max-width: 768px) {
            .hero-grid, .grid-3 { grid-template-columns: 1fr; }
            .hero h1 { font-size: 30px; }
            .hero { text-align: center; padding: 50px 0; }
            .hero-buttons { justify-content: center; }
            .creator-card { flex-direction: column; text-align: center; padding: 28px 20px; }
            .creator-meta { justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="<?php echo e(url('/')); ?>" class="brand">
                <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo SMKN 4">
                <span>PPLG SMKN 4 TSM</span>
            </a>
            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#kompetensi">Kompetensi</a></li>
                <li><a href="#guru">Daftar Guru</a></li>
                <li><a href="#pembuat">Profil Pembuat</a></li>
                <li><a href="<?php echo e(route('login')); ?>" class="btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero">
        <div class="container hero-grid">
            <div>
                <span class="badge-pk">SMK Pusat Keunggulan</span>
                <h1>Pengembangan Perangkat Lunak dan Gim</h1>
                <p>Mencetak programmer muda, game developer, dan talenta digital kreatif dari SMKN 4 Tasikmalaya yang siap bersaing di dunia industri.</p>
                <div class="hero-buttons">
                    <a href="#kompetensi" class="btn-hero-primary">Pelajari Jurusan</a>
                    <a href="<?php echo e(route('login')); ?>" class="btn-hero-outline">Portal Login</a>
                </div>
            </div>
            <div class="hero-img-box">
                <img src="<?php echo e(asset('images/profil.jpg')); ?>" alt="Profil PPLG SMKN 4 Tasikmalaya">
            </div>
        </div>
    </section>

    <!-- Kompetensi Keahlian -->
    <section id="kompetensi" class="section bg-light">
        <div class="container">
            <div class="section-header">
                <h2>Kompetensi Keahlian</h2>
                <p>Fokus pembelajaran berbasis praktik industri di jurusan PPLG SMKN 4 Tasikmalaya.</p>
            </div>
            <div class="grid-3">
                <div class="card">
                    <div class="icon-box bg-blue">&lt;/&gt;</div>
                    <h3>Web Development</h3>
                    <p>Membangun aplikasi web modern dan dinamis menggunakan HTML, CSS, JavaScript, dan framework Laravel.</p>
                </div>
                <div class="card">
                    <div class="icon-box bg-green">&#9742;</div>
                    <h3>Mobile Apps</h3>
                    <p>Pengembangan aplikasi Android dan iOS menggunakan Kotlin, Java, maupun Flutter.</p>
                </div>
                <div class="card">
                    <div class="icon-box bg-red">&#9816;</div>
                    <h3>Game Development</h3>
                    <p>Merancang aset 2D/3D, logika permainan, dan mekanik gim menggunakan Unity atau Godot.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Guru -->
    <section id="guru" class="section">
        <div class="container">
            <div class="section-header">
                <h2>Tenaga Pendidik PPLG</h2>
                <p>Guru produktif yang membimbing siswa menjadi talenta digital profesional.</p>
            </div>
            <div class="grid-3">
                <?php $__empty_1 = true; $__currentLoopData = $gurus ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card">
                        <img src="<?php echo e(asset('images/guru' . (($index % 3) + 1) . '.jpg')); ?>" alt="<?php echo e($guru->nama); ?>" class="guru-img">
                        <h3><?php echo e($guru->nama); ?></h3>
                        <div class="nip-text">NIP: <?php echo e($guru->nip ?? '-'); ?></div>
                        <span class="badge-bidang"><?php echo e($guru->bidang); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="card">
                        <img src="<?php echo e(asset('images/guru1.jpg')); ?>" alt="Guru 1" class="guru-img">
                        <h3>Guru Produktif 1</h3>
                        <div class="nip-text">NIP: -</div>
                        <span class="badge-bidang">Pemrograman Web & Perangkat Bergerak</span>
                    </div>
                    <div class="card">
                        <img src="<?php echo e(asset('images/guru2.jpg')); ?>" alt="Guru 2" class="guru-img">
                        <h3>Guru Produktif 2</h3>
                        <div class="nip-text">NIP: -</div>
                        <span class="badge-bidang">Basis Data & Pemodelan Perangkat Lunak</span>
                    </div>
                    <div class="card">
                        <img src="<?php echo e(asset('images/guru3.jpg')); ?>" alt="Guru 3" class="guru-img">
                        <h3>Guru Produktif 3</h3>
                        <div class="nip-text">NIP: -</div>
                        <span class="badge-bidang">Pengembangan Gim</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Profil Pembuat -->
    <section id="pembuat" class="section bg-light">
        <div class="container">
            <div class="section-header">
                <h2>Profil Pembuat Website</h2>
                <p>Informasi pengembang aplikasi web profil jurusan PPLG SMKN 4 Tasikmalaya.</p>
            </div>
            <div class="creator-card">
                <img src="<?php echo e(asset('images/profil.jpg')); ?>" alt="Foto Pembuat" class="creator-img">
                <div class="creator-info">
                    <h3>Anggraeni</h3>
                    <span class="creator-role">Web Developer &bull; Siswa PPLG</span>
                    <p>
                        Website ini dirancang dan dibangun menggunakan framework Laravel untuk menyajikan informasi profil kompetensi keahlian serta data tenaga pendidik jurusan PPLG SMKN 4 Tasikmalaya.
                    </p>
                    <div class="creator-meta">
                        <span><strong>Sekolah:</strong> SMKN 4 Tasikmalaya</span>
                        <span><strong>Jurusan:</strong> PPLG</span>
                        <span><strong>Teknologi:</strong> Laravel &bull; MySQL &bull; HTML/CSS</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <strong>Jurusan PPLG - SMKN 4 Tasikmalaya</strong>
            <p>Jl. Depok, Sukamenak, Kec. Purbaratu, Kota Tasikmalaya, Jawa Barat 46196</p>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\anggraeni1-laravel13\resources\views/welcome.blade.php ENDPATH**/ ?>