<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Kredit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h2 {
            color: #333;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="col-md-6 mx-auto">
        <div class="card p-4">
            <h2 class="text-center mb-4">💰 Simulasi Kredit Kendaraan</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('frontend.simulasi.hitung') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="otr" class="form-label">Harga OTR (Rp)</label>
                    <input type="number" name="otr" id="otr" class="form-control" placeholder="Masukkan harga kendaraan" required>
                </div>

                <div class="mb-3">
                    <label for="dp_percent" class="form-label">DP (%)</label>
                    <input type="number" name="dp_percent" id="dp_percent" class="form-control" placeholder="Masukkan persentase DP" required>
                </div>

                <div class="mb-3">
                    <label for="tenor" class="form-label">Tenor (bulan)</label>
                    <input type="number" name="tenor" id="tenor" class="form-control" placeholder="Masukkan tenor cicilan (misal 12, 24, 36)" required>
                    <div class="form-text">
                        <small>Bunga otomatis: ≤12 bulan = 12%, ≤24 bulan = 14%, >24 bulan = 16.5%</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">Hitung Simulasi</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
