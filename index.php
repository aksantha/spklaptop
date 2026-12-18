<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function svgIcon(string $name): string
{
    $icons = [
        'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 10v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V10"/></svg>',
        'laptop' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>',
        'sliders' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
        'scale' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2.5 6a3 3 0 0 0 5 0L5 7z"/><path d="M19 7l-2.5 6a3 3 0 0 0 5 0L19 7z"/><path d="M8 21h8"/></svg>',
        'grid' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
        'calc' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="11" x2="8.01" y2="11"/><line x1="12" y1="11" x2="12.01" y2="11"/><line x1="16" y1="11" x2="16.01" y2="11"/><line x1="8" y1="15" x2="8.01" y2="15"/><line x1="12" y1="15" x2="12.01" y2="15"/><line x1="16" y1="15" x2="16.01" y2="15"/><line x1="8" y1="19" x2="12" y2="19"/></svg>',
        'file' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>',
        'download' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
        'menu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'refresh' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>',
        'bell' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
        'moon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>',
        'expand' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>',
        'user' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'award' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>',
        'printer' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>',
    ];
    return $icons[$name] ?? '';
}

// ==================== EXPORT CSV (RAPI & PHP 8.4 SAFE) ====================
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    error_reporting(0);
    @ini_set('display_errors', '0');
    @ini_set('zlib.output_compression', 'Off');
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    $saw = hitungSAW($pdo);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-spk-saw-laptop-' . date('Ymd-His') . '.csv"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');

    $out = fopen('php://output', 'w');
    // UTF-8 BOM + delimiter ';' agar kolom terpisah otomatis di Excel Indonesia
    fwrite($out, "\xEF\xBB\xBF");

    $csv = static function (array $fields) use ($out): void {
        fputcsv($out, $fields, ';', '"', '');
    };

    $csv(['LAPORAN HASIL SISTEM PENDUKUNG KEPUTUSAN (SPK)']);
    $csv(['Studi Kasus', 'Pemilihan Laptop Terbaik']);
    $csv(['Metode', 'Simple Additive Weighting (SAW)']);
    $csv(['Tanggal Export', date('d-m-Y H:i') . ' WITA']);
    $csv(['Jumlah Alternatif', count($saw['alternatif'])]);
    $csv(['Jumlah Kriteria', count($saw['kriteria'])]);
    if ($saw['terbaik'] !== null) {
        $csv([
            'Rekomendasi Terbaik',
            $saw['terbaik']['kode'] . ' - ' . $saw['terbaik']['nama'],
            'Skor Preferensi (V)',
            fmtDec($saw['terbaik']['skor']),
        ]);
    }
    $csv([]);

    $csv(['A. DATA KRITERIA DAN BOBOT']);
    $csv(['Kode', 'Nama Kriteria', 'Atribut', 'Satuan', 'Bobot Awal', 'Bobot Ternormalisasi', 'Persentase', 'Rumus Normalisasi']);
    foreach ($saw['kriteria'] as $k) {
        $kid = (int)$k['id'];
        $csv([
            $k['kode'],
            $k['nama'],
            strtoupper($k['atribut']),
            ($k['satuan'] ?? '') !== '' ? $k['satuan'] : '-',
            fmtInput($k['bobot']),
            fmtDec($saw['bobotNorm'][$kid]),
            number_format($saw['bobotNorm'][$kid] * 100, 2, '.', '') . '%',
            $k['atribut'] === 'benefit' ? 'xij / max(xj)' : 'min(xj) / xij',
        ]);
    }
    $csv(['', 'TOTAL', '', '', fmtInput($saw['totalBobot']), '1.0000', '100.00%', '-']);
    $csv([]);

    $csv(['B. MATRIKS KEPUTUSAN AWAL (X)']);
    $headX = ['Kode', 'Nama Alternatif'];
    foreach ($saw['kriteria'] as $k) {
        $headX[] = $k['kode'] . ' - ' . $k['nama'] . ' (' . strtoupper($k['atribut']) . ')';
    }
    $headX[] = 'Keterangan';
    $csv($headX);
    foreach ($saw['alternatif'] as $a) {
        $aid = (int)$a['id'];
        $row = [$a['kode'], $a['nama']];
        foreach ($saw['kriteria'] as $k) {
            $kid = (int)$k['id'];
            $row[] = isset($saw['matriks'][$aid][$kid]) ? fmtInput($saw['matriks'][$aid][$kid]) : '-';
        }
        $row[] = ($a['keterangan'] ?? '') !== '' ? $a['keterangan'] : '-';
        $csv($row);
    }
    $rowAcuan = ['', 'Nilai Acuan (Max / Min)'];
    foreach ($saw['kriteria'] as $k) {
        $kid = (int)$k['id'];
        $rowAcuan[] = $k['atribut'] === 'benefit'
            ? 'Max: ' . fmtInput($saw['maxVal'][$kid])
            : 'Min: ' . fmtInput($saw['minVal'][$kid]);
    }
    $rowAcuan[] = '-';
    $csv($rowAcuan);
    $csv([]);

    $csv(['C. MATRIKS NORMALISASI (R)']);
    $headR = ['Kode', 'Nama Alternatif'];
    foreach ($saw['kriteria'] as $k) {
        $headR[] = $k['kode'] . ' - ' . $k['nama'];
    }
    $csv($headR);
    foreach ($saw['alternatif'] as $a) {
        $aid = (int)$a['id'];
        $row = [$a['kode'], $a['nama']];
        foreach ($saw['kriteria'] as $k) {
            $kid = (int)$k['id'];
            $row[] = fmtDec($saw['normalisasi'][$aid][$kid]);
        }
        $csv($row);
    }
    $csv([]);

    $csv(['D. PERKALIAN TERBOBOT (w x r) DAN TOTAL SKOR (V)']);
    $headT = ['Kode', 'Nama Alternatif'];
    foreach ($saw['kriteria'] as $k) {
        $headT[] = $k['kode'] . ' x w (' . fmtDec($saw['bobotNorm'][(int)$k['id']]) . ')';
    }
    $headT[] = 'Total Skor (V)';
    $headT[] = 'Peringkat';
    $csv($headT);
    foreach ($saw['ranking'] as $r) {
        $aid = (int)$r['id'];
        $row = [$r['kode'], $r['nama']];
        foreach ($saw['kriteria'] as $k) {
            $kid = (int)$k['id'];
            $row[] = fmtDec($saw['terbobot'][$aid][$kid]);
        }
        $row[] = fmtDec($r['skor']);
        $row[] = '#' . $r['peringkat'];
        $csv($row);
    }
    $csv([]);

    $csv(['E. HASIL PERANGKINGAN AKHIR']);
    $csv(['Peringkat', 'Kode', 'Nama Alternatif', 'Keterangan Spesifikasi', 'Skor Akhir (V)', 'Status']);
    foreach ($saw['ranking'] as $r) {
        $csv([
            '#' . $r['peringkat'],
            $r['kode'],
            $r['nama'],
            $r['keterangan'] !== '' ? $r['keterangan'] : '-',
            fmtDec($r['skor']),
            $r['peringkat'] === 1 ? 'Rekomendasi Terbaik' : 'Kandidat',
        ]);
    }
    if ($saw['terbaik'] !== null) {
        $csv([]);
        $csv([
            'Kesimpulan',
            'Alternatif terbaik adalah ' . $saw['terbaik']['kode'] . ' - ' . $saw['terbaik']['nama'] . ' dengan skor preferensi ' . fmtDec($saw['terbaik']['skor']),
        ]);
    }

    fclose($out);
    exit;
}

