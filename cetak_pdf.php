<?php
    require_once 'dompdf/autoload.inc.php';
    include 'koneksi.php';

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('isRemotedEnable', true);
    $options->set('chroot', __DIR__);

    $dompdf = new Dompdf($options);

    ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekam Medis</title>

    <style>
        body {
            font-family: Arial, Helvetica ,sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0d9488;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #0d9488;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 11px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #a7d6d1;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle
        }

        th {
            background-color: #0d9488;
            color: #fff;
            font-weight: bold;
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background-color: #f0faf9;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Rekam Medis</h2>
        <p>Dicetak pada  : <?= date('d-m-Y H:i') ?></p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">No. RM</th>
                <th width="17%">Nama Pasien</th>
                <th width="10%">Jenis Kelamin</th>
                <th width="10%">Tgl Lahir</th>
                <th width="23%">Diagnosa</th>
                <th width="10%">Tgl Periksa</th>
                <th width="15%">Dokter</th>
            </tr>
        </thead>
        <tbody>
                            <?php
                                $query = "SELECT * FROM tb_rekam_medis ORDER BY id";
                                $result = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                    <td>".$no++."</td>
                                    <td>".$row['no_rm']."</td>
                                    <td>".$row['nama_pasien']."</td>
                                    <td>".$row['jenis_kelamin']."</td>
                                    <td>".$row['tanggal_lahir']."</td>
                                    <td>".$row['diagnosa']."</td>
                                    <td>".$row['tanggal_periksa']."</td>
                                    <td>".$row['dokter']."</td>
                                    </tr>";
                                }
                            ?>
                        </tbody>
    </table>
</body>
</html>
<?php
    $html = ob_get_clean();
    $dompdf->loadhtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream('Data_Rekam_Medis.pdf', array("Attachment" => false));
?>
