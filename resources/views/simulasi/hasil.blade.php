<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Simulasi Kredit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container col-md-8">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4">📄 Hasil Simulasi Kredit</h3>
        <table class="table table-bordered">
            <tr><th>Harga OTR</th><td>Rp {{ number_format($otr,0,',','.') }}</td></tr>
            <tr><th>DP ({{ $dpPercent }}%)</th><td>Rp {{ number_format($dpNominal,0,',','.') }}</td></tr>
            <tr><th>Pokok Pinjaman</th><td>Rp {{ number_format($pokokPinjaman,0,',','.') }}</td></tr>
            <tr><th>Bunga Tahunan</th><td>{{ $bungaTahunan }}%</td></tr>
            <tr><th>Tenor</th><td>{{ $tenor }} bulan</td></tr>
            <tr><th>Total Bunga</th><td>Rp {{ number_format($totalBunga,0,',','.') }}</td></tr>
            <tr><th>Total Pembayaran</th><td>Rp {{ number_format($totalPembayaran,0,',','.') }}</td></tr>
            <tr class="table-primary"><th>Angsuran per Bulan</th><td><strong>Rp {{ number_format($angsuranPerBulan,0,',','.') }}</strong></td></tr>
        </table>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('frontend.simulasi.index') }}" class="btn btn-secondary w-50">Kembali</a>
            <a href="{{ route('frontend.simulasi.download', $sim->id) }}" class="btn btn-success w-50">Download PDF</a>
        </div>
    </div>
</div>
</body>
</html>
