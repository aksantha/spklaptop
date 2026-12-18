<?php
declare(strict_types=1);

error_reporting(0);
@ini_set('display_errors', '0');
@ini_set('zlib.output_compression', 'Off');

require_once __DIR__ . '/config.php';

class SimplePdf
{
    private float $width = 595.28;   // A4 Portrait (pt)
    private float $height = 841.89;
    private float $marginL = 40.0;
    private float $marginR = 40.0;
    private float $marginT = 40.0;
    private float $marginB = 46.0;
    private float $y = 0.0;
    /** @var string[] */
    private array $pages = [];
    private int $current = -1;

    public function __construct()
    {
        $this->addPage();
    }

    public function usableWidth(): float
    {
        return $this->width - $this->marginL - $this->marginR;
    }

    public function marginL(): float
    {
        return $this->marginL;
    }

    public function getY(): float
    {
        return $this->y;
    }

    public function moveDown(float $delta): void
    {
        $this->y -= $delta;
    }

    public function addPage(): void
    {
        $this->pages[] = '';
        $this->current = count($this->pages) - 1;
        $this->y = $this->height - $this->marginT;
    }

    public function ensureSpace(float $need): void
    {
        if ($this->y - $need < $this->marginB) {
            $this->addPage();
        }
    }

    private function cleanText(string $text): string
    {
        $map = [
            '—' => '-',
            '–' => '-',
            '•' => '-',
            '×' => 'x',
            '≤' => '<=',
            '≥' => '>=',
            'Σ' => 'Sum',
            'w̃' => 'w norm',
            "\xCC\x83" => '',
            '“' => '"',
            '”' => '"',
            '’' => "'",
            '‘' => "'",
            "\r" => ' ',
            "\n" => ' ',
            "\t" => ' ',
        ];
        $text = strtr($text, $map);
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
            if ($converted !== false) {
                $text = $converted;
            }
        }
        return preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? $text;
    }

    private function esc(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $this->cleanText($text));
    }

    public function estimateWidth(string $text, float $fontSize, bool $bold = false): float
    {
        $clean = $this->cleanText($text);
        $len = strlen($clean);
        $sum = 0.0;
        for ($i = 0; $i < $len; $i++) {
            $ch = $clean[$i];
            if (str_contains('ilIj!.,:;\'|', $ch)) {
                $sum += 0.28;
            } elseif (str_contains('frt()[]-', $ch)) {
                $sum += 0.36;
            } elseif ($ch === ' ') {
                $sum += 0.28;
            } elseif (str_contains('mwMW@%', $ch)) {
                $sum += 0.80;
            } elseif ($ch >= 'A' && $ch <= 'Z') {
                $sum += 0.67;
            } elseif ($ch >= '0' && $ch <= '9') {
                $sum += 0.56;
            } else {
                $sum += 0.53;
            }
        }
        if ($bold) {
            $sum *= 1.05;
        }
        return $sum * $fontSize;
    }

    public function fitText(string $text, float $maxW, float $fontSize, bool $bold = false): string
    {
        $clean = trim($this->cleanText($text));
        if ($this->estimateWidth($clean, $fontSize, $bold) <= $maxW) {
            return $clean;
        }
        $ellipsis = '...';
        while ($clean !== '' && $this->estimateWidth($clean . $ellipsis, $fontSize, $bold) > $maxW) {
            $clean = substr($clean, 0, -1);
        }
        return rtrim($clean) . $ellipsis;
    }

    /** @return string[] */
    public function wrapText(string $text, float $maxW, float $fontSize, bool $bold = false): array
    {
        $words = preg_split('/\s+/', trim($this->cleanText($text))) ?: [];
        $lines = [];
        $line = '';
        foreach ($words as $word) {
            $test = $line === '' ? $word : ($line . ' ' . $word);
            if ($this->estimateWidth($test, $fontSize, $bold) <= $maxW) {
                $line = $test;
            } else {
                if ($line !== '') {
                    $lines[] = $line;
                }
                $line = $word;
            }
        }
        if ($line !== '') {
            $lines[] = $line;
        }
        return $lines;
    }

    private function raw(string $cmd): void
    {
        $this->pages[$this->current] .= $cmd . "\n";
    }

    /** @param array{0:float,1:float,2:float} $rgb */
    public function fillRect(float $x, float $topY, float $w, float $h, array $rgb): void
    {
        $this->raw(sprintf('%.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f', $rgb[0], $rgb[1], $rgb[2], $x, $topY - $h, $w, $h));
    }

    /** @param array{0:float,1:float,2:float} $rgb */
    public function strokeRect(float $x, float $topY, float $w, float $h, array $rgb, float $lw = 0.5): void
    {
        $this->raw(sprintf('%.3F %.3F %.3F RG %.2F w %.2F %.2F %.2F %.2F re S', $rgb[0], $rgb[1], $rgb[2], $lw, $x, $topY - $h, $w, $h));
    }

    /** @param array{0:float,1:float,2:float} $rgb */
    public function line(float $x1, float $y1, float $x2, float $y2, array $rgb, float $lw = 0.6): void
    {
        $this->raw(sprintf('%.3F %.3F %.3F RG %.2F w %.2F %.2F m %.2F %.2F l S', $rgb[0], $rgb[1], $rgb[2], $lw, $x1, $y1, $x2, $y2));
    }

    /** @param array{0:float,1:float,2:float} $rgb */
    public function text(float $x, float $baselineY, string $text, float $size = 9.0, bool $bold = false, array $rgb = [0.06, 0.09, 0.16]): void
    {
        $font = $bold ? '/F2' : '/F1';
        $this->raw(sprintf(
            'BT %s %.2F Tf %.3F %.3F %.3F rg %.2F %.2F Td (%s) Tj ET',
            $font,
            $size,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $baselineY,
            $this->esc($text)
        ));
    }

    /** @param array{0:float,1:float,2:float}|null $fill */
    public function cell(
        float $x,
        float $topY,
        float $w,
        float $h,
        string $text,
        string $align = 'L',
        float $size = 8.0,
        bool $bold = false,
        ?array $fill = null,
        array $textRgb = [0.06, 0.09, 0.16],
        array $borderRgb = [0.76, 0.81, 0.87]
    ): void {
        if ($fill !== null) {
            $this->fillRect($x, $topY, $w, $h, $fill);
        }
        $this->strokeRect($x, $topY, $w, $h, $borderRgb, 0.5);

        $pad = 4.5;
        $label = $this->fitText($text, max(4.0, $w - 2 * $pad), $size, $bold);
        $tw = $this->estimateWidth($label, $size, $bold);
        $tx = match ($align) {
            'R' => $x + $w - $pad - $tw,
            'C' => $x + ($w - $tw) / 2.0,
            default => $x + $pad,
        };
        $baselineY = $topY - ($h / 2.0) - ($size * 0.32);
        $this->text($tx, $baselineY, $label, $size, $bold, $textRgb);
    }

    public function sectionTitle(string $title): void
    {
        $this->ensureSpace(44.0);
        $this->text($this->marginL, $this->y - 11.0, $title, 10.0, true, [0.06, 0.20, 0.32]);
        $this->y -= 17.0;
    }

    /**
     * @param string[] $headers
     * @param float[] $widths
     * @param string[] $aligns
     * @param array<int, array{cells: string[], fill?: array{0:float,1:float,2:float}|null, bold?: bool}> $rows
     */
    public function drawTable(array $headers, array $widths, array $aligns, array $rows, float $fontSize = 8.0, float $rowH = 19.0): void
    {
        $headerH = 21.0;
        $this->ensureSpace($headerH + $rowH);

        $drawHeader = function () use ($headers, $widths, $aligns, $headerH, $fontSize): void {
            $x = $this->marginL;
            foreach ($headers as $i => $hText) {
                $this->cell(
                    $x,
                    $this->y,
                    $widths[$i],
                    $headerH,
                    $hText,
                    $aligns[$i] ?? 'L',
                    max(6.8, $fontSize - 0.3),
                    true,
                    [0.08, 0.21, 0.31],
                    [1.0, 1.0, 1.0],
                    [0.08, 0.21, 0.31]
                );
                $x += $widths[$i];
            }
            $this->y -= $headerH;
        };

        $drawHeader();

        foreach ($rows as $rIdx => $row) {
            if ($this->y - $rowH < $this->marginB) {
                $this->addPage();
                $drawHeader();
            }
            $fill = $row['fill'] ?? ($rIdx % 2 === 1 ? [0.97, 0.98, 0.99] : null);
            $bold = $row['bold'] ?? false;
            $x = $this->marginL;
            foreach ($row['cells'] as $i => $val) {
                $this->cell($x, $this->y, $widths[$i], $rowH, $val, $aligns[$i] ?? 'L', $fontSize, $bold, $fill);
                $x += $widths[$i];
            }
            $this->y -= $rowH;
        }
        $this->y -= 12.0;
    }

    public function output(string $filename): void
    {
        $totalPages = count($this->pages);
        for ($i = 0; $i < $totalPages; $i++) {
            $this->current = $i;
            $footerY = 26.0;
            $this->line($this->marginL, $footerY + 10.0, $this->width - $this->marginR, $footerY + 10.0, [0.80, 0.84, 0.88], 0.5);
            $this->text($this->marginL, $footerY, 'SPK Pemilihan Laptop Terbaik - Metode SAW', 7.5, false, [0.40, 0.45, 0.55]);
            $pgLabel = 'Halaman ' . ($i + 1) . ' dari ' . $totalPages;
            $pw = $this->estimateWidth($pgLabel, 7.5, false);
            $this->text($this->width - $this->marginR - $pw, $footerY, $pgLabel, 7.5, false, [0.40, 0.45, 0.55]);
        }

        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $kids = [];
        $nextId = 5;
        foreach ($this->pages as $stream) {
            $contentId = $nextId++;
            $pageId = $nextId++;
            $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream";
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                $this->width,
                $this->height,
                $contentId
            );
            $kids[] = $pageId . ' 0 R';
        }
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 " . $count . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($id = 1; $id <= count($objects); $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size " . $count . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefPos . "\n%%EOF";

        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $pdf;
        exit;
    }
}

