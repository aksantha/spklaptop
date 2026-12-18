<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Makassar');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'spk_laptop';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h3>Koneksi database gagal</h3>';
    echo '<p>Pastikan MySQL di Laragon aktif dan <code>database.sql</code> sudah dijalankan di Navicat.</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    exit;
}

function e(mixed $val): string
{
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

function fmtDec(float $val, int $dec = 4): string
{
    return number_format($val, $dec, '.', '');
}

function fmtInput(mixed $val): string
{
    $n = (float)$val;
    if (floor($n) == $n) {
        return (string)(int)$n;
    }
    return rtrim(rtrim(number_format($n, 4, '.', ''), '0'), '.');
}

function parsePositiveNumber(mixed $raw): ?float
{
    $clean = str_replace(',', '.', trim((string)$raw));
    if ($clean === '' || !is_numeric($clean)) {
        return null;
    }
    $num = (float)$clean;
    return $num > 0 ? $num : null;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $page): void
{
    header('Location: index.php?page=' . urlencode($page));
    exit;
}

function hitungSAW(PDO $pdo): array
{
    $alternatif = $pdo->query('SELECT * FROM alternatif ORDER BY LENGTH(kode) ASC, kode ASC, id ASC')->fetchAll();
    $kriteria = $pdo->query('SELECT * FROM kriteria ORDER BY LENGTH(kode) ASC, kode ASC, id ASC')->fetchAll();
    $rawNilai = $pdo->query('SELECT id_alternatif, id_kriteria, nilai FROM penilaian')->fetchAll();

    $matriks = [];
    foreach ($rawNilai as $row) {
        $matriks[(int)$row['id_alternatif']][(int)$row['id_kriteria']] = (float)$row['nilai'];
    }

    // Auto-normalisasi bobot agar jumlah bobot selalu = 1
    $totalBobot = 0.0;
    foreach ($kriteria as $k) {
        $totalBobot += (float)$k['bobot'];
    }

    $bobotNorm = [];
    foreach ($kriteria as $k) {
        $kid = (int)$k['id'];
        $bobotNorm[$kid] = $totalBobot > 0 ? ((float)$k['bobot'] / $totalBobot) : 0.0;
    }

    // Nilai max/min tiap kriteria + deteksi sel kosong/tidak valid
    $maxVal = [];
    $minVal = [];
    $missingCells = [];
    foreach ($kriteria as $k) {
        $kid = (int)$k['id'];
        $vals = [];
        foreach ($alternatif as $a) {
            $aid = (int)$a['id'];
            if (!isset($matriks[$aid][$kid]) || $matriks[$aid][$kid] <= 0) {
                $missingCells[] = $a['kode'] . ' × ' . $k['kode'];
            } else {
                $vals[] = $matriks[$aid][$kid];
            }
        }
        $maxVal[$kid] = !empty($vals) ? max($vals) : 0.0;
        $minVal[$kid] = !empty($vals) ? min($vals) : 0.0;
    }

    // Normalisasi R, matriks terbobot W*R, dan nilai preferensi V
    $normalisasi = [];
    $terbobot = [];
    $ranking = [];

    foreach ($alternatif as $a) {
        $aid = (int)$a['id'];
        $skor = 0.0;
        foreach ($kriteria as $k) {
            $kid = (int)$k['id'];
            $x = $matriks[$aid][$kid] ?? null;
            $r = 0.0;
            if ($x !== null && $x > 0) {
                if ($k['atribut'] === 'benefit') {
                    $r = $maxVal[$kid] > 0 ? ($x / $maxVal[$kid]) : 0.0;
                } else {
                    $r = $minVal[$kid] > 0 ? ($minVal[$kid] / $x) : 0.0;
                }
            }
            $wr = $r * $bobotNorm[$kid];
            $normalisasi[$aid][$kid] = $r;
            $terbobot[$aid][$kid] = $wr;
            $skor += $wr;
        }
        $ranking[] = [
            'id' => $aid,
            'kode' => $a['kode'],
            'nama' => $a['nama'],
            'keterangan' => $a['keterangan'] ?? '',
            'skor' => $skor,
        ];
    }

    usort($ranking, static function (array $a, array $b): int {
        if (abs($b['skor'] - $a['skor']) < 1e-12) {
            return strcmp($a['kode'], $b['kode']);
        }
        return $b['skor'] <=> $a['skor'];
    });

    foreach ($ranking as $idx => &$item) {
        $item['peringkat'] = $idx + 1;
    }
    unset($item);

    $isReady = count($alternatif) > 0
        && count($kriteria) > 0
        && $totalBobot > 0
        && count($missingCells) === 0;

    return [
        'alternatif' => $alternatif,
        'kriteria' => $kriteria,
        'matriks' => $matriks,
        'totalBobot' => $totalBobot,
        'bobotNorm' => $bobotNorm,
        'maxVal' => $maxVal,
        'minVal' => $minVal,
        'missingCells' => $missingCells,
        'normalisasi' => $normalisasi,
        'terbobot' => $terbobot,
        'ranking' => $ranking,
        'terbaik' => ($isReady && !empty($ranking)) ? $ranking[0] : null,
        'isReady' => $isReady,
    ];
}