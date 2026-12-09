<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #0a2540;
            color: white;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .sidebar-header img {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: white;
            padding: 3px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .sidebar-header h3 {
            font-size: 16px;
            margin-bottom: 2px;
        }

        .sidebar-header p {
            font-size: 12px;
            color: #94a3b8;
        }

        .nav-link {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 11px 14px;
            border-radius: 8px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #0d6efd;
            color: white;
        }

        .logout-box {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .btn-logout {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 1px solid #ef4444;
            color: #fca5a5;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
        }

        .main-content {
            flex: 1;
            padding: 28px;
            overflow-x: auto;
        }

        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .topbar h2 {
            font-size: 20px;
        }

        .topbar p {
            font-size: 13px;
            color: #64748b;
        }

        .btn {
            padding: 9px 16px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #0d6efd;
            color: white;
        }

        .btn-primary:hover {
            background: #0b5ed7;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
            padding: 6px 12px;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            padding: 6px 12px;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
        }

        .badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 16px;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 440px;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #475569;
        }

        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Logo">
            <h3>Admin PPLG</h3>
            <p>SMKN 4 Tasikmalaya</p>
        </div>
        <a href="<?php echo e(route('dashboard')); ?>" class="nav-link active">Data Guru</a>
        <a href="<?php echo e(url('/')); ?>" target="_blank" class="nav-link">Lihat Web Pengunjung</a>
        <div class="logout-box">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div>
                <h2>Manajemen Data Guru PPLG</h2>
                <p>Kelola daftar tenaga pendidik jurusan PPLG SMKN 4 Tasikmalaya</p>
            </div>
            <button class="btn btn-primary" onclick="openModal('modalTambah')">+ Tambah Guru</button>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($error); ?></div> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Lengkap</th>
                        <th>NIP</th>
                        <th>Bidang Keahlian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $gurus ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><img src="<?php echo e(asset('images/guru' . (($index % 3) + 1) . '.jpg')); ?>" alt="Foto"
                                    class="avatar"></td>
                            <td><strong><?php echo e($guru->nama); ?></strong></td>
                            <td><?php echo e($guru->nip ?? '-'); ?></td>
                            <td><span class="badge"><?php echo e($guru->bidang); ?></span></td>
                            <td>
                                <button class="btn btn-warning"
                                    onclick="openModal('modalEdit<?php echo e($guru->id); ?>')">Edit</button>
                                <form action="<?php echo e(route('guru.destroy', $guru->id)); ?>" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Hapus data guru ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal" id="modalEdit<?php echo e($guru->id); ?>">
                            <div class="modal-box">
                                <div class="modal-header">
                                    <h3>Edit Data Guru</h3>
                                    <button class="btn btn-secondary"
                                        onclick="closeModal('modalEdit<?php echo e($guru->id); ?>')">X</button>
                                </div>
                                <form action="<?php echo e(route('guru.update', $guru->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="form-group">
                                        <label>Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" value="<?php echo e($guru->nama); ?>"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label>NIP</label>
                                        <input type="text" name="nip" class="form-control" value="<?php echo e($guru->nip); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Bidang Keahlian</label>
                                        <input type="text" name="bidang" class="form-control" value="<?php echo e($guru->bidang); ?>"
                                            required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            onclick="closeModal('modalEdit<?php echo e($guru->id); ?>')">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 24px; color: #64748b;">Belum ada data guru.
                                Klik "+ Tambah Guru" untuk mengisi data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal" id="modalTambah">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Tambah Data Guru Baru</h3>
                <button class="btn btn-secondary" onclick="closeModal('modalTambah')">X</button>
            </div>
            <form action="<?php echo e(route('guru.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso, S.Kom"
                        required>
                </div>
                <div class="form-group">
                    <label>NIP (Opsional)</label>
                                        <input type="text" name="nip" class="form-control" placeholder="Contoh: 198501012010011001">
                                        </div>
                                        <div class="form-group">
                                            <label>Bidang Keahlian</label>
                                            <input type="text" name="bidang" class="form-control" placeholder="Contoh: Pemrograman Web" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambah')">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                                        </div>
                                        </form>
                                        </div>
                                        </div>
                                        
                                        <script>
                                            function openModal(id) {
                                                document.getElementById(id).classList.add('show');
                                            }
                                            function closeModal(id) {
                                                document.getElementById(id).classList.remove('show');
                                            }
                                        </script>
                                        </body>
                                        
                                        </html><?php /**PATH C:\laragon\www\anggraeni1-laravel13\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>