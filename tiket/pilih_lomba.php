<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Lomba</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons%401.5.0/font/bootstrap-icons.css">
    <style>
        body {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pilih Lomba</h1>
        <form method="post" action="proses_pilih_lomba.php">
            <div class="form-group">
                <label for="jenis_lomba">Jenis Lomba</label>
                <select class="form-control" id="jenis_lomba" name="jenis_lomba">
                    <option value="" selected disabled>Pilih Jenis Lomba</option>
                    <option value="Lomba 1">Lomba 1</option>
                    <option value="Lomba 2">Lomba 2</option>
                    <!-- Tambahkan opsi lain untuk jenis lomba yang berbeda -->
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-book"></i> Pilih Lomba</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap%404.5.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
