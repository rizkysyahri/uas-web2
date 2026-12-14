<?php
include 'partials/header.php';
include 'koneksi.php';

$totalRekamMedis = mysqli_fetch_assoc(mysqli_query($koneksi, "select count(*) as jml from tb_rekam_medis"))['jml'];

$query = "select * from tb_rekam_medis order by id desc limit 6";
$result = mysqli_query($koneksi, $query);
?>
    <div class="main-content py-4 px-4">
        <h2>Dashboard Rekam Medis</h2>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Rekam Medis</h5>
                        <p class="card-text fs-3"><?= $totalRekamMedis ?></p>
                    </div>
                </div>
            </div>
        </div>

        <h4>Terbaru</h4>
        <div class="row">
            <?php while ($data = mysqli_fetch_assoc($result)) : ?>
                <div class="col-md-4 mb-4">
                   <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= $data['nama_pasien']; ?></h5>
                            <p class="card-text">No. RM: <?= $data['no_rm']; ?></p>
                            <p class="card-text">Diagnosa: <?= $data['diagnosa']; ?></p>
                            <a href="detail.php?id=<?= $data['id']; ?>" class="btn btn-primary">Detail</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php include 'partials/footer.php';
?>
