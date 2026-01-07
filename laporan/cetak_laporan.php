<?php
include "../config/koneksi.php";

// Set zona waktu agar sesuai dengan waktu setempat
date_default_timezone_set('Asia/Jakarta');

$tgl_cetak = date('d F Y');
$waktu_cetak = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan_Pendapatan_Parkir_<?= date('dmy') ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background: #f5f5f5; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Area Kertas Laporan */
        .report-paper {
            background: white;
            width: 210mm; 
            min-height: 297mm;
            margin: 20px auto;
            padding: 20mm;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .table {
            font-size: 13px;
        }

        .table th {
            background-color: #f8f9fa !important;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            /* Memperbaiki warning kuning pada CSS */
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .line-bold {
            border-top: 3px solid #000;
            margin-top: 5px;
        }

        .line-thin {
            border-top: 1px solid #000;
            margin-top: 2px;
            margin-bottom: 20px;
        }

        /* Pengaturan Cetak */
        @media print {
            body { background: white; margin: 0; }
            .report-paper { 
                box-shadow: none; 
                margin: 0; 
                width: 100%; 
                padding: 10mm;
            }
            .no-print { display: none !important; }
            .table th { background-color: #f8f9fa !important; }
        }
    </style>
</head>
<body>

<div class="report-paper">
    <div class="text-center">
        <h2 class="fw-bold mb-0">PARKLY SMART SYSTEM</h2>
        <p class="mb-0">Manajemen Parkir Terpadu Mall Center Jakarta</p>
        <small class="text-muted">Jl. Boulevard Gading Raya No. 12, Jakarta Utara 14240</small>
        <div class="line-bold"></div>
        <div class="line-thin"></div>
        <h5 class="fw-bold mt-3 text-uppercase">Laporan Rekapitulasi Pendapatan Parkir</h5>
        <p class="small text-muted">Periode Data: s/d <?= $tgl_cetak ?></p>
    </div>

    <div class="table-responsive mt-4">
        <table class="table table-bordered align-middle">
            <thead class="text-center">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>No. Polisi</th>
                    <th>Jenis</th>
                    <th style="width: 20%;">Biaya</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_semua = 0;
                $q = mysqli_query($koneksi, "SELECT p.*, k.nomor_polisi, k.jenis_kendaraan 
                                             FROM parkir p 
                                             JOIN kendaraan k ON p.id_kendaraan = k.id_kendaraan 
                                             WHERE p.jam_keluar IS NOT NULL
                                             ORDER BY p.jam_keluar DESC");
                
                if(mysqli_num_rows($q) == 0) {
                    echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Tidak ada data transaksi selesai.</td></tr>";
                }

                while($d = mysqli_fetch_assoc($q)){
                    $total_semua += $d['biaya'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center small"><?= date('d/m/Y H:i', strtotime($d['jam_masuk'])) ?></td>
                    <td class="text-center small"><?= date('d/m/Y H:i', strtotime($d['jam_keluar'])) ?></td>
                    <td class="fw-bold text-center"><?= strtoupper($d['nomor_polisi']) ?></td>
                    <td class="text-center"><?= $d['jenis_kendaraan'] ?></td>
                    <td class="text-end pe-3 fw-bold">Rp <?= number_format($d['biaya'], 0, ',', '.') ?></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr class="table-secondary">
                    <td colspan="5" class="text-end fw-bold py-3">GRAND TOTAL PENDAPATAN</td>
                    <td class="text-end pe-3 fw-bold py-3 text-primary" style="font-size: 15px;">
                        Rp <?= number_format($total_semua, 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-5 row justify-content-between">
        <div class="col-4 text-center">
            <p class="mb-5">Petugas Operasional,</p>
            <div style="height: 60px;"></div>
            <p class="fw-bold mb-0">( ____________________ )</p>
            <small class="text-muted">Staff On Duty</small>
        </div>
        <div class="col-4 text-center">
            <p class="mb-5">Mengetahui, Manager,</p>
            <div style="height: 60px;"></div>
            <p class="fw-bold mb-0">( ____________________ )</p>
            <small class="text-muted">Operations Manager</small>
        </div>
    </div>

    <div class="mt-5 pt-5">
        <div class="d-flex justify-content-between small text-muted border-top pt-2">
            <span>Sistem Parkly - Dicetak pada <?= $tgl_cetak ?> pukul <?= $waktu_cetak ?></span>
            <span>Halaman 1 dari 1</span>
        </div>
    </div>
</div>

<div class="no-print position-fixed bottom-0 end-0 m-4">
    <div class="card shadow-lg p-3 border-0 rounded-4">
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-light rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-2"></i>Cetak Laporan
            </button>
        </div>
    </div>
</div>

</body>
</html>