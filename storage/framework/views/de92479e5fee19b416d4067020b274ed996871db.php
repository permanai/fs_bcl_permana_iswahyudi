<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>TOKO ABC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Admin Panel" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/app.min.css" rel="stylesheet" />
    <link href="../assets/css/icons.min.css" rel="stylesheet" />
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link href="../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="../assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="loading">
    <div id="wrapper">
        <div class="navbar-custom">
            <div class="container-fluid">
                <?php echo $__env->make('dokter.layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="logo-box">
                    <a href="index.html" class="logo logo-light text-center">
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
                <?php echo $__env->make('dokter.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <div class="page-title-right">
                            </div>
                            <h4 class="page-title">Daftar Pasien</h4>
                        </div>
                    </div>
                </div>

                <div class="container">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Status Periksa</th>
                                <th>Status Resep</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pasien; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $lastPemeriksaan = $p->pemeriksaan->sortByDesc('tanggal_periksa')->first();
                                    $statusPeriksa = $lastPemeriksaan
                                        ? ucfirst($lastPemeriksaan->status)
                                        : 'belum periksa';
                                    $statusResep =
                                        $lastPemeriksaan && $lastPemeriksaan->resep
                                            ? ucfirst($lastPemeriksaan->resep->status)
                                            : 'draft';
                                ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><?php echo e($p->nama); ?></td>
                                    <td><?php echo e($p->nik); ?></td>
                                    <td>
                                        <span
                                            class="badge 
                        <?php if($statusPeriksa === 'Sudah periksa'): ?> bg-success 
                        <?php else: ?> bg-secondary <?php endif; ?>">
                                            <?php echo e($statusPeriksa); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge 
                    <?php if($statusResep === 'Selesai'): ?> bg-success
                    <?php elseif($statusResep === 'Diproses'): ?> bg-warning
                    <?php else: ?> bg-secondary <?php endif; ?>">
                                            <?php echo e($statusResep); ?>

                                        </span>
                                    </td>
                                    
                                    <td>
                                        <?php if($statusPeriksa === 'Sudah periksa'): ?>
                                            <a href="<?php echo e(route('dokter.pemeriksaan.edit', $lastPemeriksaan->id ?? 0)); ?>"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo e(route('dokter.pemeriksaan_pasien', $p->id)); ?>"
                                                class="btn btn-sm btn-primary">
                                                Periksa
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>

                    </table>
                </div>
                <footer class="footer mt-5">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                &copy;
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> TOKO ABC
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script src="../assets/js/vendor.min.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<?php /**PATH D:\Test\test rs delta surya\resources\views/dokter/pemeriksaan.blade.php ENDPATH**/ ?>