// ==================== PROSES FORM (POST) ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'save_alternatif') {
        $id = (int)($_POST['id'] ?? 0);
        $kode = strtoupper(trim((string)($_POST['kode'] ?? '')));
        $nama = trim((string)($_POST['nama'] ?? ''));
        $ket = trim((string)($_POST['keterangan'] ?? ''));

        if ($kode === '' || $nama === '') {
            setFlash('error', 'Kode dan nama alternatif wajib diisi.');
            redirect('alternatif');
        }

        try {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE alternatif SET kode = ?, nama = ?, keterangan = ? WHERE id = ?');
                $stmt->execute([$kode, $nama, $ket, $id]);
                setFlash('success', "Alternatif {$kode} berhasil diperbarui.");
            } else {
                $stmt = $pdo->prepare('INSERT INTO alternatif (kode, nama, keterangan) VALUES (?, ?, ?)');
                $stmt->execute([$kode, $nama, $ket]);
                setFlash('success', "Alternatif {$kode} berhasil ditambahkan. Silakan lengkapi nilainya di menu Penilaian.");
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                setFlash('error', "Kode alternatif {$kode} sudah digunakan. Gunakan kode lain.");
            } else {
                setFlash('error', 'Gagal menyimpan alternatif: ' . $e->getMessage());
            }
        }
        redirect('alternatif');
    }

    if ($action === 'delete_alternatif') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM alternatif WHERE id = ?');
        $stmt->execute([$id]);
        setFlash('success', 'Alternatif beserta data penilaiannya berhasil dihapus.');
        redirect('alternatif');
    }

    if ($action === 'save_kriteria') {
        $id = (int)($_POST['id'] ?? 0);
        $kode = strtoupper(trim((string)($_POST['kode'] ?? '')));
        $nama = trim((string)($_POST['nama'] ?? ''));
        $atribut = (string)($_POST['atribut'] ?? '');
        $satuan = trim((string)($_POST['satuan'] ?? ''));
        $bobot = parsePositiveNumber($_POST['bobot'] ?? '');

        if ($kode === '' || $nama === '' || !in_array($atribut, ['benefit', 'cost'], true) || $bobot === null) {
            setFlash('error', 'Lengkapi semua kolom kriteria. Atribut harus benefit/cost dan bobot harus lebih dari 0.');
            redirect('kriteria');
        }

        try {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE kriteria SET kode = ?, nama = ?, atribut = ?, bobot = ?, satuan = ? WHERE id = ?');
                $stmt->execute([$kode, $nama, $atribut, $bobot, $satuan, $id]);
                setFlash('success', "Kriteria {$kode} berhasil diperbarui.");
            } else {
                $stmt = $pdo->prepare('INSERT INTO kriteria (kode, nama, atribut, bobot, satuan) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$kode, $nama, $atribut, $bobot, $satuan]);
                setFlash('success', "Kriteria {$kode} berhasil ditambahkan. Silakan lengkapi nilainya di menu Penilaian.");
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                setFlash('error', "Kode kriteria {$kode} sudah digunakan. Gunakan kode lain.");
            } else {
                setFlash('error', 'Gagal menyimpan kriteria: ' . $e->getMessage());
            }
        }
        redirect('kriteria');
    }

    if ($action === 'delete_kriteria') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM kriteria WHERE id = ?');
        $stmt->execute([$id]);
        setFlash('success', 'Kriteria beserta data penilaiannya berhasil dihapus.');
        redirect('kriteria');
    }

    if ($action === 'save_bobot') {
        $bobotMap = $_POST['bobot'] ?? null;
        if (!is_array($bobotMap) || empty($bobotMap)) {
            setFlash('error', 'Tidak ada data bobot untuk disimpan.');
            redirect('bobot');
        }

        foreach ($bobotMap as $kid => $rawVal) {
            if (parsePositiveNumber($rawVal) === null) {
                setFlash('error', 'Semua nilai bobot harus berupa angka lebih dari 0.');
                redirect('bobot');
            }
        }

        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('UPDATE kriteria SET bobot = ? WHERE id = ?');
            foreach ($bobotMap as $kid => $rawVal) {
                $stmt->execute([parsePositiveNumber($rawVal), (int)$kid]);
            }
            $pdo->commit();
            setFlash('success', 'Semua bobot kriteria berhasil diperbarui dan dinormalisasi otomatis.');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            setFlash('error', 'Gagal memperbarui bobot: ' . $e->getMessage());
        }
        redirect('bobot');
    }

    if ($action === 'save_penilaian') {
        $nilaiMap = $_POST['nilai'] ?? null;
        if (!is_array($nilaiMap) || empty($nilaiMap)) {
            setFlash('error', 'Tidak ada data penilaian untuk disimpan.');
            redirect('penilaian');
        }

        foreach ($nilaiMap as $aid => $kMap) {
            if (!is_array($kMap)) {
                continue;
            }
            foreach ($kMap as $kid => $rawVal) {
                if (parsePositiveNumber($rawVal) === null) {
                    setFlash('error', 'Semua nilai penilaian wajib diisi angka lebih dari 0.');
                    redirect('penilaian');
                }
            }
        }

        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                'INSERT INTO penilaian (id_alternatif, id_kriteria, nilai)
                 VALUES (:a, :k, :n)
                 ON DUPLICATE KEY UPDATE nilai = :n2'
            );
            foreach ($nilaiMap as $aid => $kMap) {
                if (!is_array($kMap)) {
                    continue;
                }
                foreach ($kMap as $kid => $rawVal) {
                    $num = parsePositiveNumber($rawVal);
                    $stmt->execute([
                        ':a' => (int)$aid,
                        ':k' => (int)$kid,
                        ':n' => $num,
                        ':n2' => $num,
                    ]);
                }
            }
            $pdo->commit();
            setFlash('success', 'Semua data penilaian berhasil disimpan dan hasil SAW otomatis diperbarui.');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            setFlash('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
        redirect('penilaian');
    }
}

