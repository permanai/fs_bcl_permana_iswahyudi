<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Edit Armada | TOKO ABC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?php echo e(asset('assets/images/favicon.ico')); ?>">
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/app.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/icons.min.css')); ?>" rel="stylesheet">
</head>

<body class="loading">
    <div id="wrapper">
        <!-- Navbar -->
        <div class="navbar-custom">
            <div class="container-fluid">
                <?php echo $__env->make('admin.layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="logo-box">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo logo-light text-center">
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
                <?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                                <h4 class="page-title">Edit Armada</h4>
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

                    <!-- Form Edit Armada -->
                    <div class="card">
                        <div class="card-body">
                            <form action="<?php echo e(route('admin.armada.update', $armada->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>

                                <div class="mb-3">
                                    <label for="nomor_armada" class="form-label">Nomor Armada</label>
                                    <input id="nomor_armada" type="text" name="nomor_armada" class="form-control"
                                        value="<?php echo e(old('nomor_armada', $armada->nomor_armada)); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                                    <input id="jenis_kendaraan" type="text" name="jenis_kendaraan" class="form-control"
                                        value="<?php echo e(old('jenis_kendaraan', $armada->jenis_kendaraan)); ?>" placeholder="mis. truk, pickup, box" required>
                                </div>

                                <div class="mb-3">
                                    <label for="kapasitas_muatan" class="form-label">Kapasitas Muatan (kg)</label>
                                    <input id="kapasitas_muatan" type="number" min="0" name="kapasitas_muatan"
                                        class="form-control" value="<?php echo e(old('kapasitas_muatan', $armada->kapasitas_muatan)); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select id="status" name="status" class="form-select" required>
                                        <option value="tersedia" <?php echo e(old('status', $armada->status) == 'tersedia' ? 'selected' : ''); ?>>Tersedia</option>
                                        <option value="tidak tersedia" <?php echo e(old('status', $armada->status) == 'tidak tersedia' ? 'selected' : ''); ?>>Tidak tersedia</option>
                                    </select>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                    <a href="<?php echo e(route('admin.armada')); ?>" class="btn btn-secondary">Kembali</a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div> <!-- container-fluid -->
            </div> <!-- content -->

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
        </div> <!-- content-page -->
    </div> <!-- wrapper -->

    <!-- JS -->
    <script src="<?php echo e(asset('assets/js/vendor.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/app.min.js')); ?>"></script>
</body>

</html>
<?php /**PATH D:\Test\test bcl\resources\views/admin/armada_edit.blade.php ENDPATH**/ ?>