<?php
declare(strict_types=1);

error_reporting(0);
@ini_set('display_errors', '0');
@ini_set('zlib.output_compression', 'Off');

require_once __DIR__ . '/config.php';

while (ob_get_level() > 0) {
    ob_end_clean();
}

$saw = hitungSAW($pdo);
$alternatif = $saw['alternatif'];
$kriteria = $saw['kriteria'];
$kritCount = count($kriteria);
$totalCols = max(8, 4 + $kritCount);

$filename = 'laporan-spk-saw-laptop-' . date('Ymd-His') . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

$colWidths = [];
for ($i = 0; $i < $totalCols; $i++) {
    if ($i === 0) {
        $colWidths[] = 82;
    } elseif ($i === 1) {
        $colWidths[] = 220;
    } elseif ($i === $totalCols - 2) {
        $colWidths[] = 128;
    } elseif ($i === $totalCols - 1) {
        $colWidths[] = 112;
    } else {
        $colWidths[] = 132;
    }
}

$thNavy = 'background:#0f2b40;color:#ffffff;font-weight:bold;border:1px solid #0f2b40;padding:8px 6px;vertical-align:middle;';
$tdBase = 'border:1px solid #cbd5e1;padding:6px 8px;vertical-align:middle;color:#0f172a;';
$tdSum = 'background:#eef2f7;border:1px solid #94a3b8;padding:6px 8px;font-weight:bold;color:#0f172a;vertical-align:middle;';
$tdTop = 'background:#e6f7f5;border:1px solid #5eead4;padding:6px 8px;font-weight:bold;color:#0f172a;vertical-align:middle;';
$tdSec = 'background:#dbeafe;color:#0f2b40;font-weight:bold;font-size:11pt;border:1px solid #93c5fd;padding:7px 8px;text-align:left;';
$tdSpacer = 'border:none;height:14px;background:#ffffff;';
$txtFmt = "mso-number-format:'\\@';";
$decFmt = "mso-number-format:'0\\.0000';";

