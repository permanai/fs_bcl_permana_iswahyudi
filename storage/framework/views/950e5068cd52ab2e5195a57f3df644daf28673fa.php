<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Admin - Armada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/app.min.css" rel="stylesheet" />
    <link href="../assets/css/icons.min.css" rel="stylesheet" />
    <link href="../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="../assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="loading">
    <div id="wrapper">
        <div class="navbar-custom">
            <div class="container-fluid">
                <?php echo $__env->make('admin.layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="logo-box">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo logo-light text-center">
                        <span class="logo-sm">
                            <img src="../assets/images/logo-sm.png" alt="" height="22">
                        </span>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Daftar Armada</h4>
                        </div>
                    </div>
                </div>

                <div class="container mb-4">

                    <div class="d-flex justify-content-between mb-3">
                        <a href="<?php echo e(route('admin.armada.create')); ?>" class="btn btn-primary">
                            Tambah armada
                        </a>

                        <!-- simple search / filter -->
                        <form action="<?php echo e(route('admin.armada')); ?>" method="GET" class="d-flex">
                            <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control form-control-sm me-2" placeholder="Cari nomor atau jenis...">
                            <select name="jenis" class="form-select form-select-sm me-2">
                                <option value="">Semua jenis</option>
                                <option value="truk" <?php echo e(request('jenis') == 'truk' ? 'selected' : ''); ?>>Truk</option>
                                <option value="pickup" <?php echo e(request('jenis') == 'pickup' ? 'selected' : ''); ?>>Pickup</option>
                                <option value="box" <?php echo e(request('jenis') == 'box' ? 'selected' : ''); ?>>Box</option>
                                <!-- tambahkan opsi sesuai data jenis_kendaraan di DB -->
                            </select>

                            <select name="status" class="form-select form-select-sm me-2">
                                <option value="">Semua status</option>
                                <option value="tersedia" <?php echo e(request('status') == 'tersedia' ? 'selected' : ''); ?>>Tersedia</option>
                                <option value="tidak tersedia" <?php echo e(request('status') == 'tidak tersedia' ? 'selected' : ''); ?>>Tidak tersedia</option>
                            </select>

                            <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                        </form>
                    </div>

                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nomor Armada</th>
                                    <th>Jenis Kendaraan</th>
                                    <th>Kapasitas (kg)</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $armada; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($armada->firstItem() + $index); ?></td>
                                        <td><?php echo e($p->nomor_armada); ?></td>
                                        <td><?php echo e($p->jenis_kendaraan); ?></td>
                                        <td><?php echo e($p->kapasitas_muatan); ?></td>
                                        <td>
                                            <?php if($p->status === 'tersedia'): ?>
                                                <span class="badge bg-success">Tersedia</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Tidak tersedia</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo e(route('admin.armada.edit', $p->id)); ?>" class="btn btn-sm btn-warning">Edit</a>

                                            <form action="<?php echo e(route('admin.armada.destroy', $p->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus armada ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada armada.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- pagination -->
                    <div class="d-flex justify-content-end">
                        <?php echo e($armada->withQueryString()->links()); ?>

                    </div>

                </div>

                <footer class="footer mt-5">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                &copy;
                                <script>document.write(new Date().getFullYear())</script> TOKO ABC
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/vendor.min.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<?php /**PATH D:\Test\test bcl\resources\views/admin/armada.blade.php ENDPATH**/ ?>