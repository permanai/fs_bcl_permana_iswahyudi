<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pelacakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Detail Pengiriman</h2>

    <table class="table table-bordered">
        <tr><th>Nomor Pengiriman</th><td>{{ $pengiriman->nomor_pengiriman }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $pengiriman->tanggal_pengiriman }}</td></tr>
        <tr><th>Lokasi Asal</th><td>{{ $pengiriman->lokasi_asal }}</td></tr>
        <tr><th>Lokasi Tujuan</th><td>{{ $pengiriman->lokasi_tujuan }}</td></tr>
        <tr><th>Status</th><td><span class="badge bg-info">{{ $pengiriman->status }}</span></td></tr>
        <tr><th>Detail Barang</th><td>{{ $pengiriman->detail_barang }}</td></tr>
        <tr><th>Armada</th><td>{{ $pengiriman->armada->nomor_armada ?? '-' }}</td></tr>
        <tr><th>Driver</th><td>{{ $pengiriman->driver->name ?? '-' }}</td></tr>
    </table>

    <a href="{{ route('pengiriman.lacak.form') }}" class="btn btn-secondary">Lacak Lagi</a>
</div>

</body>
</html>
