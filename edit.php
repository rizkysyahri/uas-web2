<?php include 'partials/header.php';

include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM tb_rekam_medis WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pasien = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $diagnosa = mysqli_real_escape_string($koneksi, $_POST['diagnosa']);
    $tanggal_periksa = mysqli_real_escape_string($koneksi, $_POST['tanggal_periksa']);
    $dokter = mysqli_real_escape_string($koneksi, $_POST['dokter']);

    $foto = $data['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $namaFile = $_FILES['foto']['name'];
        $temp = $_FILES['foto']['tmp_name'];
        $folder = "uploads/";

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $fotoname = $folder . basename($namaFile);
        if (move_uploaded_file($temp, $fotoname)) {
            $foto = $namaFile;
        }
    }

    $query = "UPDATE tb_rekam_medis SET nama_pasien='$nama_pasien', jenis_kelamin='$jenis_kelamin', tanggal_lahir='$tanggal_lahir', diagnosa='$diagnosa', tanggal_periksa='$tanggal_periksa', dokter='$dokter', foto=" . ($foto ? "'$foto'" : 'NULL') . " WHERE id=$id";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='rekam_medis.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "'); window.location.href='rekam_medis.php';</script>";
    }
}

?>
    <div class="main-content ">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-lg-12">
                    <header class="py-2">
                        <h3>Edit Rekam Medis</h3>
                    </header>
                    <form action="" method="POST" enctype="multipart/form-data" id="myForm">
                        <div class="py-3 row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_rm" class="form-label">No. Rekam Medis</label>
                                    <input type="text" class="form-control" id="no_rm" value="<?= $data['no_rm'] ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="nama_pasien" class="form-label">Nama Pasien</label>
                                    <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" value="<?= $data['nama_pasien'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <br>
                                    <input type="radio" id="laki-laki" name="jenis_kelamin" value="Laki-laki" <?= ($data['jenis_kelamin'] === 'Laki-laki') ? 'checked' : '' ?> required>
                                    <label for="laki-laki">Laki-laki</label>
                                    <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" <?= ($data['jenis_kelamin'] === 'Perempuan') ? 'checked' : '' ?> required>
                                    <label for="perempuan">Perempuan</label>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diagnosa" class="form-label">Diagnosa</label>
                                    <textarea class="form-control" id="diagnosa" name="diagnosa" rows="4" required><?= $data['diagnosa'] ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_periksa" class="form-label">Tanggal Periksa</label>
                                    <input type="date" class="form-control" id="tanggal_periksa" name="tanggal_periksa" value="<?= $data['tanggal_periksa'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="dokter" class="form-label">Dokter Pemeriksa</label>
                                    <input type="text" class="form-control" id="dokter" name="dokter" value="<?= $data['dokter'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="foto" class="form-label">Foto/Scan Dokumen</label>
                                    <br>
                                    <?php if (!empty($data['foto'])) : ?>
                                        <img src="uploads/<?= $data['foto'] ?>" alt="Foto Saat Ini" style="max-width: 150px; max-height: 150px;" class="mb-2 d-block">
                                    <?php endif; ?>
                                    <input type="file" class="form-control" id="foto" name="foto">
                                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                                </div>
                            </div>
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary">Ubah</button>
                                <a href="rekam_medis.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <?php include 'partials/footer.php';
?>
