<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Surat</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            line-height: 1.6;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .header h2,
        .header h3 {
            margin: 0;
        }

        .content {
            margin-bottom: 50px;
        }

        .footer {
            text-align: right;
            margin-top: 50px;
        }

        .ttd {
            height: 80px;
        }

        @media print {
            body {
                padding: 0;
            }

            button {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <h3>PEMERINTAH KABUPATEN FAKFAK</h3>
        <h2>PUSKESMAS FAKFAK TENGAH</h2>
        <p>Jl. Jenderal Sudirman No. 123, Fakfak, Papua Barat</p>
    </div>

    <div class="content">
        <?php if ($type == 'sakit'): ?>
            <h3 style="text-align: center; text-decoration: underline;">SURAT KETERANGAN SAKIT</h3>
            <br>
            <p>Yang bertanda tangan di bawah ini, Dokter Puskesmas Fakfak Tengah menerangkan bahwa:</p>
            <table>
                <tr>
                    <td width="150">Nama</td>
                    <td>: <strong>
                            <?= $pasien['nama'] ?>
                        </strong></td>
                </tr>
                <tr>
                    <td>Umur</td>
                    <td>:
                        <?= date_diff(date_create($pasien['tgl_lahir']), date_create('today'))->y ?> Tahun
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:
                        <?= $pasien['alamat'] ?>
                    </td>
                </tr>
            </table>
            <br>
            <p>Berdasarkan hasil pemeriksaan, pasien tersebut sedang sakit dan perlu beristirahat selama <strong>
                    <?= $data['lama'] ?>
                </strong> hari, terhitung mulai tanggal
                <?= date('d-m-Y', strtotime($data['tgl_mulai'])) ?>.
            </p>
            <p>Diagnosa:
                <?= $data['keterangan'] ?>
            </p>

        <?php elseif ($type == 'sehat'): ?>
            <h3 style="text-align: center; text-decoration: underline;">SURAT KETERANGAN BERBADAN SEHAT</h3>
            <br>
            <p>Yang bertanda tangan di bawah ini, Dokter Puskesmas Fakfak Tengah menerangkan bahwa:</p>
            <table>
                <tr>
                    <td width="150">Nama</td>
                    <td>: <strong>
                            <?= $pasien['nama'] ?>
                        </strong></td>
                </tr>
                <tr>
                    <td>Umur</td>
                    <td>:
                        <?= date_diff(date_create($pasien['tgl_lahir']), date_create('today'))->y ?> Tahun
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:
                        <?= $pasien['alamat'] ?>
                    </td>
                </tr>
                <tr>
                    <td>Berat Badan</td>
                    <td>:
                        <?= $data['bb'] ?> Kg
                    </td>
                </tr>
                <tr>
                    <td>Tinggi Badan</td>
                    <td>:
                        <?= $data['tb'] ?> Cm
                    </td>
                </tr>
                <tr>
                    <td>Gol. Darah</td>
                    <td>:
                        <?= $data['gol_darah'] ?>
                    </td>
                </tr>
            </table>
            <br>
            <p>Pada hari ini telah diperiksa kesehatannya dan dinyatakan <strong>SEHAT</strong>.</p>
            <p>Surat ini dibuat untuk keperluan: <strong>
                    <?= $data['keperluan'] ?>
                </strong>.</p>

        <?php elseif ($type == 'rujukan'): ?>
            <h3 style="text-align: center; text-decoration: underline;">SURAT RUJUKAN</h3>
            <br>
            <p>Kepada Yth. Dokter Poli/IGD<br><strong>
                    <?= $data['tujuan'] ?>
                </strong><br>Di Tempat</p>
            <br>
            <p>Mohon pemeriksaan dan penanganan lebih lanjut terhadap pasien:</p>
            <table>
                <tr>
                    <td width="150">Nama</td>
                    <td>: <strong>
                            <?= $pasien['nama'] ?>
                        </strong></td>
                </tr>
                <tr>
                    <td>Umur</td>
                    <td>:
                        <?= date_diff(date_create($pasien['tgl_lahir']), date_create('today'))->y ?> Tahun
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:
                        <?= $pasien['alamat'] ?>
                    </td>
                </tr>
            </table>
            <br>
            <p><strong>Diagnosa Sementara:</strong>
                <?= $data['diagnosa'] ?>
            </p>
            <p><strong>Alasan Rujukan:</strong>
                <?= $data['alasan'] ?>
            </p>
            <br>
            <p>Demikian, atas kerjasamanya kami ucapkan terima kasih.</p>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p>Fakfak,
            <?= date('d F Y') ?>
        </p>
        <p>Dokter Pemeriksa,</p>
        <?php if (!empty($nama_poli)): ?>
            <p style="margin-top: -10px; font-size: 14px; font-style: italic;">
                (<?= str_replace('Poli ', 'Unit ', $nama_poli) ?>)
            </p>
        <?php endif; ?>
        <div class="ttd"></div>
        <p><strong>
                <?= $_SESSION['fullname'] ?? '...........................' ?>
            </strong></p>
    </div>

</body>

</html>