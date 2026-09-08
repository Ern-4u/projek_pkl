<?php
require('../assets/fpdf/fpdf.php');
require_once '../database/config.php';
$id_pertemuan = @$_GET['id'];
$query_pertemuan = mysqli_query($conn, "SELECT * FROM pertemuan WHERE id_pertemuan = '$id_pertemuan'")or die(mysqli_error($conn));
$dp = mysqli_fetch_array($query_pertemuan);

$kode_kelas = @$_GET['kode_kelas'];
  $query_kelas = mysqli_query($conn, "SELECT kelas.*,akademik.tahun, akademik.semester,dosen.nama, jurusan.nama_jurusan, matkul.nama_matkul
            FROM kelas 
            LEFT JOIN akademik ON kelas.kode_akd = akademik.kode_akd
            LEFT JOIN dosen ON kelas.nik = dosen.nik
            LEFT JOIN jurusan ON kelas.kode_jurusan = jurusan.kode_jurusan
            LEFT JOIN matkul ON kelas.kode_matkul = matkul.kode_matkul
            where kelas.kode_kelas = '$kode_kelas'
            ") or die(mysqli_error($conn));
  $dt = mysqli_fetch_array($query_kelas);

class PDF extends FPDF
{
    // Page header
    function Header()
    {
        // Logo
        $this->Image('../assets/img/logo.png', 10, 10, 40);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        $this->Cell(80);
        // Title
        $this->Cell(30, 8, 'FAKULTAS SAINS DAN TEKNOLOGI', 0, 2, 'C');
        $this->Cell(30, 4, 'PROGRAM STUDI INFORMATIKA', 0, 2, 'C');
        
        // FONT UNTUK ALAMAT
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(30, 8, 'Alamat : Jalan Raya Pagojengan KM 3, Kecamatan Paguyangan,', 0, 2, 'C');
        $this->Cell(30, 1, 'Kabupaten Brebes, Provinsi Jawa Tengah, Indonesia', 0, 2, 'C');
        $this->SetLineWidth(1);
        $this->Line(10,35,200,35);
        
        $this->Ln(10);
    }

    // Page footer
    function Footer()
    {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}


$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();


$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 7, 'REKAPITULASI PRESENSI MAHASISWA', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Times', 'B', 11);
$pdf->Cell(30, 6, 'Mata Kuliah', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->SetFont('Times', '', 11);
$pdf->Cell(75, 6,  $dt['nama_matkul'], 0, 0, 'L'); 

$pdf->SetFont('Times', 'B', 11);
$pdf->Cell(25, 6, 'Semester', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->SetFont('Times', '', 11);
$pdf->Cell(40, 6, $dt['semester'].'-'.$dt['tahun'], 0, 1, 'L'); 

$pdf->SetFont('Times', 'B', 11);
$pdf->Cell(30, 6, 'Dosen', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->SetFont('Times', '', 11);
$pdf->Cell(75, 6, $dt['nama'], 0, 1, 'L'); 

// $pdf->SetFont('Times', 'B', 11);
// $pdf->Cell(25, 6, 'Tanggal', 0, 0, 'L');
// $pdf->Cell(5, 6, ':', 0, 0, 'C');
// $pdf->SetFont('Times', '', 11);
// $pdf->Cell(40, 6, $dp['tanggal'], 0, 1, 'L'); 
// $pdf->Ln(8);


// ========================================================
// 2. HEADER TABEL DATA MAHASISWA & KEHADIRAN
// ========================================================
$pdf->SetFont('Times', 'B', 11);
$pdf->Cell(10, 10, 'NO', 1, 0, 'C');
$pdf->Cell(30, 10, 'NIM', 1, 0, 'C');
$pdf->Cell(65, 10, 'Nama Lengkap', 1, 0, 'C');
$pdf->Cell(30, 10, 'Kehadiran', 1, 1, 'C');




$detail_presensi = mysqli_query($conn, "SELECT presensi.*  ,mahasiswa.nama, pertemuan.status
                                FROM presensi
                                LEFT JOIN mahasiswa ON presensi.nim = mahasiswa.nim
                                LEFT JOIN pertemuan ON presensi.id_pertemuan = pertemuan.id_pertemuan
                                WHERE presensi.id_pertemuan ='$id_pertemuan' 
                                ") or die(mysqli_error($conn));

$no= 1;
$pdf->SetFont('Times', '', 11);

while ( $m = mysqli_fetch_array($detail_presensi) ) {

    

    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    $pdf->Cell(30, 10, $m['nim'], 1, 0, 'C');
    $pdf->Cell(65, 10, $m['nama'], 1, 0, 'L');
    $pdf->Cell(30, 10, $m['status_kehadiran'], 1, 1, 'C');
}

$pdf->Output();
?>