$saw = hitungSAW($pdo);
$pdf = new SimplePdf();
$ml = $pdf->marginL();
$uw = $pdf->usableWidth();

// Header Laporan (tanpa logo)
$title = 'LAPORAN HASIL SISTEM PENDUKUNG KEPUTUSAN';
$tw = $pdf->estimateWidth($title, 14.0, true);
$pdf->text($ml + ($uw - $tw) / 2.0, $pdf->getY() - 14.0, $title, 14.0, true, [0.06, 0.09, 0.16]);

$sub = 'Studi Kasus: Pemilihan Laptop Terbaik | Metode: Simple Additive Weighting (SAW)';
$sw = $pdf->estimateWidth($sub, 9.2, false);
$pdf->text($ml + ($uw - $sw) / 2.0, $pdf->getY() - 29.0, $sub, 9.2, false, [0.28, 0.34, 0.42]);

$tgl = 'Tanggal Unduh: ' . date('d-m-Y H:i') . ' WITA';
$dw = $pdf->estimateWidth($tgl, 8.3, false);
$pdf->text($ml + ($uw - $dw) / 2.0, $pdf->getY() - 42.0, $tgl, 8.3, false, [0.40, 0.46, 0.55]);

$pdf->line($ml, $pdf->getY() - 50.0, $ml + $uw, $pdf->getY() - 50.0, [0.08, 0.21, 0.31], 1.5);
$pdf->moveDown(64.0);

