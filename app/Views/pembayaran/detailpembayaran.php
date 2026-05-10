<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row mt-1">
        <div class="col">
          <center>
            <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
              <div class="card-header">
                <h1>Detail Pembayaran</h1>
              </div>
              <div class="card-body">
                <h5 class="card-title">Kode Pembayaran: <?= $bayar['kode']; ?></h5>
                <p class="card-text">Nama Pembayaran : <?= $bayar['nama']; ?></p>
                <p class="card-text">Nomor BPJS : <?= $bayar['nobpjs']; ?></p>
                <p class="card-text">Harga Pembayaran : <?= $bayar['harga']; ?></p>
                <br>
                <a href="/Pembayaran/edit/<?= $bayar['kode']; ?>" class="btn btn-outline-light ">Edit Pembayaran</a><br>
                <br>
                <a href="/Pembayaran/delete/<?= $bayar['kode']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Pembayaran</a><br>
                <br>
                <a href="/Pembayaran/isipembayaran" class="btn btn-outline-success">Kembali</a>
              </div>
          </center>
        </div>
      </div>
    </div>
    <br><br><br><br>
  </div>
</header>