<!--
    UAS Pemrograman Internet
    Nama  : Ahmad Khalfi Ramadhan
    NIM   : 24101020
-->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Sponsor</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .form-card {
            max-width: 650px;
            margin: 50px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 35px 40px;
        }
        .form-card h2 {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .subtitle {
            color: #6c757d;
            margin-bottom: 25px;
        }
        label.form-label {
            font-weight: 600;
        }
        .small-hint {
            font-size: 0.8rem;
            color: #6c757d;
        }
        .btn-kirim {
            background-color: #343a40;
            color: #fff;
            padding: 8px 25px;
        }
        .btn-kirim:hover {
            background-color: #212529;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="form-card">
        <h2>Formulir Sponsor</h2>
        <p class="subtitle">Masukkan detailnya disini!</p>

        <form action="proses_simpan.php" method="POST">

            <!-- Nama Bisnis -->
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Nama Bisnis</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="nama_bisnis" required>
                </div>
            </div>

            <!-- Nama Kontak -->
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Nama Kontak</label>
                <div class="col-sm-9">
                    <div class="row">
                        <div class="col-6">
                            <input type="text" class="form-control" name="nama_depan" required>
                            <small class="small-hint">Nama Depan</small>
                        </div>
                        <div class="col-6">
                            <input type="text" class="form-control" name="nama_belakang" required>
                            <small class="small-hint">Nama Belakang</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">E-mail</label>
                <div class="col-sm-9">
                    <input type="email" class="form-control" name="email" placeholder="contoh: nama@contoh.com" required>
                    <small class="small-hint">contoh@contoh.com</small>
                </div>
            </div>

            <!-- Nomor Telepon -->
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Nomor Telepon</label>
                <div class="col-sm-9">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <input type="text" class="form-control" name="kode_area" maxlength="5" required>
                            <small class="small-hint">Kode Area</small>
                        </div>
                        <div class="col-1 text-center">-</div>
                        <div class="col-7">
                            <input type="text" class="form-control" name="nomor_telepon" maxlength="15" required>
                            <small class="small-hint">Nomor Telepon</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-kirim">Kirim Formulir</button>
            </div>

        </form>
    </div>

</body>
</html>
