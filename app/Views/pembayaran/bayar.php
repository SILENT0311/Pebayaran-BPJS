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
                    <h1>Informasi Pembayaran BPJS</h1>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr class="table-info">
                                <th scope="col">No</th>
                                <th scope="col">Kode Pembayaran</th>
                                <th scope="col">Nama Pembayaran</th>
                                <th scope="col">Nomor BPJS</th>
                                <th scope="col">Harga Pembayaran</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($bayar as $r) : ?>
                                <tr class="table-info">
                                    <th scope="row"><?= $no++; ?></th>
                                    <td><?= $r['kode']; ?></td>
                                    <td><?= $r['nama']; ?></td>
                                    <td><?= $r['nobpjs']; ?></td>
                                    <td><?= $r['harga']; ?></td>
                                    <th scope="col"><a href="detail/<?= $r['kode']; ?>" class="btn btn-primary">Detail</></button></th>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="/Pembayaran/tambahpembayaran" class="btn btn-primary">Tambah Data</a>
                </div>
            </div>
        </div>
        <br><br><br><br>
    </div>
</header>