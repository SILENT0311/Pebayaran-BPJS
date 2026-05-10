<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3">Formulir Tambah Transaksi Pembayaran</h1>
          <form action="/Pembayaran/savetransaksi" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="nofak" class="col-sm-2 col-form-label">No Faktur</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nofak')) ? 'is-invalid' : ''; ?>" name="nofak" id="nofak" autofocus value="<?= old('nofak'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nofak'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="kode" class="col-sm-2 col-form-label">Kode Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('kode')) ? 'is-invalid' : ''; ?>" name=" kode" id="kode" value="<?= old('kode'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('kode'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="bayar" class="col-sm-2 col-form-label">Mau Bayar Berapa Bulan</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('bayar')) ? 'is-invalid' : ''; ?>" name="bayar" id="bayar" value="<?= old('bayar'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('bayar'); ?>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </form>
        </div>
      </div>
    </div>
    <br><br><br><br>
  </div>
</header>