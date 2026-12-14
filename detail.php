<?php

include 'partials/header.php';
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM tb_rekam_medis WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='rekam_medis.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location.href='rekam_medis.php';</script>";
    exit();
}

?>
    <div class="main-content py-4">
        <div class="container-fluid">
        <h2 class="mb-4">Detail Rekam Medis</h2>
        <div class="card" style="max-width: 760px;">
            <div class="row g-0">
                <div class="col-md-4">
                    <?php if (!empty($data['foto'])) : ?>
                        <img src="uploads/<?= $data['foto']; ?>" alt="Foto/Scan Dokumen" class="img-fluid rounded-start h-100" style="object-fit: cover;">
                    <?php else : ?>
                        <div class="h-100 d-flex align-items-center justify-content-center bg-light rounded-start text-muted" style="min-height: 220px;">
                            Tidak ada foto
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <table class="table table-borderless table-sm mb-3">
                            <tr><th width="160">No. Rekam Medis</th><td><?= $data['no_rm']; ?></td></tr>
                            <tr><th>Nama Pasien</th><td><?= $data['nama_pasien']; ?></td></tr>
                            <tr><th>Jenis Kelamin</th><td><?= $data['jenis_kelamin']; ?></td></tr>
                            <tr><th>Tanggal Lahir</th><td><?= $data['tanggal_lahir']; ?></td></tr>
                            <tr><th>Diagnosa</th><td><?= $data['diagnosa']; ?></td></tr>
                            <tr><th>Tanggal Periksa</th><td><?= $data['tanggal_periksa']; ?></td></tr>
                            <tr><th>Dokter Pemeriksa</th><td><?= $data['dokter']; ?></td></tr>
                        </table>
                        <a href="rekam_medis.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <?php include 'partials/footer.php';
?>
