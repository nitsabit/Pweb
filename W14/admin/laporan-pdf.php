<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
require_viewer();

$fpdfFile = __DIR__ . '/lib/fpdf/fpdf.php';
if (!is_file($fpdfFile)) {
    http_response_code(500);
    exit('Library FPDF belum ditemukan. Ikuti PETUNJUK_LAPORAN_PDF.txt dan letakkan fpdf.php serta folder font di admin/lib/fpdf/.');
}
require_once $fpdfFile;

function pdf_text($value): string {
    $value = (string)($value ?? '');
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $value);
        if ($converted !== false) return $converted;
    }
    return utf8_decode($value);
}

class LaporanPPDBPDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 8, pdf_text('SMK NUSANTARA'), 0, 1, 'C');
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 7, pdf_text('LAPORAN DATA CALON SISWA PPDB'), 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 6, pdf_text('Tahun Ajaran 2026/2027'), 0, 1, 'C');
        $this->Ln(2);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 5, pdf_text('Dicetak: ' . date('d-m-Y H:i:s')), 0, 1, 'R');
        $this->Ln(2);
        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(23, 41, 67);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(210, 218, 228);
        $headers = [
            ['No', 12], ['Nama Calon Siswa', 48], ['Sekolah Asal', 40],
            ['Jenis Kelamin', 26], ['Agama', 28], ['Alamat', 123]
        ];
        foreach ($headers as $item) $this->Cell($item[1], 8, pdf_text($item[0]), 1, 0, 'C', true);
        $this->Ln();
        $this->SetTextColor(35, 45, 60);
    }

    function Footer() {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 110, 125);
        $this->Cell(0, 7, pdf_text('SMK Nusantara - Sistem PPDB | Halaman ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function NbLines($width, $text) {
        $cw = &$this->CurrentFont['cw'];
        if ($width == 0) $width = $this->w - $this->rMargin - $this->x;
        $wmax = ($width - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', (string)$text);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n") $nb--;
        $sep = -1; $i = 0; $j = 0; $l = 0; $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") { $i++; $sep = -1; $j = $i; $l = 0; $nl++; continue; }
            if ($c == ' ') $sep = $i;
            $l += $cw[$c] ?? 0;
            if ($l > $wmax) {
                if ($sep == -1) { if ($i == $j) $i++; }
                else $i = $sep + 1;
                $sep = -1; $j = $i; $l = 0; $nl++;
            } else $i++;
        }
        return $nl;
    }

    function Row($data, $widths, $fill) {
        $this->SetFont('Arial', '', 8);
        $maxLines = 1;
        foreach ($data as $i => $txt) $maxLines = max($maxLines, $this->NbLines($widths[$i], $txt));
        $height = 5 * $maxLines;
        if ($this->GetY() + $height > $this->PageBreakTrigger) $this->AddPage();
        $this->SetFillColor($fill ? 245 : 255, $fill ? 248 : 255, $fill ? 252 : 255);
        $this->SetDrawColor(218, 224, 232);
        foreach ($data as $i => $txt) {
            $x = $this->GetX(); $y = $this->GetY();
            $this->Rect($x, $y, $widths[$i], $height, $fill ? 'DF' : 'D');
            $this->MultiCell($widths[$i], 5, $txt, 0, $i === 0 ? 'C' : 'L', false);
            $this->SetXY($x + $widths[$i], $y);
        }
        $this->Ln($height);
    }
}

$result = mysqli_query($db, "SELECT id, nama, sekolah_asal, jenis_kelamin, agama, alamat FROM calon_siswa ORDER BY id ASC");
$total = mysqli_num_rows($result);

$pdf = new LaporanPPDBPDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetTitle(pdf_text('Laporan Data Calon Siswa PPDB SMK Nusantara'));
$pdf->SetAuthor(pdf_text('Sistem PPDB SMK Nusantara'));
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 16);
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 7, pdf_text('Total calon siswa terdaftar: ' . $total . ' orang'), 0, 1, 'L');
$pdf->Ln(1);

$widths = [12, 48, 40, 26, 28, 123];
$nomor = 1; $fill = false;
if ($total > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data = [
            (string)$nomor++,
            pdf_text($row['nama']),
            pdf_text($row['sekolah_asal']),
            pdf_text(ucwords(str_replace('-', ' ', $row['jenis_kelamin']))),
            pdf_text($row['agama']),
            pdf_text($row['alamat'])
        ];
        $pdf->Row($data, $widths, $fill);
        $fill = !$fill;
    }
} else {
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 10, pdf_text('Belum ada data calon siswa.'), 1, 1, 'C');
}
$pdf->Output('I', 'laporan-ppdb-smk-nusantara.pdf');
exit;