// Kotak Rekomendasi Terbaik
if ($saw['terbaik'] !== null) {
    $boxH = 52.0;
    $topY = $pdf->getY();
    $pdf->fillRect($ml, $topY, $uw, $boxH, [0.92, 0.96, 0.97]);
    $pdf->strokeRect($ml, $topY, $uw, $boxH, [0.06, 0.46, 0.43], 0.8);
    $pdf->fillRect($ml, $topY, 5.0, $boxH, [0.06, 0.46, 0.43]);

    $pdf->text($ml + 14.0, $topY - 14.0, 'REKOMENDASI TERBAIK (PERINGKAT #1)', 7.5, true, [0.06, 0.46, 0.43]);
    $winnerLabel = $saw['fitText'] ?? $pdf->fitText($saw['terbaik']['kode'] . ' - ' . $saw['terbaik']['nama'], 350.0, 12.0, true);
    $pdf->text($ml + 14.0, $topY - 30.0, $winnerLabel, 12.0, true, [0.06, 0.09, 0.16]);
    $ket = $saw['terbaik']['keterangan'] !== '' ? $saw['terbaik']['keterangan'] : 'Alternatif dengan nilai preferensi tertinggi.';
    $pdf->text($ml + 14.0, $topY - 43.0, $pdf->fitText($ket, 350.0, 8.2, false), 8.2, false, [0.30, 0.37, 0.45]);

    $scoreLbl = 'SKOR PREFERENSI (V)';
    $slw = $pdf->estimateWidth($scoreLbl, 7.0, true);
    $pdf->text($ml + $uw - 14.0 - $slw, $topY - 18.0, $scoreLbl, 7.0, true, [0.30, 0.37, 0.45]);
    $scoreVal = fmtDec($saw['terbaik']['skor']);
    $svw = $pdf->estimateWidth($scoreVal, 16.0, true);
    $pdf->text($ml + $uw - 14.0 - $svw, $topY - 38.0, $scoreVal, 16.0, true, [0.06, 0.46, 0.43]);

    $pdf->moveDown($boxH + 14.0);
}

