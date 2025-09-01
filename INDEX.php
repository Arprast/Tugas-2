<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Lomba lari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"rel="stylesheet"integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <h1 style="text-align: center;">Form Pendaftaran Lomba Lari Remaja Sungai Penuh</h1>
    <hr style="border-bottom: 2px solid black;">
    <div class="container">
        <form action="Logic.php" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nm">Nama</label>
                        <input type="text" class="form-control" name="nm" placeholder="Masukkan nama lengkap" required>
                        <small class="form-text text-muted"> Isi dengan nama lengkap sesuai KTP</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">               
                        <label for="als">Alias</label>
                        <input type="text" class="form-control" name="Als" placeholder="Masukkan nama panggilan" required>
                        <small class="form-text text-muted">Contoh: Budi, Sari, Ujang</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tgl">tgl. Lahir</label >
                        <input type="date" class="form-control" name="tgl"required>
                        <small class="form-text text-muted">Isi dengan tanggal lahir sesuai KTP</small>
                    </div> 
                </div>

                <div class="col-md-6">  
                    <div class="form-group">
                        <label for="jk">Jenis Kelamin</label>
                        <select name="jk" class="form-control" required="">
                            <option disabled selected>Pilih Jenis Kelamin</option>
                            <option>Laki-Laki</option>
                            <option>perempuan</option>
                        </select>
                        <small class="form-text text-muted">Pilih salah satu jenis kelamin</small>
                    </div>
                </div>

                <div>
                    <div class="form-group">
                        <label for="alm">Alamat</label>
                        <textarea name="alm" class="form-control" required placeholder="Masukan Alamat" id=""></textarea>
                        <small class="form text text-muted">Isi Alamat Sesuai KTP</small>
                    </div>
                </div>

                <div>
                    <div>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-success">Kirim</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
   
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
</body>
</html>