// ==================== ROUTING & DATA ====================
$allowedPages = ['dashboard', 'alternatif', 'kriteria', 'bobot', 'penilaian', 'perhitungan', 'laporan'];
$page = (string)($_GET['page'] ?? 'dashboard');
if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}

$flash = getFlash();
$saw = hitungSAW($pdo);
$editAlt = null;
$editKrit = null;

if ($page === 'alternatif' && isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM alternatif WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editAlt = $stmt->fetch() ?: null;
}

if ($page === 'kriteria' && isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM kriteria WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editKrit = $stmt->fetch() ?: null;
}

$jmlBenefit = 0;
$jmlCost = 0;
foreach ($saw['kriteria'] as $k) {
    if ($k['atribut'] === 'benefit') {
        $jmlBenefit++;
    } else {
        $jmlCost++;
    }
}

$pageMeta = [
    'dashboard' => ['tag' => 'Ruang Kendali SPK', 'title' => 'Selamat datang, <span>Admin SPK</span>', 'desc' => 'Kelola alternatif laptop, kriteria benefit/cost, pembobotan, penilaian, perhitungan SAW, dan laporan dalam satu dashboard yang tertata.'],
    'alternatif' => ['tag' => 'Data Master', 'title' => 'Kelola <span>Alternatif</span>', 'desc' => 'Tambah, ubah, atau hapus kandidat laptop yang dibandingkan dalam proses seleksi metode SAW.'],
    'kriteria' => ['tag' => 'Data Master', 'title' => 'Kelola <span>Kriteria</span>', 'desc' => 'Atur daftar kriteria beserta atribut Benefit (makin besar makin baik) dan Cost (makin kecil makin baik).'],
    'bobot' => ['tag' => 'Data Master', 'title' => 'Pengaturan <span>Bobot Kriteria</span>', 'desc' => 'Ubah tingkat kepentingan tiap kriteria secara bebas; sistem menormalisasi otomatis hingga total bernilai 1.0000.'],
    'penilaian' => ['tag' => 'Matriks Keputusan', 'title' => 'Input <span>Data Penilaian</span>', 'desc' => 'Masukkan skor atau spesifikasi nyata setiap laptop terhadap seluruh kriteria penilaian (> 0).'],
    'perhitungan' => ['tag' => 'Analisis Metode SAW', 'title' => 'Hasil <span>Perhitungan &amp; Ranking</span>', 'desc' => 'Transparansi tahapan normalisasi bobot, matriks keputusan (X), matriks normalisasi (R), hingga skor preferensi akhir (V).'],
    'laporan' => ['tag' => 'Dokumen Siap Unduh', 'title' => 'Laporan <span>Hasil Keputusan</span>', 'desc' => 'Unduh laporan langsung sebagai file PDF, Excel (.xls), atau CSV, maupun cetak dari browser.'],
];
$meta = $pageMeta[$page];
$missingCount = count($saw['missingCells']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Laptop Terbaik — Metode SAW</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-shell">
    <!-- ==================== SIDEBAR (TANPA LOGO) ==================== -->
    <aside class="sidebar no-print" id="sidebar">
        <a href="index.php?page=dashboard" class="sidebar-brand">
            <div class="brand-text">
                <strong>SPK LAPTOP SAW</strong>
                <span>Sistem Pendukung Keputusan</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-section">Menu Utama</div>
            <a href="index.php?page=dashboard" class="side-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                <?= svgIcon('home') ?><span>Home</span>
            </a>

            <div class="nav-section">Data Master</div>
            <a href="index.php?page=alternatif" class="side-link <?= $page === 'alternatif' ? 'active' : '' ?>">
                <?= svgIcon('laptop') ?><span>Data Alternatif</span>
                <span class="side-badge"><?= count($saw['alternatif']) ?></span>
            </a>
            <a href="index.php?page=kriteria" class="side-link <?= $page === 'kriteria' ? 'active' : '' ?>">
                <?= svgIcon('sliders') ?><span>Data Kriteria</span>
                <span class="side-badge"><?= count($saw['kriteria']) ?></span>
            </a>
            <a href="index.php?page=bobot" class="side-link <?= $page === 'bobot' ? 'active' : '' ?>">
                <?= svgIcon('scale') ?><span>Bobot Kriteria</span>
            </a>
            <a href="index.php?page=penilaian" class="side-link <?= $page === 'penilaian' ? 'active' : '' ?>">
                <?= svgIcon('grid') ?><span>Input Penilaian</span>
            </a>

            <div class="nav-section">Analisis &amp; Laporan</div>
            <a href="index.php?page=perhitungan" class="side-link <?= $page === 'perhitungan' ? 'active' : '' ?>">
                <?= svgIcon('calc') ?><span>Hasil Perhitungan</span>
            </a>
            <a href="index.php?page=laporan" class="side-link <?= $page === 'laporan' ? 'active' : '' ?>">
                <?= svgIcon('file') ?><span>Laporan</span>
            </a>

            <div class="nav-section">Unduh File</div>
            <a href="export_pdf.php" class="side-link">
                <?= svgIcon('download') ?><span>Download PDF</span>
            </a>
            <a href="export_excel.php" class="side-link">
                <?= svgIcon('download') ?><span>Download Excel (.xls)</span>
            </a>
            <a href="index.php?export=csv" class="side-link">
                <?= svgIcon('download') ?><span>Export CSV</span>
            </a>
        </nav>
    </aside>

    <div class="sidebar-overlay no-print" id="sidebarOverlay"></div>

    <!-- ==================== MAIN AREA ==================== -->
    <div class="main-area">
        <!-- FLOATING TOPBAR -->
        <header class="topbar no-print">
            <div class="topbar-left">
                <button type="button" class="icon-btn" id="toggleSidebar" title="Buka/Tutup Menu">
                    <?= svgIcon('menu') ?>
                </button>
                <a href="index.php?page=perhitungan" class="sync-link" title="Lihat Hasil Perhitungan Terbaru">
                    <?= svgIcon('refresh') ?>
                    <span>Sinkron SAW</span>
                </a>
            </div>
            <div class="topbar-right">
                <div class="user-pill">
                    <div class="user-avatar"><?= svgIcon('user') ?></div>
                    <span>Admin SPK</span>
                </div>
                <a href="index.php?page=penilaian" class="icon-btn" title="<?= $missingCount > 0 ? $missingCount . ' sel penilaian belum lengkap' : 'Semua data penilaian lengkap' ?>">
                    <?= svgIcon('bell') ?>
                    <span class="status-dot <?= $missingCount > 0 ? 'warn' : '' ?>"></span>
                </a>
                <button type="button" class="icon-btn" id="toggleTheme" title="Mode Gelap / Terang">
                    <?= svgIcon('moon') ?>
                </button>
                <button type="button" class="icon-btn" id="toggleFull" title="Layar Penuh">
                    <?= svgIcon('expand') ?>
                </button>
            </div>
        </header>

        <!-- FLASH & WARNING ALERTS -->
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?> no-print">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($missingCount > 0 && in_array($page, ['dashboard', 'perhitungan', 'laporan'], true)): ?>
            <div class="alert alert-warning no-print">
                Data penilaian belum lengkap (<?= $missingCount ?> sel belum terisi atau &le; 0:
                <?= e(implode(', ', array_slice($saw['missingCells'], 0, 8))) ?><?= $missingCount > 8 ? ', ...' : '' ?>).
                <a href="index.php?page=penilaian" style="color:inherit;font-weight:700;text-decoration:underline;">Lengkapi sekarang</a>.
            </div>
        <?php endif; ?>

        <!-- HERO BANNER (TANPA LOGO / IKON BINTANG) -->
        <section class="hero-banner <?= $page === 'laporan' ? 'no-print' : '' ?>">
            <div class="hero-content">
                <div class="hero-pill"><?= e($meta['tag']) ?> &bull; Metode SAW</div>
                <h1><?= $meta['title'] ?></h1>
                <p><?= e($meta['desc']) ?></p>
                <div class="hero-actions no-print">
                    <a href="index.php?page=penilaian" class="hero-btn"><?= svgIcon('grid') ?> Penilaian</a>
                    <a href="index.php?page=bobot" class="hero-btn"><?= svgIcon('scale') ?> Bobot</a>
                    <a href="index.php?page=perhitungan" class="hero-btn"><?= svgIcon('calc') ?> Perhitungan</a>
                    <a href="export_pdf.php" class="hero-btn hero-btn-ghost"><?= svgIcon('download') ?> Download PDF</a>
                </div>
            </div>
        </section>

        <!-- ==================== PAGE CONTENT ==================== -->
        <?php if ($page === 'dashboard'): ?>
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-icon tone-blue"><?= svgIcon('laptop') ?></div>
                    <div>
                        <div class="stat-label">Alternatif Laptop</div>
                        <div class="stat-value"><?= count($saw['alternatif']) ?></div>
                    </div>
                    <span class="stat-pill info">Min. 5</span>
                </div>
                <div class="stat-card">
                    <div class="stat-icon tone-amber"><?= svgIcon('sliders') ?></div>
                    <div>
                        <div class="stat-label">Total Kriteria</div>
                        <div class="stat-value"><?= count($saw['kriteria']) ?></div>
                    </div>
                    <span class="stat-pill up"><?= $jmlBenefit ?>B / <?= $jmlCost ?>C</span>
                </div>
                <div class="stat-card">
                    <div class="stat-icon tone-teal"><?= svgIcon('award') ?></div>
                    <div>
                        <div class="stat-label">Skor Terbaik (V)</div>
                        <div class="stat-value"><?= $saw['terbaik'] !== null ? fmtDec($saw['terbaik']['skor']) : '—' ?></div>
                    </div>
                    <span class="stat-pill up"><?= $saw['terbaik'] !== null ? e($saw['terbaik']['kode']) : 'N/A' ?></span>
                </div>
            </div>

            <div class="split-grid">
                <div class="card">
                    <h2 class="card-title">Modul Aplikasi SPK</h2>
                    <p class="card-subtitle">Akses cepat ke seluruh fitur pengelolaan data, perhitungan SAW, dan laporan.</p>
                    <div class="tile-grid">
                        <a href="index.php?page=alternatif" class="module-tile">
                            <div class="tile-icon tone-indigo"><?= svgIcon('laptop') ?></div>
                            <strong>Alternatif</strong>
                            <span>Kelola <?= count($saw['alternatif']) ?> kandidat</span>
                        </a>
                        <a href="index.php?page=kriteria" class="module-tile">
                            <div class="tile-icon tone-teal"><?= svgIcon('sliders') ?></div>
                            <strong>Kriteria</strong>
                            <span>Benefit &amp; Cost</span>
                        </a>
                        <a href="index.php?page=bobot" class="module-tile">
                            <div class="tile-icon tone-rose"><?= svgIcon('scale') ?></div>
                            <strong>Bobot</strong>
                            <span>Total: <?= fmtInput($saw['totalBobot']) ?></span>
                        </a>
                        <a href="index.php?page=penilaian" class="module-tile">
                            <div class="tile-icon tone-blue"><?= svgIcon('grid') ?></div>
                            <strong>Penilaian</strong>
                            <span>Matriks X</span>
                        </a>
                        <a href="index.php?page=perhitungan" class="module-tile">
                            <div class="tile-icon tone-amber"><?= svgIcon('calc') ?></div>
                            <strong>Perhitungan</strong>
                            <span>Normalisasi &amp; V</span>
                        </a>
                        <a href="index.php?page=laporan" class="module-tile">
                            <div class="tile-icon tone-slate"><?= svgIcon('file') ?></div>
                            <strong>Laporan</strong>
                            <span>PDF, Excel &amp; CSV</span>
                        </a>
                    </div>
                </div>

                <div class="card spotlight-card">
                    <?php if ($saw['terbaik'] !== null): ?>
                        <span class="spotlight-tag">Rekomendasi #1</span>
                        <h3><?= e($saw['terbaik']['kode'] . ' — ' . $saw['terbaik']['nama']) ?></h3>
                        <p><?= e($saw['terbaik']['keterangan'] ?: 'Nilai preferensi SAW tertinggi.') ?></p>
                        <div class="spotlight-score">
                            <small>Nilai Preferensi (V)</small>
                            <strong><?= fmtDec($saw['terbaik']['skor']) ?></strong>
                        </div>
                        <div class="actions" style="margin-top:14px;">
                            <a href="export_pdf.php" class="btn btn-primary btn-sm"><?= svgIcon('download') ?> Download PDF</a>
                        </div>
                    <?php else: ?>
                        <span class="spotlight-tag">Menunggu Data</span>
                        <h3>Lengkapi Penilaian</h3>
                        <p>Pastikan seluruh alternatif dan kriteria sudah memiliki nilai &gt; 0.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="toolbar">
                    <div>
                        <h2 class="card-title">Ringkasan Perangkingan Laptop</h2>
                        <p class="card-subtitle" style="margin-bottom:0;">Hasil pengurutan nilai preferensi (V) tertinggi ke terendah.</p>
                    </div>
                    <div class="actions">
                        <a href="index.php?page=perhitungan" class="btn btn-primary btn-sm">Detail Rumus SAW</a>
                        <a href="export_excel.php" class="btn btn-success btn-sm">Download Excel</a>
                        <a href="index.php?export=csv" class="btn btn-secondary btn-sm">Export CSV</a>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th class="text-center" style="width:95px;">Peringkat</th>
                                <th style="width:85px;">Kode</th>
                                <th>Nama Alternatif</th>
                                <th>Keterangan</th>
                                <th class="text-right" style="width:140px;">Skor Akhir (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($saw['ranking'])): ?>
                                <tr><td colspan="5" class="text-center">Belum ada data alternatif.</td></tr>
                            <?php else: ?>
                                <?php foreach ($saw['ranking'] as $r): ?>
                                    <tr class="<?= $r['peringkat'] === 1 ? 'rank-top' : '' ?>">
                                        <td class="text-center">
                                            <span class="badge <?= $r['peringkat'] === 1 ? 'badge-rank-1' : 'badge-rank' ?>">#<?= (int)$r['peringkat'] ?></span>
                                        </td>
                                        <td><strong><?= e($r['kode']) ?></strong></td>
                                        <td><?= e($r['nama']) ?></td>
                                        <td><?= e($r['keterangan']) ?></td>
                                        <td class="text-right"><strong><?= fmtDec($r['skor']) ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($page === 'alternatif'): ?>
            <div class="card">
                <h2 class="card-title"><?= $editAlt ? 'Edit Alternatif ' . e($editAlt['kode']) : 'Tambah Alternatif Baru' ?></h2>
                <p class="card-subtitle">Masukkan daftar laptop yang akan dibandingkan (minimal 5 alternatif).</p>
                <form method="post" action="index.php?page=alternatif">
                    <input type="hidden" name="action" value="save_alternatif">
                    <input type="hidden" name="id" value="<?= $editAlt ? (int)$editAlt['id'] : 0 ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="alt_kode">Kode</label>
                            <input id="alt_kode" type="text" name="kode" placeholder="Contoh: A6" maxlength="10"
                                   value="<?= $editAlt ? e($editAlt['kode']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="alt_nama">Nama Laptop / Alternatif</label>
                            <input id="alt_nama" type="text" name="nama" placeholder="Contoh: MSI Modern 14" maxlength="100"
                                   value="<?= $editAlt ? e($editAlt['nama']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="alt_ket">Keterangan (Opsional)</label>
                            <input id="alt_ket" type="text" name="keterangan" placeholder="Spesifikasi singkat" maxlength="255"
                                   value="<?= $editAlt ? e($editAlt['keterangan'] ?? '') : '' ?>">
                        </div>
                        <div class="actions">
                            <button type="submit" class="btn btn-primary"><?= $editAlt ? 'Simpan Perubahan' : 'Tambah Alternatif' ?></button>
                            <?php if ($editAlt): ?>
                                <a href="index.php?page=alternatif" class="btn btn-secondary">Batal</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2 class="card-title">Daftar Alternatif (<?= count($saw['alternatif']) ?> Data)</h2>
                <div class="table-wrap" style="margin-top:10px;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:90px;">Kode</th>
                                <th>Nama Alternatif</th>
                                <th>Keterangan</th>
                                <th class="text-center" style="width:165px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($saw['alternatif'])): ?>
                                <tr><td colspan="4" class="text-center">Belum ada alternatif.</td></tr>
                            <?php else: ?>
                                <?php foreach ($saw['alternatif'] as $a): ?>
                                    <tr>
                                        <td><strong><?= e($a['kode']) ?></strong></td>
                                        <td><?= e($a['nama']) ?></td>
                                        <td><?= e($a['keterangan'] ?? '') ?></td>
                                        <td class="text-center">
                                            <div class="actions" style="justify-content:center;">
                                                <a href="index.php?page=alternatif&edit=<?= (int)$a['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <form method="post" action="index.php?page=alternatif" onsubmit="return confirm('Hapus alternatif ini beserta data penilaiannya?');">
                                                    <input type="hidden" name="action" value="delete_alternatif">
                                                    <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($page === 'kriteria'): ?>
            <div class="card">
                <h2 class="card-title"><?= $editKrit ? 'Edit Kriteria ' . e($editKrit['kode']) : 'Tambah Kriteria Baru' ?></h2>
                <p class="card-subtitle">Tentukan jenis kriteria <strong>Benefit</strong> atau <strong>Cost</strong> beserta satuan dan bobot awal.</p>
                <form method="post" action="index.php?page=kriteria">
                    <input type="hidden" name="action" value="save_kriteria">
                    <input type="hidden" name="id" value="<?= $editKrit ? (int)$editKrit['id'] : 0 ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="krit_kode">Kode</label>
                            <input id="krit_kode" type="text" name="kode" placeholder="Contoh: C6" maxlength="10"
                                   value="<?= $editKrit ? e($editKrit['kode']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="krit_nama">Nama Kriteria</label>
                            <input id="krit_nama" type="text" name="nama" placeholder="Contoh: Garansi" maxlength="100"
                                   value="<?= $editKrit ? e($editKrit['nama']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="krit_atribut">Jenis / Atribut</label>
                            <select id="krit_atribut" name="atribut" required>
                                <option value="benefit" <?= ($editKrit && $editKrit['atribut'] === 'benefit') ? 'selected' : '' ?>>Benefit (Makin besar makin baik)</option>
                                <option value="cost" <?= ($editKrit && $editKrit['atribut'] === 'cost') ? 'selected' : '' ?>>Cost (Makin kecil makin baik)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="krit_bobot">Bobot (&gt; 0)</label>
                            <input id="krit_bobot" type="number" name="bobot" step="any" min="0.0001" placeholder="Contoh: 15"
                                   value="<?= $editKrit ? fmtInput($editKrit['bobot']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="krit_satuan">Satuan (Opsional)</label>
                            <input id="krit_satuan" type="text" name="satuan" placeholder="Contoh: Bulan / GB" maxlength="30"
                                   value="<?= $editKrit ? e($editKrit['satuan'] ?? '') : '' ?>">
                        </div>
                        <div class="actions">
                            <button type="submit" class="btn btn-primary"><?= $editKrit ? 'Simpan Perubahan' : 'Tambah Kriteria' ?></button>
                            <?php if ($editKrit): ?>
                                <a href="index.php?page=kriteria" class="btn btn-secondary">Batal</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2 class="card-title">Daftar Kriteria (<?= count($saw['kriteria']) ?> Data)</h2>
                <div class="table-wrap" style="margin-top:10px;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:90px;">Kode</th>
                                <th>Nama Kriteria</th>
                                <th class="text-center">Atribut</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-right">Bobot Awal</th>
                                <th class="text-right">Bobot Normal (w̃)</th>
                                <th class="text-center" style="width:165px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($saw['kriteria'])): ?>
                                <tr><td colspan="7" class="text-center">Belum ada kriteria.</td></tr>
                            <?php else: ?>
                                <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                    <tr>
                                        <td><strong><?= e($k['kode']) ?></strong></td>
                                        <td><?= e($k['nama']) ?></td>
                                        <td class="text-center">
                                            <span class="badge <?= $k['atribut'] === 'benefit' ? 'badge-benefit' : 'badge-cost' ?>"><?= e($k['atribut']) ?></span>
                                        </td>
                                        <td class="text-center"><?= e($k['satuan'] ?: '-') ?></td>
                                        <td class="text-right"><?= fmtInput($k['bobot']) ?></td>
                                        <td class="text-right"><?= fmtDec($saw['bobotNorm'][$kid]) ?></td>
                                        <td class="text-center">
                                            <div class="actions" style="justify-content:center;">
                                                <a href="index.php?page=kriteria&edit=<?= $kid ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <form method="post" action="index.php?page=kriteria" onsubmit="return confirm('Hapus kriteria ini beserta data penilaiannya?');">
                                                    <input type="hidden" name="action" value="delete_kriteria">
                                                    <input type="hidden" name="id" value="<?= $kid ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="summary-row">
                                    <td colspan="4" class="text-right">Total</td>
                                    <td class="text-right"><?= fmtInput($saw['totalBobot']) ?></td>
                                    <td class="text-right">1.0000</td>
                                    <td></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($page === 'bobot'): ?>
            <div class="card">
                <h2 class="card-title">Pengelolaan Bobot Kriteria</h2>
                <p class="card-subtitle">Input bobot skala bebas (contoh: <code>30, 25, 20, 10, 15</code> atau <code>0.3, 0.25, ...</code>). Sistem otomatis menormalisasi menjadi <code>1.0000</code>.</p>
                <?php if (empty($saw['kriteria'])): ?>
                    <p>Tambahkan kriteria terlebih dahulu di menu <a href="index.php?page=kriteria">Kriteria</a>.</p>
                <?php else: ?>
                    <form method="post" action="index.php?page=bobot">
                        <input type="hidden" name="action" value="save_bobot">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width:90px;">Kode</th>
                                        <th>Nama Kriteria</th>
                                        <th class="text-center">Atribut</th>
                                        <th style="width:190px;">Bobot Awal (&gt; 0)</th>
                                        <th class="text-right">Bobot Normal (w̃j)</th>
                                        <th class="text-right">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <tr>
                                            <td><strong><?= e($k['kode']) ?></strong></td>
                                            <td><?= e($k['nama']) ?></td>
                                            <td class="text-center">
                                                <span class="badge <?= $k['atribut'] === 'benefit' ? 'badge-benefit' : 'badge-cost' ?>"><?= e($k['atribut']) ?></span>
                                            </td>
                                            <td>
                                                <input type="number" step="any" min="0.0001" name="bobot[<?= $kid ?>]" value="<?= fmtInput($k['bobot']) ?>" required>
                                            </td>
                                            <td class="text-right"><?= fmtDec($saw['bobotNorm'][$kid]) ?></td>
                                            <td class="text-right"><?= number_format($saw['bobotNorm'][$kid] * 100, 2) ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="summary-row">
                                        <td colspan="3" class="text-right">Total Bobot Saat Ini</td>
                                        <td><?= fmtInput($saw['totalBobot']) ?></td>
                                        <td class="text-right">1.0000</td>
                                        <td class="text-right">100.00%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="actions" style="margin-top:16px;">
                            <button type="submit" class="btn btn-primary">Simpan Semua Bobot</button>
                            <a href="index.php?page=perhitungan" class="btn btn-secondary">Lihat Hasil Perhitungan</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'penilaian'): ?>
            <div class="card">
                <h2 class="card-title">Input Data Penilaian (Matriks Keputusan X)</h2>
                <p class="card-subtitle">Isi nilai tiap alternatif terhadap seluruh kriteria (angka wajib &gt; 0 agar perhitungan Cost tidak dibagi nol).</p>
                <?php if (empty($saw['alternatif']) || empty($saw['kriteria'])): ?>
                    <p>Pastikan data <a href="index.php?page=alternatif">Alternatif</a> dan <a href="index.php?page=kriteria">Kriteria</a> sudah tersedia.</p>
                <?php else: ?>
                    <form method="post" action="index.php?page=penilaian">
                        <input type="hidden" name="action" value="save_penilaian">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="min-width:190px;">Alternatif</th>
                                        <?php foreach ($saw['kriteria'] as $k): ?>
                                            <th class="text-center" style="min-width:130px;">
                                                <?= e($k['kode'] . ' — ' . $k['nama']) ?><br>
                                                <span class="badge <?= $k['atribut'] === 'benefit' ? 'badge-benefit' : 'badge-cost' ?>" style="margin-top:4px;"><?= e($k['atribut']) ?></span>
                                                <?php if (!empty($k['satuan'])): ?>
                                                    <div style="font-weight:500;text-transform:none;margin-top:2px;">(<?= e($k['satuan']) ?>)</div>
                                                <?php endif; ?>
                                            </th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($saw['alternatif'] as $a): $aid = (int)$a['id']; ?>
                                        <tr>
                                            <td><strong><?= e($a['kode']) ?></strong> — <?= e($a['nama']) ?></td>
                                            <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                                <td>
                                                    <input type="number" step="any" min="0.0001"
                                                           name="nilai[<?= $aid ?>][<?= $kid ?>]"
                                                           value="<?= isset($saw['matriks'][$aid][$kid]) ? fmtInput($saw['matriks'][$aid][$kid]) : '' ?>"
                                                           placeholder="> 0" required>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="actions" style="margin-top:16px;">
                            <button type="submit" class="btn btn-primary">Simpan Semua Penilaian</button>
                            <a href="index.php?page=perhitungan" class="btn btn-secondary">Lihat Hasil Perhitungan</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'perhitungan'): ?>
            <div class="formula-box">
                <strong>Rumus Metode SAW:</strong>
                Benefit: <code>rij = xij / max(xj)</code> &nbsp;|&nbsp;
                Cost: <code>rij = min(xj) / xij</code> &nbsp;|&nbsp;
                Skor Akhir: <code>Vi = &Sigma; (w̃j &times; rij)</code>
            </div>

            <div class="card">
                <h2 class="card-title">1. Bobot dan Jenis Kriteria</h2>
                <div class="table-wrap" style="margin-top:10px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Kriteria</th>
                                <th class="text-center">Atribut</th>
                                <th class="text-right">Bobot Awal (w)</th>
                                <th class="text-right">Bobot Normal (w̃)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                <tr>
                                    <td><strong><?= e($k['kode']) ?></strong></td>
                                    <td><?= e($k['nama']) ?><?= !empty($k['satuan']) ? ' (' . e($k['satuan']) . ')' : '' ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $k['atribut'] === 'benefit' ? 'badge-benefit' : 'badge-cost' ?>"><?= e($k['atribut']) ?></span>
                                    </td>
                                    <td class="text-right"><?= fmtInput($k['bobot']) ?></td>
                                    <td class="text-right"><?= fmtDec($saw['bobotNorm'][$kid]) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="summary-row">
                                <td colspan="3" class="text-right">Total</td>
                                <td class="text-right"><?= fmtInput($saw['totalBobot']) ?></td>
                                <td class="text-right">1.0000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">2. Matriks Keputusan (X) &amp; Nilai Acuan Max/Min</h2>
                <div class="table-wrap" style="margin-top:10px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Alternatif</th>
                                <?php foreach ($saw['kriteria'] as $k): ?>
                                    <th class="text-right"><?= e($k['kode']) ?> (<?= e($k['atribut']) ?>)</th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['alternatif'] as $a): $aid = (int)$a['id']; ?>
                                <tr>
                                    <td><strong><?= e($a['kode']) ?></strong> — <?= e($a['nama']) ?></td>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <td class="text-right"><?= isset($saw['matriks'][$aid][$kid]) ? fmtInput($saw['matriks'][$aid][$kid]) : '—' ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="summary-row">
                                <td>Nilai Acuan (Max / Min)</td>
                                <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                    <td class="text-right">
                                        <?= $k['atribut'] === 'benefit' ? 'Max: ' . fmtInput($saw['maxVal'][$kid]) : 'Min: ' . fmtInput($saw['minVal'][$kid]) ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">3. Matriks Normalisasi (R)</h2>
                <div class="table-wrap" style="margin-top:10px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Alternatif</th>
                                <?php foreach ($saw['kriteria'] as $k): ?>
                                    <th class="text-right"><?= e($k['kode']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['alternatif'] as $a): $aid = (int)$a['id']; ?>
                                <tr>
                                    <td><strong><?= e($a['kode']) ?></strong> — <?= e($a['nama']) ?></td>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <td class="text-right"><?= fmtDec($saw['normalisasi'][$aid][$kid]) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">4. Perkalian Terbobot (w̃j &times; rij) dan Perangkingan Akhir (V)</h2>
                <div class="table-wrap" style="margin-top:10px;">
                    <table>
                        <thead>
                            <tr>
                                <th class="text-center">Peringkat</th>
                                <th>Alternatif</th>
                                <?php foreach ($saw['kriteria'] as $k): ?>
                                    <th class="text-right"><?= e($k['kode']) ?> &times; w̃</th>
                                <?php endforeach; ?>
                                <th class="text-right">Total Skor (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['ranking'] as $r): $aid = (int)$r['id']; ?>
                                <tr class="<?= $r['peringkat'] === 1 ? 'rank-top' : '' ?>">
                                    <td class="text-center">
                                        <span class="badge <?= $r['peringkat'] === 1 ? 'badge-rank-1' : 'badge-rank' ?>">#<?= (int)$r['peringkat'] ?></span>
                                    </td>
                                    <td><strong><?= e($r['kode']) ?></strong> — <?= e($r['nama']) ?></td>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <td class="text-right"><?= fmtDec($saw['terbobot'][$aid][$kid]) ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-right"><strong><?= fmtDec($r['skor']) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($page === 'laporan'): ?>
            <div class="toolbar no-print">
                <div>
                    <h2 class="card-title">Laporan Hasil SPK SAW</h2>
                    <p class="card-subtitle" style="margin-bottom:0;">Klik <strong>Download PDF</strong>, <strong>Download Excel</strong>, atau <strong>Export CSV</strong> sesuai kebutuhan.</p>
                </div>
                <div class="actions">
                    <a href="export_pdf.php" class="btn btn-primary"><?= svgIcon('download') ?> Download PDF</a>
                    <a href="export_excel.php" class="btn btn-success"><?= svgIcon('download') ?> Download Excel</a>
                    <a href="index.php?export=csv" class="btn btn-secondary"><?= svgIcon('download') ?> Export CSV</a>
                    <button type="button" class="btn btn-secondary" onclick="window.print()"><?= svgIcon('printer') ?> Print</button>
                </div>
            </div>

            <div class="card">
                <div class="report-header">
                    <h2>Laporan Hasil Sistem Pendukung Keputusan</h2>
                    <p>Studi Kasus: Pemilihan Laptop Terbaik &bull; Metode: Simple Additive Weighting (SAW)</p>
                    <p>Tanggal Cetak: <?= date('d F Y, H:i') ?> WITA</p>
                </div>

                <h3 class="card-title" style="margin-top:8px;">A. Tabel Kriteria dan Bobot</h3>
                <div class="table-wrap" style="margin:8px 0 16px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th class="text-center">Atribut</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-right">Bobot Awal</th>
                                <th class="text-right">Bobot Normal (w̃)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                <tr>
                                    <td><?= e($k['kode']) ?></td>
                                    <td><?= e($k['nama']) ?></td>
                                    <td class="text-center"><?= strtoupper(e($k['atribut'])) ?></td>
                                    <td class="text-center"><?= e($k['satuan'] ?: '-') ?></td>
                                    <td class="text-right"><?= fmtInput($k['bobot']) ?></td>
                                    <td class="text-right"><?= fmtDec($saw['bobotNorm'][$kid]) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="card-title">B. Matriks Keputusan (X)</h3>
                <div class="table-wrap" style="margin:8px 0 16px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Alternatif</th>
                                <?php foreach ($saw['kriteria'] as $k): ?>
                                    <th class="text-right"><?= e($k['kode']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['alternatif'] as $a): $aid = (int)$a['id']; ?>
                                <tr>
                                    <td><?= e($a['kode'] . ' — ' . $a['nama']) ?></td>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <td class="text-right"><?= isset($saw['matriks'][$aid][$kid]) ? fmtInput($saw['matriks'][$aid][$kid]) : '—' ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="card-title">C. Matriks Normalisasi (R)</h3>
                <div class="table-wrap" style="margin:8px 0 16px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Alternatif</th>
                                <?php foreach ($saw['kriteria'] as $k): ?>
                                    <th class="text-right"><?= e($k['kode']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['alternatif'] as $a): $aid = (int)$a['id']; ?>
                                <tr>
                                    <td><?= e($a['kode'] . ' — ' . $a['nama']) ?></td>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <td class="text-right"><?= fmtDec($saw['normalisasi'][$aid][$kid]) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="card-title">D. Perkalian Terbobot (w̃j &times; rij)</h3>
                <div class="table-wrap" style="margin:8px 0 16px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Alternatif</th>
                                <?php foreach ($saw['kriteria'] as $k): ?>
                                    <th class="text-right"><?= e($k['kode']) ?> &times; w̃</th>
                                <?php endforeach; ?>
                                <th class="text-right">Total Skor (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['ranking'] as $r): $aid = (int)$r['id']; ?>
                                <tr class="<?= $r['peringkat'] === 1 ? 'rank-top' : '' ?>">
                                    <td><?= e($r['kode'] . ' — ' . $r['nama']) ?></td>
                                    <?php foreach ($saw['kriteria'] as $k): $kid = (int)$k['id']; ?>
                                        <td class="text-right"><?= fmtDec($saw['terbobot'][$aid][$kid]) ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-right"><strong><?= fmtDec($r['skor']) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="card-title">E. Hasil Perangkingan Akhir</h3>
                <div class="table-wrap" style="margin:8px 0 14px;">
                    <table>
                        <thead>
                            <tr>
                                <th class="text-center">Peringkat</th>
                                <th>Kode</th>
                                <th>Alternatif</th>
                                <th>Keterangan</th>
                                <th class="text-right">Skor Akhir (V)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saw['ranking'] as $r): ?>
                                <tr class="<?= $r['peringkat'] === 1 ? 'rank-top' : '' ?>">
                                    <td class="text-center"><strong>#<?= (int)$r['peringkat'] ?></strong></td>
                                    <td><?= e($r['kode']) ?></td>
                                    <td><?= e($r['nama']) ?></td>
                                    <td><?= e($r['keterangan']) ?></td>
                                    <td class="text-right"><strong><?= fmtDec($r['skor']) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($saw['terbaik'] !== null): ?>
                    <p style="margin-top:10px;">
                        <strong>Kesimpulan:</strong> Berdasarkan perhitungan metode Simple Additive Weighting (SAW),
                        alternatif terbaik yang direkomendasikan adalah
                        <strong><?= e($saw['terbaik']['kode'] . ' — ' . $saw['terbaik']['nama']) ?></strong>
                        dengan nilai preferensi <strong><?= fmtDec($saw['terbaik']['skor']) ?></strong>.
                    </p>
                <?php endif; ?>

                <div class="signature print-only">
                    <div class="signature-box">
                        <div>Dicetak pada <?= date('d/m/Y') ?></div>
                        <div>Pengguna / Penyusun</div>
                        <div class="signature-space"></div>
                        <div>(_______________________)</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <footer class="footer no-print">
            SPK Pemilihan Laptop Terbaik &bull; Metode SAW &bull; PHP Native + MySQL (Laragon)
        </footer>
    </div>
</div>

<script>
(function () {
    const body = document.body;
    const toggleBtn = document.getElementById('toggleSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const themeBtn = document.getElementById('toggleTheme');
    const fullBtn = document.getElementById('toggleFull');

    if (localStorage.getItem('spk_theme') === 'dark') {
        body.classList.add('dark-mode');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                body.classList.toggle('sidebar-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
            }
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function () {
            body.classList.remove('sidebar-open');
        });
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            body.classList.toggle('dark-mode');
            localStorage.setItem('spk_theme', body.classList.contains('dark-mode') ? 'dark' : 'light');
        });
    }

    if (fullBtn) {
        fullBtn.addEventListener('click', function () {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.().catch(function () {});
            } else {
                document.exitFullscreen?.().catch(function () {});
            }
        });
    }
})();
</script>
</body>
</html>