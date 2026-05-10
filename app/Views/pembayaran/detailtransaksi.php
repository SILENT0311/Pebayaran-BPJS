<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row mt-4">
        <div class="col">
          <center>
            <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
              <div class="card-header">
                <h1> Detail Transaksi Pembelian</h1>
              </div>
              <div class="card-body">
                <h5 class="card-title">No Faktur : <?= $trans['nofak']; ?></h5>
                <p class="card-text">Kode Pembayaran : <?= $trans['kode']; ?></p>
                <p class="card-text">Jumlah Bayar : <?= $trans['bayar']; ?> bulan</p>
                <br>
                <a href="/Pembayaran/edittransaksi/<?= $trans['nofak']; ?>" class="btn btn-outline-light ">Edit Transaksi</a><br>
                <br>
                <a href="/Pembayaran/deletetrans/<?= $trans['nofak']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Transaksi</a><br>
                <br>
                <a href="/Pembayaran/tlaptrans" class="btn btn-outline-success">Kembali</a>
              </div>
            </div>
          </center>
        </div>
      </div>
    </div>
    <br><br><br><br>
  </div>
</header>