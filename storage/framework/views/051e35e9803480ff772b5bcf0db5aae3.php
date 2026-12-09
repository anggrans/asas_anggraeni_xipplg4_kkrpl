<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal PPLG - SMKN 4 Tasikmalaya</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
    body { background: #f8fafc; color: #0f172a; }
    .sidebar { width: 240px; background: #ffffff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: space-between; padding: 24px 16px; position: fixed; top: 0; left: 0; height: 100vh; z-index: 10; }
    .brand { display: flex; align-items: center; gap: 12px; padding: 0 8px 20px; }
    .brand img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    .brand h2 { font-size: 16px; font-weight: 700; color: #0f172a; }
    .brand p { font-size: 10px; color: #64748b; font-weight: 600; }
    .menu-label { font-size: 10px; font-weight: 700; color: #94a3b8; letter-spacing: 0.8px; padding: 16px 12px 10px; text-transform: uppercase; }
    .nav-list { display: flex; flex-direction: column; gap: 4px; }
    .nav-btn { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 8px; color: #475569; font-size: 13px; font-weight: 500; text-decoration: none; }
    .nav-btn:hover { background: #f1f5f9; color: #0f172a; }
    .nav-btn.active { background: #eff6ff; color: #1d63b8; font-weight: 600; }
    .btn-login { display: block; text-align: center; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0; color: #1d63b8; font-size: 12px; font-weight: 600; text-decoration: none; margin-bottom: 12px; }
    .btn-login:hover { background: #eff6ff; }
    .sidebar-footer { padding: 4px 12px; font-size: 11px; color: #94a3b8; }

    .main-wrapper { margin-left: 240px; width: calc(100% - 240px); min-height: 100vh; }
    .topbar { height: 64px; padding: 0 48px; display: flex; align-items: center; justify-content: space-between; font-size: 12px; border-bottom: 1px solid #f1f5f9; background: #ffffff; }
    .breadcrumb { color: #94a3b8; }
    .breadcrumb strong { color: #0f172a; }
    .school-badge { color: #1d63b8; font-weight: 700; }
    main { padding: 32px 48px; max-width: 1520px; width: 100%; margin: 0 auto; }
    .page-section { display: none; }
    .page-section.active { display: block; }
    .page-title { font-size: 24px; font-weight: 700; margin-bottom: 6px; }
    .page-desc { font-size: 13px; color: #64748b; }
    .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 20px; }

    .dash-banner { background: #e0effe; border-radius: 16px; padding: 28px 32px; margin: 20px 0 28px; display: flex; align-items: center; justify-content: space-between; }
    .dash-school { font-size: 11px; font-weight: 700; color: #1d63b8; letter-spacing: 0.6px; margin-bottom: 6px; }
    .dash-title { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
    .dash-sub { font-size: 13px; color: #475569; }
    .dash-logo-box { width: 96px; height: 96px; background: #ffffff; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 46px; font-weight: 900; color: #0d9488; box-shadow: 0 4px 12px rgba(29,99,184,0.08); }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-top: 16px; }
    .lab-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; min-height: 115px; display: flex; flex-direction: column; justify-content: space-between; }
    .lab-top { display: flex; justify-content: space-between; }

    .card-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; margin-top: 20px; }
    .card-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
    .search-box { padding: 9px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 12px; background: #f8fafc; width: 240px; }
    .guru-list { display: flex; flex-direction: column; gap: 12px; }
    .guru-card { display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 12px; }
    .guru-left { display: flex; align-items: center; gap: 14px; }
    .guru-photo { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; }
    .guru-badge { background: #eff6ff; color: #1d63b8; padding: 6px 12px; border-radius: 99px; font-size: 11px; font-weight: 600; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #334155; }
    .form-control { width: 100%; padding: 10px 14px; font-size: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; }
    .form-footer { border-top: 1px solid #f1f5f9; padding-top: 18px; margin-top: 24px; display: flex; justify-content: space-between; align-items: center; }
    .btn-primary { padding: 10px 20px; font-size: 12px; font-weight: 600; color: #ffffff; background: #1d63b8; border: none; border-radius: 10px; cursor: pointer; text-decoration: none; }
    .btn-secondary { padding: 10px 20px; font-size: 12px; font-weight: 600; color: #475569; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; }

    .about-grid { display: grid; grid-template-columns: 280px 1fr; gap: 24px; margin-top: 20px; }
    .profile-card, .info-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; }
    .profile-card { text-align: center; }
    .profile-card img { width: 96px; height: 96px; border-radius: 50%; object-fit: cover; margin-bottom: 12px; }
    .profile-badge { display: inline-block; background: #eff6ff; color: #1d63b8; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 99px; margin-top: 6px; }
    .contact-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; background: #f8fafc; border-radius: 10px; text-decoration: none; color: #0f172a; font-size: 13px; margin-top: 10px; }
  </style>
</head>
<body>
  <aside class="sidebar">
    <div>
      <div class="brand">
        <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo">
        <div>
          <h2>PPLG</h2>
          <p>SMKN 4 TASIKMALAYA</p>
        </div>
      </div>
      <div class="menu-label">Portal Jurusan</div>
      <nav class="nav-list">
        <a href="<?php echo e(route('home')); ?>" class="nav-btn <?php echo e(($tab ?? 'dashboard') == 'dashboard' ? 'active' : ''); ?>">Dashboard</a>
        <a href="<?php echo e(route('data.guru')); ?>" class="nav-btn <?php echo e(($tab ?? '') == 'guru' ? 'active' : ''); ?>">Data Guru</a>
        <a href="<?php echo e(route('guru.tambah')); ?>" class="nav-btn <?php echo e(($tab ?? '') == 'tambah' ? 'active' : ''); ?>">+ Tambah Guru</a>
        <a href="<?php echo e(route('tentang')); ?>" class="nav-btn <?php echo e(($tab ?? '') == 'about' ? 'active' : ''); ?>">Tentang Aplikasi</a>
      </nav>
    </div>
    <div>
      <a href="<?php echo e(route('login')); ?>" class="btn-login">Login Admin</a>
      <div class="sidebar-footer">Portal Jurusan PPLG</div>
    </div>
  </aside>

  <div class="main-wrapper">
    <header class="topbar">
      <div class="breadcrumb">Portal PPLG / <strong><?php echo e(ucfirst($tab ?? 'Dashboard')); ?></strong></div>
      <div class="school-badge">SMKN 4 Tasikmalaya</div>
    </header>

    <main>
      <?php if(session('success')): ?>
        <div class="alert-success"><?php echo e(session('success')); ?></div>
      <?php endif; ?>

      <!-- 1. DASHBOARD -->
      <section class="page-section <?php echo e(($tab ?? 'dashboard') == 'dashboard' ? 'active' : ''); ?>">
        <h1 class="page-title">Dashboard</h1>
        <div class="dash-banner">
          <div>
            <div class="dash-school">SMKN 4 TASIKMALAYA</div>
            <h2 class="dash-title">Jurusan PPLG</h2>
            <p class="dash-sub">Selamat datang di halaman informasi Pengembangan Perangkat Lunak dan Gim.</p>
          </div>
          <div class="dash-logo-box">P</div>
        </div>
        <h3 style="font-size: 16px;">Fasilitas &amp; Laboratorium</h3>
        <div class="grid-3">
          <div class="lab-card"><div class="lab-top"><span style="font-size:11px;color:#94a3b8;font-weight:700;">01</span><span style="font-size:32px;">💻</span></div><h4>Lab Pemrograman Web</h4></div>
          <div class="lab-card"><div class="lab-top"><span style="font-size:11px;color:#94a3b8;font-weight:700;">02</span><span style="font-size:32px;">🎮</span></div><h4>Studio Game &amp; VR</h4></div>
          <div class="lab-card"><div class="lab-top"><span style="font-size:11px;color:#94a3b8;font-weight:700;">03</span><span style="font-size:32px;">🗄️</span></div><h4>Lab Basis Data</h4></div>
        </div>
      </section>

      <!-- 2. DATA GURU -->
      <section class="page-section <?php echo e(($tab ?? '') == 'guru' ? 'active' : ''); ?>">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <h1 class="page-title">Data Guru</h1>
          <a href="<?php echo e(route('guru.tambah')); ?>" class="btn-primary">+ Tambah Guru</a>
        </div>
        <div class="card-box">
          <div class="card-top">
            <div><h3>Daftar Guru PPLG</h3><p style="font-size:12px;color:#64748b;"><?php echo e($gurus->count()); ?> guru</p></div>
            <input type="text" id="cariPengunjung" onkeyup="filterList('cariPengunjung', '.item-p')" placeholder="Cari guru..." class="search-box">
          </div>
          <div class="guru-list">
            <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="guru-card item-p">
                    <div class="guru-left">
                      <img src="<?php echo e(asset('images/' . ($guru->foto ?? 'guru' . (($i % 3) + 1) . '.jpg'))); ?>" class="guru-photo">
                      <div><h4><?php echo e($guru->nama); ?></h4><p style="font-size:12px;color:#64748b;">NIP: <?php echo e($guru->nip ?: '-'); ?></p></div>
                    </div>
                    <span class="guru-badge"><?php echo e($guru->bidang_keahlian ?? $guru->mapel ?? 'PPLG'); ?></span>
                    </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                </div>
                </section>
                
                <!-- 3. TAMBAH DATA GURU PENGUNJUNG -->
                <section class="page-section <?php echo e(($tab ?? '') == 'tambah' ? 'active' : ''); ?>">
                    <h1 class="page-title">Tambah Data Guru</h1>
                    <p class="page-desc">Lengkapi informasi berikut untuk menambahkan guru ke daftar Guru PPLG.</p>
                
                    <div class="card-box">
                        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Informasi guru</h3>
                        <p style="font-size: 12px; color: #64748b; margin-bottom: 24px;">Isi data guru dengan lengkap dan benar.</p>
                
                        <form action="<?php echo e(route('guru.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                
                            <div class="form-grid">
                                <div>
                                    <label class="form-label">Nama lengkap dan gelar <span style="color: #ef4444;">*</span></label>
                                    <input type="text" name="nama" required placeholder="Masukkan nama lengkap dan gelar"
                                        class="form-control">
                                </div>
                
                                <div>
                                    <label class="form-label">NIP</label>
                                    <input type="text" name="nip" placeholder="Masukkan NIP (opsional)" class="form-control">
                                </div>
                            </div>
                
                            <div style="margin-bottom: 20px;">
                                <label class="form-label">Bidang keahlian <span style="color: #ef4444;">*</span></label>
                                <input type="text" name="bidang_keahlian" required placeholder="Contoh: Pemrograman Web"
                                    class="form-control">
                            </div>
                
                            <div class="form-footer">
                                <span style="font-size: 11px; color: #94a3b8;">* Wajib diisi</span>
                                <div style="display: flex; gap: 10px;">
                                    <a href="<?php echo e(route('data.guru')); ?>" class="btn-secondary">Batal</a>
                                    <button type="submit" class="btn-primary">Simpan Guru</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>
                
                <!-- 4. TENTANG APLIKASI -->
                <section class="page-section <?php echo e(($tab ?? '') == 'about' ? 'active' : ''); ?>">
                    <h1 class="page-title">Tentang Aplikasi</h1>
                    <p class="page-desc">Profil pengembang dan informasi pembuatan portal web.</p>
                
                    <div class="about-grid">
                        <div class="profile-card">
                            <img src="<?php echo e(asset('images/profil.jpg')); ?>" alt="Anggraeni Nur Sapitri">
                            <h3 style="font-size: 16px; font-weight: 700;">Anggraeni Nur Sapitri</h3>
                            <span class="profile-badge">XI PPLG 4</span>
                        </div>
                
                        <div style="display: flex; flex-direction: column; gap: 16px;">
                            <div class="info-box">
                                <h3 style="font-size: 15px; margin-bottom: 8px;">Tentang portal</h3>
                                <p style="font-size: 13px; color: #475569; line-height: 1.6;">
                                    Aplikasi web ini dikembangkan sebagai Tugas Akhir Semester (ASAS) untuk Jurusan PPLG SMKN 4
                                    Tasikmalaya, yang dirancang untuk menyajikan informasi lengkap seputar jurusan dan data pengajar.
                                </p>
                            </div>
                
                            <div class="info-box">
                                <h3 style="font-size: 15px; margin-bottom: 8px;">Kontak</h3>
                                <a href="mailto:anggraeninursapitri@gmail.com" class="contact-item">
                                    <span>📧</span>
                                    <div><small
                                            style="display: block; font-size: 10px; color: #64748b;">Email</small>anggraeninursapitri@gmail.com
                                    </div>
                                </a>
                                <a href="https://instagram.com" target="_blank" class="contact-item">
                                    <span>📷</span>
                                    <div><small style="display: block; font-size: 10px; color: #64748b;">Instagram</small>@anggraenins
                                    </div>
                                </a>
                                <a href="https://github.com" target="_blank" class="contact-item">
                                    <span>💻</span>
                                    <div><small style="display: block; font-size: 10px; color: #64748b;">GitHub</small>anggrans</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
                </main>
                </div>
                
                <script>
                    function filterList(inputId, selector) {
                        const q = document.getElementById(inputId).value.toLowerCase();
                        document.querySelectorAll(selector).forEach(el => {
                            el.style.display = el.innerText.toLowerCase().includes(q) ? 'flex' : 'none';
                        });
                    }
                </script>
                </body>
                
                </html><?php /**PATH C:\laragon\www\anggraeni1-laravel13\resources\views/portofolio/index.blade.php ENDPATH**/ ?>