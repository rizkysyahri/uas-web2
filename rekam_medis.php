<?php include 'partials/header.php';
?>
    <div class="main-content py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mt-2">
                    <header class="py-2">
                        <h3>Rekam Medis</h3>
                        <div class="text-end">
                            <a href="tambah.php" class="btn btn-primary">Tambah Data</a>
                            <a href="cetak_pdf.php" class="btn btn-success" target="_blank">Cetak PDF</a>
                        </div>
                    </header>
                    <table class="table table-bordered" id="tabel_rekam_medis">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>No. RM</th>
                                <th>Nama Pasien</th>
                                <th>Jenis Kelamin</th>
                                <th>Diagnosa</th>
                                <th>Tgl Periksa</th>
                                <th>Dokter</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                include 'koneksi.php';
                                $query = "SELECT * FROM tb_rekam_medis ORDER BY id DESC";
                                $result = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                    <td>".$no++."</td>
                                    <td><img src='uploads/".$row['foto']."' alt='Gambar' width='100' /></td>
                                    <td>".$row['no_rm']."</td>
                                    <td>".$row['nama_pasien']."</td>
                                    <td>".$row['jenis_kelamin']."</td>
                                    <td>".$row['diagnosa']."</td>
                                    <td>".$row['tanggal_periksa']."</td>
                                    <td>".$row['dokter']."</td>
                                    <td>
                                    <a href='detail.php?id=" .$row['id']. "' class='btn btn-info'>Detail</a>
                                    <a href='edit.php?id=" .$row['id']. "' class='btn btn-warning'>Edit</a>
                                    <a href='hapus.php?id=" .$row['id']. "' class='btn btn-danger'>Delete</a>
                                    </td>
                                    </tr>";
                                }
                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#tabel_rekam_medis').dataTable();
        })
    </script>
    <?php include 'partials/footer.php';
?>
