<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Tambah Pasien | TOKO ABC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Form Tambah Pasien" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- CSS -->
    <link rel="shortcut icon" href="<?php echo e(asset('assets/images/favicon.ico')); ?>">
    <link href="<?php echo e(asset('assets/libs/select2/css/select2.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/app.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/icons.min.css')); ?>" rel="stylesheet">
</head>

<body class="loading">
    <div id="wrapper">
        <!-- Navbar -->
        <div class="navbar-custom">
            <div class="container-fluid">
                <?php echo $__env->make('dokter.layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="logo-box">
                    <a href="<?php echo e(route('dokter.dashboard')); ?>" class="logo logo-light text-center">
                        <span class="logo-sm">
                            <img src="<?php echo e(asset('assets/images/logo-sm.png')); ?>" alt="" height="22">
                        </span>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?php echo $__env->make('dokter.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Tambah Pasien</h4>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Form Tambah Pasien -->
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo e(route('dokter.pasien.store')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama')); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>NIK</label>
                                    <input type="text" name="nik" class="form-control" value="<?php echo e(old('nik')); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo e(old('tanggal_lahir')); ?>">
                                </div>

                                <div class="mb-3">
                                    <label>Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="L" <?php echo e(old('jenis_kelamin') == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                                        <option value="P" <?php echo e(old('jenis_kelamin') == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control"><?php echo e(old('alamat')); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Telepon</label>
                                    <input type="text" name="telepon" class="form-control" value="<?php echo e(old('telepon')); ?>">
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="<?php echo e(route('dokter.pasien')); ?>" class="btn btn-secondary">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            &copy; <script>document.write(new Date().getFullYear())</script> TOKO ABC
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- JS -->
    <script src="<?php echo e(asset('assets/js/vendor.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/select2/js/select2.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/app.min.js')); ?>"></script>
</body>

</html>
<?php /**PATH D:\Test\test rs delta surya\resources\views/dokter/pasien_add.blade.php ENDPATH**/ ?>