<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lacak Pengiriman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Lacak Pengiriman</h2>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('pengiriman.lacak.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="nomor_pengiriman" class="form-label">Nomor Pengiriman</label>
            <input type="text" class="form-control" id="nomor_pengiriman" name="nomor_pengiriman" required>
        </div>
        <button type="submit" class="btn btn-primary">Lacak</button>
    </form>
</div>

</body>
</html>