// A. Data Kriteria dan Bobot
$pdf->sectionTitle('A. Data Kriteria dan Bobot');
$kRows = [];
foreach ($saw['kriteria'] as $k) {
    $kid = (int)$k['id'];
    $kRows[] = [
        'cells' => [
            $k['kode'],
            $k['nama'],
            strtoupper($k['atribut']),
            $k['satuan'] !== '' ? $k['satuan'] : '-',
            fmtInput($k['bobot']),
            fmtDec($saw['bobotNorm'][$kid]),
        ],
    ];
}
$kRows[] = [
    'cells' => ['', 'TOTAL', '', '', fmtInput($saw['totalBobot']), '1.0000'],
    'fill' => [0.92, 0.94, 0.97],
    'bold' => true,
];
$pdf->drawTable(
    ['Kode', 'Nama Kriteria', 'Atribut', 'Satuan', 'Bobot Awal', 'Bobot Normal'],
    [46.0, 173.28, 64.0, 72.0, 74.0, 86.0],
    ['C', 'L', 'C', 'C', 'R', 'R'],
    $kRows
);

$kritCount = count($saw['kriteria']);
$altCount = count($saw['alternatif']);

if ($kritCount > 0 && $altCount > 0) {
    $altColW = $kritCount > 6 ? 125.28 : 145.28;
    $critColW = ($uw - $altColW) / $kritCount;
    $mFont = $kritCount > 6 ? 7.0 : 8.0;

    // B. Matriks Keputusan (X)
    $pdf->sectionTitle('B. Matriks Keputusan (X)');
    $hX = ['Alternatif'];
    $wX = [$altColW];
    $aX = ['L'];
    foreach ($saw['kriteria'] as $k) {
        $hX[] = $k['kode'] . ' (' . $k['atribut'] . ')';
        $wX[] = $critColW;
        $aX[] = 'R';
    }
    $rX = [];
    foreach ($saw['alternatif'] as $a) {
        $aid = (int)$a['id'];
        $cells = [$a['kode'] . ' - ' . $a['nama']];
        foreach ($saw['kriteria'] as $k) {
            $kid = (int)$k['id'];
            $cells[] = isset($saw['matriks'][$aid][$kid]) ? fmtInput($saw['matriks'][$aid][$kid]) : '-';
        }
        $rX[] = ['cells' => $cells];
    }
    $acuanCells = ['Acuan (Max / Min)'];
    foreach ($saw['kriteria'] as $k) {
        $kid = (int)$k['id'];
        $acuanCells[] = $k['atribut'] === 'benefit'
            ? 'Max: ' . fmtInput($saw['maxVal'][$kid])
            : 'Min: ' . fmtInput($saw['minVal'][$kid]);
    }
    $rX[] = ['cells' => $acuanCells, 'fill' => [0.92, 0.94, 0.97], 'bold' => true];
    $pdf->drawTable($hX, $wX, $aX, $rX, $mFont);

    // C. Matriks Normalisasi (R)
    $pdf->sectionTitle('C. Matriks Normalisasi (R)');
    $hR = ['Alternatif'];
    $wR = [$altColW];
    $aR = ['L'];
    foreach ($saw['kriteria'] as $k) {
        $hR[] = $k['kode'];
        $wR[] = $critColW;
        $aR[] = 'R';
    }
    $rR = [];
    foreach ($saw['alternatif'] as $a) {
        $aid = (int)$a['id'];
        $cells = [$a['kode'] . ' - ' . $a['nama']];
        foreach ($saw['kriteria'] as $k) {
            $kid = (int)$k['id'];
            $cells[] = fmtDec($saw['normalisasi'][$aid][$kid]);
        }
        $rR[] = ['cells' => $cells];
    }
    $pdf->drawTable($hR, $wR, $aR, $rR, $mFont);

    // D. Perkalian Terbobot (w x r)
    $pdf->sectionTitle('D. Perkalian Terbobot (w x r) dan Total Skor (V)');
    $rankW = 34.0;
    $altW2 = 121.28;
    $totW = 56.0;
    $cW2 = ($uw - $rankW - $altW2 - $totW) / $kritCount;
    $hT = ['Rank', 'Alternatif'];
    $wT = [$rankW, $altW2];
    $aT = ['C', 'L'];
    foreach ($saw['kriteria'] as $k) {
        $hT[] = $k['kode'] . ' x w';
        $wT[] = $cW2;
        $aT[] = 'R';
    }
    $hT[] = 'Skor (V)';
    $wT[] = $totW;
    $aT[] = 'R';

    $rT = [];
    foreach ($saw['ranking'] as $r) {
        $aid = (int)$r['id'];
        $cells = ['#' . $r['peringkat'], $r['kode'] . ' - ' . $r['nama']];
        foreach ($saw['kriteria'] as $k) {
            $kid = (int)$k['id'];
            $cells[] = fmtDec($saw['terbobot'][$aid][$kid]);
        }
        $cells[] = fmtDec($r['skor']);
        $rT[] = [
            'cells' => $cells,
            'fill' => $r['peringkat'] === 1 ? [0.90, 0.96, 0.94] : null,
            'bold' => $r['peringkat'] === 1,
        ];
    }
    $pdf->drawTable($hT, $wT, $aT, $rT, $mFont);
}

