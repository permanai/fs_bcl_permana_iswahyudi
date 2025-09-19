<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Tambah Armada | TOKO ABC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Form Tambah Pasien" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- CSS -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ asset('assets/libs/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
</head>

<body class="loading">
    <div id="wrapper">
        <!-- Navbar -->
        <div class="navbar-custom">
            <div class="container-fluid">
                @include('admin.layout.navbar')
                <div class="logo-box">
                    <a href="{{ route('admin.dashboard') }}" class="logo logo-light text-center">
                        <span class="logo-sm">
                            <img src="{{ asset('assets/images/logo-sm.png') }}" alt="" height="22">
                        </span>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                @include('admin.layout.sidebar')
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
                                <h4 class="page-title">Tambah Armada</h4>
                            </div>
                        </div>
                    </div>

                    {{-- Tampilkan error validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Tambah Armada -->
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin.armada.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="nomor_armada" class="form-label">Nomor Armada</label>
                                    <input id="nomor_armada" type="text" name="nomor_armada" class="form-control"
                                        value="{{ old('nomor_armada') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                                    <input id="jenis_kendaraan" type="text" name="jenis_kendaraan"
                                        class="form-control" value="{{ old('jenis_kendaraan') }}"
                                        placeholder="mis. truk, pickup, box" required>
                                </div>

                                <div class="mb-3">
                                    <label for="kapasitas_muatan" class="form-label">Kapasitas Muatan (kg)</label>
                                    <input id="kapasitas_muatan" type="number" min="0" name="kapasitas_muatan"
                                        class="form-control" value="{{ old('kapasitas_muatan', 0) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select id="status" name="status" class="form-select" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="tersedia"
                                            {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>
                                            Tersedia
                                        </option>
                                        <option value="tidak tersedia"
                                            {{ old('status', 'tersedia') == 'tidak tersedia' ? 'selected' : '' }}>
                                            Tidak tersedia
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('admin.armada') }}" class="btn btn-secondary">Kembali</a>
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
                            &copy;
                            <script>
                                document.write(new Date().getFullYear())
                            </script> TOKO ABC
                        </div>
                    </div>
                </div>
            </footer>
        </div> <!-- content-page -->
    </div> <!-- wrapper -->

    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
</body>

</html>
