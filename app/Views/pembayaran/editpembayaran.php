<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3">Formulir Edit Pembayaran</h1>
          <form action="/Pembayaran/editpembayaran/<?= $bayar['kode']; ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="kode" class="col-sm-2 col-form-label">Kode Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="kode" id="kode" autofocus value="<?= $bayar['kode']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="nama" class="col-sm-2 col-formlabel">Nama Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name=" nama" id="nama" value="<?= $bayar['nama']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="nobpjs" class="col-sm-2 col-form-label">Nomor BPJS</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="nobpjs" id="nobpjs" value="<?= $bayar['nobpjs']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="harga" class="col-sm-2 col-formlabel">Harga Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="harga" id="harga" value="<?= $bayar['harga']; ?>">
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Ubah Data</button>
          </form>
        </div>
      </div>
    </div>
    <br><br><br><br>
  </div>
</header>