echo "\xEF\xBB\xBF";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan SPK Pemilihan Laptop Terbaik - Metode SAW</title>
</head>
<body style="font-family:Calibri, Arial, sans-serif;font-size:10pt;color:#0f172a;">
<table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-family:Calibri, Arial, sans-serif;font-size:10pt;">
    <colgroup>
        <?php foreach ($colWidths as $w): ?>
            <col width="<?= $w ?>" style="width:<?= $w ?>px;">
        <?php endforeach; ?>
    </colgroup>

    <!-- JUDUL LAPORAN -->
    <tr>
        <td colspan="<?= $totalCols ?>" style="background:#0f2b40;color:#ffffff;font-size:15pt;font-weight:bold;text-align:center;padding:12px 10px;border:1px solid #0f2b40;">
            LAPORAN HASIL SISTEM PENDUKUNG KEPUTUSAN (SPK)
        </td>
    </tr>
    <tr>
        <td colspan="<?= $totalCols ?>" style="background:#134e5e;color:#ffffff;font-size:10.5pt;text-align:center;padding:6px 10px;border:1px solid #134e5e;">
            Studi Kasus: Pemilihan Laptop Terbaik | Metode: Simple Additive Weighting (SAW) | Tanggal Export: <?= e(date('d-m-Y H:i') . ' WITA') ?>
        </td>
    </tr>
    <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>

    <!-- REKOMENDASI TERBAIK -->
    <?php if ($saw['terbaik'] !== null): ?>
        <tr>
            <td colspan="<?= $totalCols - 2 ?>" style="background:#e6f7f5;border:1px solid #0f766e;padding:9px 12px;vertical-align:middle;">
                <span style="color:#0f766e;font-weight:bold;font-size:9pt;">REKOMENDASI TERBAIK (PERINGKAT #1)</span><br>
                <span style="color:#0f172a;font-weight:bold;font-size:12.5pt;"><?= e($saw['terbaik']['kode'] . ' - ' . $saw['terbaik']['nama']) ?></span><br>
                <span style="color:#475569;font-size:9.5pt;"><?= e($saw['terbaik']['keterangan'] !== '' ? $saw['terbaik']['keterangan'] : 'Alternatif dengan nilai preferensi tertinggi.') ?></span>
            </td>
            <td colspan="2" style="background:#0f766e;color:#ffffff;border:1px solid #0f766e;padding:9px 10px;text-align:center;vertical-align:middle;">
                <span style="font-size:8.5pt;font-weight:bold;">SKOR PREFERENSI (V)</span><br>
                <span style="font-size:16pt;font-weight:bold;<?= $decFmt ?>"><?= fmtDec($saw['terbaik']['skor']) ?></span>
            </td>
        </tr>
        <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>
    <?php endif; ?>

    <!-- A. DATA KRITERIA & BOBOT -->
    <tr>
        <td colspan="<?= $totalCols ?>" style="<?= $tdSec ?>">A. Data Kriteria, Atribut, dan Pembobotan</td>
    </tr>
    <tr>
        <th style="<?= $thNavy ?>text-align:center;">Kode</th>
        <th colspan="<?= $totalCols - 7 ?>" style="<?= $thNavy ?>text-align:left;">Nama Kriteria</th>
        <th style="<?= $thNavy ?>text-align:center;">Atribut</th>
        <th style="<?= $thNavy ?>text-align:center;">Satuan</th>
        <th style="<?= $thNavy ?>text-align:right;">Bobot Awal (w)</th>
        <th style="<?= $thNavy ?>text-align:right;">Bobot Normal (w norm)</th>
        <th style="<?= $thNavy ?>text-align:right;">Persentase</th>
        <th style="<?= $thNavy ?>text-align:center;">Rumus Normalisasi</th>
    </tr>
    <?php foreach ($kriteria as $idx => $k):
        $kid = (int)$k['id'];
        $bg = $idx % 2 === 1 ? 'background:#f8fafc;' : 'background:#ffffff;';
        $rumus = $k['atribut'] === 'benefit' ? 'xij / max(xj)' : 'min(xj) / xij';
        ?>
        <tr>
            <td style="<?= $tdBase . $bg ?>text-align:center;font-weight:bold;<?= $txtFmt ?>"><?= e($k['kode']) ?></td>
            <td colspan="<?= $totalCols - 7 ?>" style="<?= $tdBase . $bg ?>text-align:left;"><?= e($k['nama']) ?></td>
            <td style="<?= $tdBase . $bg ?>text-align:center;font-weight:bold;color:<?= $k['atribut'] === 'benefit' ? '#166534' : '#991b1b' ?>;"><?= strtoupper(e($k['atribut'])) ?></td>
            <td style="<?= $tdBase . $bg ?>text-align:center;<?= $txtFmt ?>"><?= e($k['satuan'] !== '' ? $k['satuan'] : '-') ?></td>
            <td style="<?= $tdBase . $bg ?>text-align:right;"><?= e(fmtInput($k['bobot'])) ?></td>
            <td style="<?= $tdBase . $bg ?>text-align:right;<?= $decFmt ?>"><?= fmtDec($saw['bobotNorm'][$kid]) ?></td>
            <td style="<?= $tdBase . $bg ?>text-align:right;"><?= number_format($saw['bobotNorm'][$kid] * 100, 2, '.', '') ?>%</td>
            <td style="<?= $tdBase . $bg ?>text-align:center;<?= $txtFmt ?>"><?= $rumus ?></td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="<?= $totalCols - 4 ?>" style="<?= $tdSum ?>text-align:right;">TOTAL</td>
        <td style="<?= $tdSum ?>text-align:right;"><?= e(fmtInput($saw['totalBobot'])) ?></td>
        <td style="<?= $tdSum ?>text-align:right;<?= $decFmt ?>">1.0000</td>
        <td style="<?= $tdSum ?>text-align:right;">100.00%</td>
        <td style="<?= $tdSum ?>text-align:center;">-</td>
    </tr>
    <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>

    <!-- B. MATRIKS KEPUTUSAN (X) -->
    <?php if ($kritCount > 0 && count($alternatif) > 0):
        $tailSpan = $totalCols - 2 - $kritCount;
        ?>
        <tr>
            <td colspan="<?= $totalCols ?>" style="<?= $tdSec ?>">B. Matriks Keputusan Awal (X) dan Nilai Acuan Max / Min</td>
        </tr>
        <tr>
            <th style="<?= $thNavy ?>text-align:center;">Kode</th>
            <th style="<?= $thNavy ?>text-align:left;">Nama Alternatif</th>
            <?php foreach ($kriteria as $k): ?>
                <th style="<?= $thNavy ?>text-align:center;white-space:normal;">
                    <?= e($k['kode'] . ' - ' . $k['nama']) ?><br>
                    <span style="font-weight:normal;font-size:8.5pt;">(<?= strtoupper(e($k['atribut'])) ?>)</span>
                </th>
            <?php endforeach; ?>
            <th colspan="<?= $tailSpan ?>" style="<?= $thNavy ?>text-align:left;">Keterangan</th>
        </tr>
        <?php foreach ($alternatif as $idx => $a):
            $aid = (int)$a['id'];
            $bg = $idx % 2 === 1 ? 'background:#f8fafc;' : 'background:#ffffff;';
            ?>
            <tr>
                <td style="<?= $tdBase . $bg ?>text-align:center;font-weight:bold;<?= $txtFmt ?>"><?= e($a['kode']) ?></td>
                <td style="<?= $tdBase . $bg ?>text-align:left;"><?= e($a['nama']) ?></td>
                <?php foreach ($kriteria as $k): $kid = (int)$k['id']; ?>
                    <td style="<?= $tdBase . $bg ?>text-align:right;"><?= isset($saw['matriks'][$aid][$kid]) ? e(fmtInput($saw['matriks'][$aid][$kid])) : '-' ?></td>
                <?php endforeach; ?>
                <td colspan="<?= $tailSpan ?>" style="<?= $tdBase . $bg ?>text-align:left;"><?= e(($a['keterangan'] ?? '') !== '' ? $a['keterangan'] : '-') ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="2" style="<?= $tdSum ?>text-align:left;">Nilai Acuan (Max untuk Benefit / Min untuk Cost)</td>
            <?php foreach ($kriteria as $k): $kid = (int)$k['id']; ?>
                <td style="<?= $tdSum ?>text-align:right;">
                    <?= $k['atribut'] === 'benefit' ? 'Max: ' . e(fmtInput($saw['maxVal'][$kid])) : 'Min: ' . e(fmtInput($saw['minVal'][$kid])) ?>
                </td>
            <?php endforeach; ?>
            <td colspan="<?= $tailSpan ?>" style="<?= $tdSum ?>text-align:center;">-</td>
        </tr>
        <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>

        <!-- C. MATRIKS NORMALISASI (R) -->
        <tr>
            <td colspan="<?= $totalCols ?>" style="<?= $tdSec ?>">C. Matriks Normalisasi (R)</td>
        </tr>
        <tr>
            <th style="<?= $thNavy ?>text-align:center;">Kode</th>
            <th style="<?= $thNavy ?>text-align:left;">Nama Alternatif</th>
            <?php foreach ($kriteria as $k): ?>
                <th style="<?= $thNavy ?>text-align:center;white-space:normal;">
                    <?= e($k['kode'] . ' - ' . $k['nama']) ?><br>
                    <span style="font-weight:normal;font-size:8.5pt;">(<?= strtoupper(e($k['atribut'])) ?>)</span>
                </th>
            <?php endforeach; ?>
            <th colspan="<?= $tailSpan ?>" style="<?= $thNavy ?>text-align:center;">Status Nilai</th>
        </tr>
        <?php foreach ($alternatif as $idx => $a):
            $aid = (int)$a['id'];
            $bg = $idx % 2 === 1 ? 'background:#f8fafc;' : 'background:#ffffff;';
            $lengkap = true;
            foreach ($kriteria as $k) {
                $kid = (int)$k['id'];
                if (!isset($saw['matriks'][$aid][$kid]) || $saw['matriks'][$aid][$kid] <= 0) {
                    $lengkap = false;
                    break;
                }
            }
            ?>
            <tr>
                <td style="<?= $tdBase . $bg ?>text-align:center;font-weight:bold;<?= $txtFmt ?>"><?= e($a['kode']) ?></td>
                <td style="<?= $tdBase . $bg ?>text-align:left;"><?= e($a['nama']) ?></td>
                <?php foreach ($kriteria as $k): $kid = (int)$k['id']; ?>
                    <td style="<?= $tdBase . $bg ?>text-align:right;<?= $decFmt ?>"><?= fmtDec($saw['normalisasi'][$aid][$kid]) ?></td>
                <?php endforeach; ?>
                <td colspan="<?= $tailSpan ?>" style="<?= $tdBase . $bg ?>text-align:center;color:<?= $lengkap ? '#166534' : '#92400e' ?>;"><?= $lengkap ? 'Lengkap' : 'Belum Lengkap' ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>

        <!-- D. PERKALIAN TERBOBOT (w x r) & TOTAL SKOR (V) -->
        <?php $altSpanD = $totalCols - 3 - $kritCount; ?>
        <tr>
            <td colspan="<?= $totalCols ?>" style="<?= $tdSec ?>">D. Perkalian Terbobot (w norm x r) dan Total Skor Preferensi (V)</td>
        </tr>
        <tr>
            <th style="<?= $thNavy ?>text-align:center;">Kode</th>
            <th colspan="<?= $altSpanD ?>" style="<?= $thNavy ?>text-align:left;">Nama Alternatif</th>
            <?php foreach ($kriteria as $k): ?>
                <th style="<?= $thNavy ?>text-align:center;white-space:normal;">
                    <?= e($k['kode'] . ' x w') ?><br>
                    <span style="font-weight:normal;font-size:8.5pt;">(w = <?= fmtDec($saw['bobotNorm'][(int)$k['id']]) ?>)</span>
                </th>
            <?php endforeach; ?>
            <th style="<?= $thNavy ?>text-align:right;">Total Skor (V)</th>
            <th style="<?= $thNavy ?>text-align:center;">Peringkat</th>
        </tr>
        <?php foreach ($saw['ranking'] as $idx => $r):
            $aid = (int)$r['id'];
            $st = $r['peringkat'] === 1 ? $tdTop : ($tdBase . ($idx % 2 === 1 ? 'background:#f8fafc;' : 'background:#ffffff;'));
            ?>
            <tr>
                <td style="<?= $st ?>text-align:center;font-weight:bold;<?= $txtFmt ?>"><?= e($r['kode']) ?></td>
                <td colspan="<?= $altSpanD ?>" style="<?= $st ?>text-align:left;"><?= e($r['nama']) ?></td>
                <?php foreach ($kriteria as $k): $kid = (int)$k['id']; ?>
                    <td style="<?= $st ?>text-align:right;<?= $decFmt ?>"><?= fmtDec($saw['terbobot'][$aid][$kid]) ?></td>
                <?php endforeach; ?>
                <td style="<?= $st ?>text-align:right;font-weight:bold;<?= $decFmt ?>"><?= fmtDec($r['skor']) ?></td>
                <td style="<?= $st ?>text-align:center;font-weight:bold;<?= $txtFmt ?>">#<?= (int)$r['peringkat'] ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>
    <?php endif; ?>

    <!-- E. HASIL PERANGKINGAN AKHIR -->
    <tr>
        <td colspan="<?= $totalCols ?>" style="<?= $tdSec ?>">E. Hasil Perangkingan Akhir dan Status Rekomendasi</td>
    </tr>
    <tr>
        <th style="<?= $thNavy ?>text-align:center;">Peringkat</th>
        <th style="<?= $thNavy ?>text-align:left;">Nama Alternatif</th>
        <th style="<?= $thNavy ?>text-align:center;">Kode</th>
        <th colspan="<?= $totalCols - 5 ?>" style="<?= $thNavy ?>text-align:left;">Keterangan Spesifikasi</th>
        <th style="<?= $thNavy ?>text-align:right;">Skor Akhir (V)</th>
        <th style="<?= $thNavy ?>text-align:center;">Status</th>
    </tr>
    <?php foreach ($saw['ranking'] as $idx => $r):
        $st = $r['peringkat'] === 1 ? $tdTop : ($tdBase . ($idx % 2 === 1 ? 'background:#f8fafc;' : 'background:#ffffff;'));
        ?>
        <tr>
            <td style="<?= $st ?>text-align:center;font-weight:bold;<?= $txtFmt ?>">#<?= (int)$r['peringkat'] ?></td>
            <td style="<?= $st ?>text-align:left;"><?= e($r['nama']) ?></td>
            <td style="<?= $st ?>text-align:center;font-weight:bold;<?= $txtFmt ?>"><?= e($r['kode']) ?></td>
            <td colspan="<?= $totalCols - 5 ?>" style="<?= $st ?>text-align:left;"><?= e($r['keterangan'] !== '' ? $r['keterangan'] : '-') ?></td>
            <td style="<?= $st ?>text-align:right;font-weight:bold;<?= $decFmt ?>"><?= fmtDec($r['skor']) ?></td>
            <td style="<?= $st ?>text-align:center;"><?= $r['peringkat'] === 1 ? 'Rekomendasi Terbaik' : 'Kandidat' ?></td>
        </tr>
    <?php endforeach; ?>

    <?php if ($saw['terbaik'] !== null): ?>
        <tr><td colspan="<?= $totalCols ?>" style="<?= $tdSpacer ?>"></td></tr>
        <tr>
            <td colspan="<?= $totalCols ?>" style="background:#f8fafc;border:1px solid #cbd5e1;padding:10px 12px;text-align:left;font-size:10pt;">
                <b>Kesimpulan:</b> Berdasarkan perhitungan metode Simple Additive Weighting (SAW), alternatif terbaik yang direkomendasikan adalah
                <b><?= e($saw['terbaik']['kode'] . ' - ' . $saw['terbaik']['nama']) ?></b> dengan nilai preferensi sebesar
                <b><?= fmtDec($saw['terbaik']['skor']) ?></b>.
            </td>
        </tr>
    <?php endif; ?>
</table>
</body>
</html>