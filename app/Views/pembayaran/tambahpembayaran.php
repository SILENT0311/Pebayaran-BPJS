<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3">Formulir Tambah Pembayaran</h1>
          <form action="/Pembayaran/savepembayaran" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="kode" class="col-sm-2 col-form-label">Kode Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('kode')) ? 'is-invalid' : ''; ?>" name="kode" id="kode" autofocus value="<?= old('kode'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('kode'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="nama" class="col-sm-2 col-form-label">Nama Pembayar</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : ''; ?>" name=" nama" id="nama" value="<?= old('nama'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nama'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="nobpjs" class="col-sm-2 col-form-label">Nomor BPJS</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nobpjs')) ? 'is-invalid' : ''; ?>" name="nobpjs" id="nobpjs" value="<?= old('nobpjs'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nobpjs'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="harga" class="col-sm-2 col-form-label">Harga Pembayaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('harga')) ? 'is-invalid' : ''; ?>" name="harga" id="harga" value="<?= old('harga'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('harga'); ?>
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