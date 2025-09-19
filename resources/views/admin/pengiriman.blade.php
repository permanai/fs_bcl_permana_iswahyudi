<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Admin - Pengiriman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS (gunakan asset agar path benar) -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="loading">
    <div id="wrapper">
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

        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                @include('admin.layout.sidebar')
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="container-fluid">

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Daftar Pengiriman</h4>
                        </div>
                    </div>
                </div>

                <div class="container mb-4">

                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <a href="{{ route('admin.pengiriman.create') }}" class="btn btn-primary">
                                Tambah Pengiriman
                            </a>
                        </div>

                        <!-- search / filter -->
                        <form action="{{ route('admin.pengiriman') }}" method="GET" class="d-flex">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm me-2"
                                placeholder="Cari nomor pengiriman atau tujuan...">

                            <select name="status" class="form-select form-select-sm me-2">
                                <option value="">Semua status</option>
                                <option value="tertunda" {{ request('status') == 'tertunda' ? 'selected' : '' }}>Tertunda</option>
                                <option value="dalam perjalanan" {{ request('status') == 'dalam perjalanan' ? 'selected' : '' }}>Dalam perjalanan</option>
                                <option value="telah tiba" {{ request('status') == 'telah tiba' ? 'selected' : '' }}>Telah tiba</option>
                            </select>

                            <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
                        </form>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nomor Pengiriman</th>
                                    <th>Tanggal</th>
                                    <th>Asal</th>
                                    <th>Tujuan</th>
                                    <th>Armada</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengirimans as $i => $p)
                                    <tr>
                                        <td>{{ $pengirimans->firstItem() + $i }}</td>
                                        <td>{{ $p->nomor_pengiriman }}</td>
                                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('Y-m-d') }}</td>
                                        <td>{{ $p->lokasi_asal }}</td>
                                        <td>{{ $p->lokasi_tujuan }}</td>
                                        <td>{{ $p->armada->nomor_armada ?? '-' }}</td>
                                        <td>{{ $p->driver->nama ?? '-' }}</td>
                                        <td>
                                            @if ($p->status === 'tertunda')
                                                <span class="badge bg-secondary">Tertunda</span>
                                            @elseif ($p->status === 'dalam perjalanan')
                                                <span class="badge bg-info">Dalam perjalanan</span>
                                            @else
                                                <span class="badge bg-success">Telah tiba</span>
                                            @endif
                                        </td>
                                        <td class="d-flex gap-1">
                                            <a href="{{ route('admin.pengiriman.show', $p->id) }}" class="btn btn-sm btn-primary">Lihat</a>
                                            <a href="{{ route('admin.pengiriman.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                            <form action="{{ route('admin.pengiriman.destroy', $p->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin ingin menghapus pengiriman ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Belum ada pengiriman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- pagination -->
                    <div class="d-flex justify-content-end">
                        {{ $pengirimans->withQueryString()->links() }}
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

    <!-- Scripts (asset) -->
    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
