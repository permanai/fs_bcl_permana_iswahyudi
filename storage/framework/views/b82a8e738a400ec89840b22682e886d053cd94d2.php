<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>TOKO ABC - Pemeriksaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo e(asset('assets/libs/select2/css/select2.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/app.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/icons.min.css')); ?>" rel="stylesheet">
</head>
<body class="loading">
    <div id="wrapper">
        <div class="navbar-custom">
            <div class="container-fluid">
                <?php echo $__env->make('dokter.layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>

        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?php echo $__env->make('dokter.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <h4 class="page-title">Pemeriksaan Pasien</h4>

                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($err); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-body">
                            <h5>Data Pasien</h5>
                            <ul>
                                <li><strong>Nama:</strong> <?php echo e($pasien->nama); ?></li>
                                <li><strong>NIK:</strong> <?php echo e($pasien->nik); ?></li>
                                <li><strong>Jenis Kelamin:</strong> <?php echo e($pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'); ?></li>
                                <li><strong>Telepon:</strong> <?php echo e($pasien->telepon); ?></li>
                            </ul>

                            <hr>

                            <form action="<?php echo e(route('dokter.pemeriksaan.store')); ?>" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="pasien_id" value="<?php echo e($pasien->id); ?>">

                                <!-- NAV TAB -->
                                <ul class="nav nav-tabs mb-3" id="pemeriksaanTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="periksa-tab" data-bs-toggle="tab" data-bs-target="#periksa" type="button">Periksa</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="resep-tab" data-bs-toggle="tab" data-bs-target="#resep" type="button">Resep</button>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <!-- PERIKSA -->
                                    <div class="tab-pane fade show active" id="periksa" role="tabpanel">
                                        <div class="mb-3">
                                            <label for="tanggal_periksa">Tanggal Periksa</label>
                                            <input type="datetime-local" name="tanggal_periksa" class="form-control" required value="<?php echo e(old('tanggal_periksa')); ?>">
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>Tinggi Badan (cm)</label>
                                                <input type="number" step="0.1" name="tinggi_badan" class="form-control" value="<?php echo e(old('tinggi_badan')); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Berat Badan (kg)</label>
                                                <input type="number" step="0.1" name="berat_badan" class="form-control" value="<?php echo e(old('berat_badan')); ?>">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>Sistole</label>
                                                <input type="number" name="sistole" class="form-control" value="<?php echo e(old('sistole')); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Diastole</label>
                                                <input type="number" name="diastole" class="form-control" value="<?php echo e(old('diastole')); ?>">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>Detak Jantung</label>
                                                <input type="number" name="detak_jantung" class="form-control" value="<?php echo e(old('detak_jantung')); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Laju Pernapasan</label>
                                                <input type="number" name="laju_pernapasan" class="form-control" value="<?php echo e(old('laju_pernapasan')); ?>">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label>Suhu Tubuh (°C)</label>
                                            <input type="number" step="0.1" name="suhu_tubuh" class="form-control" value="<?php echo e(old('suhu_tubuh')); ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label>Catatan</label>
                                            <textarea name="catatan" class="form-control"><?php echo e(old('catatan')); ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Berkas (Opsional - Maksimal 2MB)</label>
                                            <input type="file" name="berkas" class="form-control <?php $__errorArgs = ['berkas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                            <small class="form-text text-muted">Format: jpeg, png, jpg</small>
                                            <?php $__errorArgs = ['berkas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>

                                    <!-- RESEP -->
                                    <div class="tab-pane fade" id="resep" role="tabpanel">
                                        <div id="resep-wrapper">
                                            <div class="row g-2 mb-3 resep-item">
                                                <div class="col-md-3">
                                                    <input type="text" name="nama_obat[]" class="form-control" placeholder="Nama Obat" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="number" name="jumlah[]" class="form-control jumlah" placeholder="Jumlah" required min="1" value="1">
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" name="aturan_pemakaian[]" class="form-control" placeholder="Aturan Pakai" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="number" step="0.01" name="harga_satuan[]" class="form-control harga_satuan" placeholder="Harga Satuan" required min="0" value="0">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="number" step="0.01" name="total_harga[]" class="form-control total_harga" placeholder="Total" readonly>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-danger btn-sm remove-obat">–</button>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="button" class="btn btn-sm btn-info mb-3" id="addResep">+ Tambah Obat</button>

                                        <div class="mb-3">
                                            <label>Total Semua</label>
                                            <input type="text" id="grand_total" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Simpan Pemeriksaan & Resep</button>
                                    <a href="<?php echo e(route('dokter.pemeriksaan')); ?>" class="btn btn-secondary">Kembali</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer">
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

    <script src="<?php echo e(asset('assets/js/vendor.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/select2/js/select2.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/app.min.js')); ?>"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.getElementById('addResep').addEventListener('click', function() {
        let wrapper = document.getElementById('resep-wrapper');
        let original = document.querySelector('.resep-item');
        let item = original.cloneNode(true);

        item.querySelectorAll('input').forEach(function(inp) {
          if (inp.classList.contains('total_harga')) {
            inp.value = '';
          } else if (inp.classList.contains('jumlah')) {
            inp.value = '1';
          } else {
            inp.value = '';
          }
        });

        wrapper.appendChild(item);
        attachRowListeners(item);
        recalcGrandTotal();
      });

      function attachRowListeners(container) {
        let rows = container.classList && container.classList.contains('resep-item') ? [container] : container.querySelectorAll ? container.querySelectorAll('.resep-item') : [];
        if (rows.length === 0 && container.matches) rows = container.querySelectorAll('.resep-item');

        rows.forEach(function(row) {
          row.querySelectorAll('.jumlah, .harga_satuan').forEach(function(el) {
            el.addEventListener('input', function() {
              let jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
              let harga = parseFloat(row.querySelector('.harga_satuan').value) || 0;
              row.querySelector('.total_harga').value = (jumlah * harga).toFixed(2);
              recalcGrandTotal();
            });
          });

          let btn = row.querySelector('.remove-obat');
          btn.addEventListener('click', function() {
            let all = document.querySelectorAll('.resep-item');
            if (all.length > 1) {
              row.remove();
              recalcGrandTotal();
            } else {
              row.querySelectorAll('input').forEach(i => i.value = (i.classList.contains('jumlah') ? '1' : ''));
              recalcGrandTotal();
            }
          });
        });
      }

      function recalcGrandTotal() {
        let sum = 0;
        document.querySelectorAll('.total_harga').forEach(function(el) {
          let v = parseFloat(el.value) || 0;
          sum += v;
        });
        document.getElementById('grand_total').value = sum.toFixed(2);
      }

      attachRowListeners(document);
      recalcGrandTotal();
    });
    </script>
</body>
</html>
<?php /**PATH D:\Test\test rs delta surya\resources\views/dokter/pemeriksaan_pasien.blade.php ENDPATH**/ ?>