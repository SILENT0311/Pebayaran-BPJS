<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3">Formulir Edit Data Transaksi Pembayaran</h1>
          <form action="/Pembayaran/editdatatransaksi/<?= $trans['nofak']; ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="nofak" class="col-sm-2 col-form-label">No Faktur</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="nofak" id="nofak" autofocus value="<?= $trans['nofak']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="kode" class="col-sm-2 col-formlabel">Kode Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="kode" id="kode" value="<?= $trans['kode']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="bayar" class="col-sm-2 col-form-label">Jumlah Bayar</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="bayar" id="bayar" value="<?= $trans['bayar']; ?>">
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