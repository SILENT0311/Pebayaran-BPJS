<header class="masthead bg-primary text-white text-center">
  <div class="container d-flex align-items-center flex-column">
    <br>
    <!-- Masthead Avatar Image-->
    <div class="container">
      <div class="row">
        <div class="col">
          <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success" role="alert">
              <?= session()->getFlashdata('pesan'); ?>
            </div>
          <?php endif; ?>
          <?php if (session()->getFlashdata('hapus')) : ?>
            <div class="alert alert-success" role="alert">
              <?= session()->getFlashdata('hapus'); ?>
            </div>
          <?php endif; ?>
          <h1> Laporan Transaksi BPJS</h1>
          <table class="table table-striped table-hover">
            <thead>
              <tr class="table-info">
                <th scope="col">No</th>
                <th scope="col">No Faktur</th>
                <th scope="col">Kode Pembayaran</th>
                <th scope="col">Bayar</th>
                <th scope="col">Harga Pembayaran</th>
                <th scope="col">Total Harga</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $ts = 0;
              foreach ($bayar as $r) :
                $tots = $r->harga * $r->bayar;
                $ts = $ts + $tots;
              ?> <tr class="table-info">
                  <th scope="row"><?= $no++; ?></th>
                  <td><?= $r->nofak; ?></td>
                  <td><?= $r->kode; ?></td>
                  <td><?= $r->bayar; ?> bulan</td>
                  <td><?= $r->harga; ?></td>
                  <td><?= $tots; ?></td>
                  <th scope="col"><a href="detailtrans/<?= $r->nofak; ?>" class="btn btn-primary">Detail</></button></th>
                </tr>
              <?php endforeach; ?>
              <tr class="table-info">
                <td colspan="5">Total Pendapatan Penjualan Pakaian :</td>
                <th><?= $ts; ?></th>
                <th></th>
              </tr>
            </tbody>
          </table>
          <a href="/Pembayaran/tambahtrans" class="btn btn-primary">Tambah Data Transaksi</a>
        </div>
      </div>
    </div>
    <br><br><br><br>
  </div>
</header>