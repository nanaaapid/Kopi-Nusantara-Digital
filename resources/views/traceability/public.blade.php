<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Traceability - {{ $batch->batch_code }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f8f7f4;
            font-family: Arial, sans-serif;
            color: #49372b;
        }

        .tracking-card {
            background: white;
            border: 1px solid #eeeae4;
            border-radius: 22px;
            padding: 25px;
        }

        .coffee-heading {
            color: #79583b;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container py-5" style="max-width:760px;">

    <div class="text-center mb-4">
        <h3 class="coffee-heading">KopiNusantara</h3>
        <p class="text-muted small">
            Coffee Origin and Traceability
        </p>
    </div>

    <div class="tracking-card shadow-sm">

        <div class="text-center">

            <span class="badge text-bg-success">
                Batch Terdaftar
            </span>

            <h2 class="mt-3 coffee-heading">
                {{ $batch->batch_code }}
            </h2>

            <p class="text-muted">
                Informasi asal dan kualitas kopi
            </p>

        </div>

        <hr>

        <h6 class="fw-bold mb-3">Informasi Asal Kopi</h6>

        <div class="row g-3">

            <div class="col-6">
                <small class="text-muted">Petani</small>
                <div class="fw-semibold">
                    {{ $batch->farmer->name }}
                </div>
            </div>

            <div class="col-6">
                <small class="text-muted">Wilayah</small>
                <div class="fw-semibold">
                    {{ $batch->farmer->region }}
                </div>
            </div>

            <div class="col-6">
                <small class="text-muted">Desa</small>
                <div class="fw-semibold">
                    {{ $batch->farmer->village }}
                </div>
            </div>

            <div class="col-6">
                <small class="text-muted">Tanggal Panen</small>
                <div class="fw-semibold">
                    {{ $batch->harvest->harvest_date }}
                </div>
            </div>

            <div class="col-6">
                <small class="text-muted">Jenis Kopi</small>
                <div class="fw-semibold">
                    {{ $batch->harvest->coffee_type }}
                </div>
            </div>

            <div class="col-6">
                <small class="text-muted">Berat Batch</small>
                <div class="fw-semibold">
                    {{ $batch->weight_kg }} kg
                </div>
            </div>

        </div>

        <hr>

        <h6 class="fw-bold mb-3">Hasil Pemeriksaan Mutu</h6>

        @if($batch->qualityCheck)

        <div class="row g-3">

            <div class="col-4">
                <small class="text-muted">Kadar Air</small>
                <div class="fw-bold">
                    {{ $batch->qualityCheck->moisture_percent }}%
                </div>
            </div>

            <div class="col-4">
                <small class="text-muted">Cacat</small>
                <div class="fw-bold">
                    {{ $batch->qualityCheck->defect_percent }}%
                </div>
            </div>

            <div class="col-4">
                <small class="text-muted">Grade</small>
                <div class="fw-bold text-success">
                    {{ $batch->qualityCheck->grade }}
                </div>
            </div>

        </div>

        @else

        <p class="text-muted small">
            Pemeriksaan mutu belum tersedia.
        </p>

        @endif

        <hr>

        <div class="text-center my-4">
            <div id="batchQR" class="d-flex justify-content-center"></div>
            <p class="small text-muted mt-2">
                Scan untuk membuka informasi batch.
            </p>
        </div>

        <script>
        new QRCode(document.getElementById("batchQR"), {
            text: window.location.href,
            width: 150,
            height: 150,
            colorDark: "#49372b",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
        </script>

        <div class="text-center">
            <small class="text-muted">
                Informasi ketertelusuran KopiNusantara Digital
            </small>
        </div>

    </div>

</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

</body>
</html>