// E. Hasil Perangkingan Akhir
$pdf->sectionTitle('E. Hasil Perangkingan Akhir');
$rankRows = [];
foreach ($saw['ranking'] as $r) {
    $rankRows[] = [
        'cells' => [
            '#' . $r['peringkat'],
            $r['kode'],
            $r['nama'],
            $r['keterangan'] !== '' ? $r['keterangan'] : '-',
            fmtDec($r['skor']),
        ],
        'fill' => $r['peringkat'] === 1 ? [0.90, 0.96, 0.94] : null,
        'bold' => $r['peringkat'] === 1,
    ];
}
$pdf->drawTable(
    ['Peringkat', 'Kode', 'Alternatif', 'Keterangan', 'Skor Akhir (V)'],
    [56.0, 46.0, 140.0, 193.28, 80.0],
    ['C', 'C', 'L', 'L', 'R'],
    $rankRows
);

// Kesimpulan + Tanda Tangan
if ($saw['terbaik'] !== null) {
    $kesimpulan = 'Kesimpulan: Berdasarkan perhitungan menggunakan metode Simple Additive Weighting (SAW), alternatif terbaik yang direkomendasikan adalah '
        . $saw['terbaik']['kode'] . ' - ' . $saw['terbaik']['nama']
        . ' dengan nilai preferensi sebesar ' . fmtDec($saw['terbaik']['skor']) . '.';
    $lines = $pdf->wrapText($kesimpulan, $uw, 9.0, false);
    $pdf->ensureSpace(count($lines) * 13.0 + 95.0);
    foreach ($lines as $ln) {
        $pdf->text($ml, $pdf->getY() - 9.0, $ln, 9.0, false, [0.10, 0.14, 0.22]);
        $pdf->moveDown(13.0);
    }
    $pdf->moveDown(18.0);
} else {
    $pdf->ensureSpace(90.0);
}

$sigX = $ml + $uw - 170.0;
$pdf->text($sigX, $pdf->getY() - 10.0, 'Dicetak pada ' . date('d/m/Y'), 9.0, false, [0.10, 0.14, 0.22]);
$pdf->text($sigX, $pdf->getY() - 23.0, 'Pengguna / Penyusun', 9.0, false, [0.10, 0.14, 0.22]);
$pdf->text($sigX, $pdf->getY() - 68.0, '(_______________________)', 9.0, false, [0.10, 0.14, 0.22]);

$pdf->output('laporan-spk-saw-laptop-' . date('Ymd-His') . '.pdf');