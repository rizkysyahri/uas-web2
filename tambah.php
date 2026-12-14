<?php include 'partials/header.php';

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_rm = mysqli_real_escape_string($koneksi, $_POST['no_rm']);
    $nama_pasien = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $diagnosa = mysqli_real_escape_string($koneksi, $_POST['diagnosa']);
    $tanggal_periksa = mysqli_real_escape_string($koneksi, $_POST['tanggal_periksa']);
    $dokter = mysqli_real_escape_string($koneksi, $_POST['dokter']);

    $foto = null;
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

    $query = "INSERT INTO tb_rekam_medis (no_rm, nama_pasien, jenis_kelamin, tanggal_lahir, diagnosa, tanggal_periksa, dokter, foto)
              VALUES ('$no_rm', '$nama_pasien', '$jenis_kelamin', '$tanggal_lahir', '$diagnosa', '$tanggal_periksa', '$dokter', " . ($foto ? "'$foto'" : 'NULL') . ")";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='rekam_medis.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "'); window.location.href='tambah.php';</script>";
    }
}

?>
    <div class="main-content ">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-lg-12">
                    <header class="py-2">
                        <h3>Tambah Rekam Medis</h3>
                    </header>
                    <form action="" method="POST" enctype="multipart/form-data" id="myForm">
                        <div class="py-3 row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_rm" class="form-label">No. Rekam Medis</label>
                                    <input type="text" class="form-control" id="no_rm" name="no_rm" required>
                                </div>
                                <div class="form-group">
                                    <label for="nama_pasien" class="form-label">Nama Pasien</label>
                                    <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" required>
                                </div>
                                <div class="form-group">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <br>
                                    <input type="radio" id="laki-laki" name="jenis_kelamin" value="Laki-laki" required>
                                    <label for="laki-laki">Laki-laki</label>
                                    <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" required>
                                    <label for="perempuan">Perempuan</label>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diagnosa" class="form-label">Diagnosa</label>
                                    <textarea class="form-control" id="diagnosa" name="diagnosa" rows="4" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_periksa" class="form-label">Tanggal Periksa</label>
                                    <input type="date" class="form-control" id="tanggal_periksa" name="tanggal_periksa" required>
                                </div>
                                <div class="form-group">
                                    <label for="dokter" class="form-label">Dokter Pemeriksa</label>
                                    <input type="text" class="form-control" id="dokter" name="dokter" required>
                                </div>
                                <div class="form-group">
                                    <label for="foto" class="form-label">Foto/Scan Dokumen</label>
                                    <input type="file" class="form-control" id="foto" name="foto" required>
                                    <br>
                                    <img src="#" alt="Preview Foto" id="previewImg" style="max-width: 200px; max-height: 200px; display: none;">
                                </div>
                            </div>
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="rekam_medis.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('foto').addEventListener('change', function(event) {
            const [file] = event.target.files;
            if (file) {
                const previewImg = document.getElementById('previewImg');
                previewImg.src = URL.createObjectURL(file);
                previewImg.style.display = 'block';
            }
        });
    </script>
    <?php include 'partials/footer.php';
?>
