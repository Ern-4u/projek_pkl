<?php

require_once '../database/config.php';
require('../assets/fpdf/fpdf.php');
class PDF extends FPDF
{
    // Page header
    function Header()
    {
        // Logo
        $this->Image('../assets/img/Logo.png', 10, 15, 40);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 14);
        // Move to the right
        $this->Cell(80);
        // Title
        $this->Cell(30, 7, 'Fakultas Sains dan Teknologi', 0, 2, 'C');
        $this->Cell(30, 7, 'Prodi Informatika', 0, 2, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(30, 5, 'Alamat :Jalan Raya Pagojengan KM 3, Kecamatan Paguyangan,', 0, 2, 'C');
        $this->Cell(30, 5, 'Kabupaten Brebes, Jawa Tengah 52276', 0, 1, 'C');
        $this->SetLineWidth(1);
        $this->Line(10, 37, 200, 37);
        // Line break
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

// BUAT PDF

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// JUDUL

$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(80);
$pdf->Cell(30,7,'Nilai Presensi Mahasiswa',0,1,'C');
$pdf->Ln(7);

// AMBIL DATA KELAS
$kode_kelas = @$_GET['kode_kelas'];
$query_kelas = mysqli_query($conn,"SELECT * FROM kelas WHERE kode_kelas = '$kode_kelas'"
) or die(mysqli_error($conn));
$dt_k = mysqli_fetch_array($query_kelas);
$max_nilai = $dt_k['presentase_nilai'];
mysqli_data_seek($query_kelas, 0);


$no_kelas = 1;
while ($kelas = mysqli_fetch_assoc($query_kelas)) {

// INFORMASI KELAS

$pdf->SetFont('Arial', 'B', 12);

// Judul
$pdf->Cell(190, 10, 'Detail Data Kelas Mata Kuliah', 0, 1, 'L');
// Kembalikan warna teks

$pdf->Ln(5);

// Font isi
$pdf->SetFont('Arial', '', 10);


// NAMA KELAS
$pdf->Cell(45, 7, 'NAMA KELAS', 0, 0, 'L');
$pdf->Cell(8, 7, ':', 0, 0, 'C');
$pdf->Cell(60, 7, $kelas['nama_kelas'], 0, 0, 'L');

// DOSEN
$dosen = $kelas['nik'];
$query_dosen = mysqli_query($conn,"SELECT nama FROM dosen WHERE nik = '$dosen'")or die(mysqli_error($conn));
$data_dosen = mysqli_fetch_array($query_dosen);
$pdf->Cell(25, 5, 'DOSEN', 0, 0, 'L');
$pdf->Cell(8, 5, ':', 0, 0, 'C');
$pdf->Cell(44, 5, $data_dosen['nama'], 0, 1, 'L');

$pdf->Ln(5);


// PERIODE AKADEMIK
$akademik = $kelas['kode_akd'];
$query_akademik = mysqli_query($conn,"SELECT tahun,semester FROM akademik WHERE kode_akd = '$akademik'")or die(mysqli_error($conn));
$data_akademik = mysqli_fetch_array($query_akademik);
$pdf->Cell(45, 7, 'PERIODE AKADEMIK', 0, 0, 'L');
$pdf->Cell(8, 7, ':', 0, 0, 'C');
$pdf->Cell(60, 7, $data_akademik['tahun']. ' - '.($data_akademik['semester']=='GN'? 'Genap' : 'Ganjil'), 0, 0, 'L');

// JURUSAN
$jurusan = $kelas['kode_jurusan'];
$query_jurusan = mysqli_query($conn,"SELECT nama_jurusan FROM jurusan WHERE kode_jurusan = '$jurusan'")or die(mysqli_error($conn));
$data_jurusan = mysqli_fetch_array($query_jurusan);
$pdf->Cell(25, 7, 'JURUSAN', 0, 0, 'L');
$pdf->Cell(8, 7, ':', 0, 0, 'C');
$pdf->Cell(44, 7, $data_jurusan['nama_jurusan'], 0, 1, 'L');

$pdf->Ln(5);

// MATA KULIAH
$matkul = $kelas['kode_matkul'];
$query_matkul = mysqli_query($conn,"SELECT nama_matkul FROM matkul WHERE kode_matkul = '$matkul'")or die(mysqli_error($conn));
$data_matkul = mysqli_fetch_array($query_matkul);
$pdf->Cell(45, 7, 'MATA KULIAH', 0, 0, 'L');
$pdf->Cell(8, 7, ':', 0, 0, 'C');
$pdf->Cell(60, 7, $data_matkul['nama_matkul'], 0, 0, 'L');

$pdf->Cell(45, 7, 'PRESENTASE NILAI', 0, 0, 'L');
$pdf->Cell(8, 7, ':', 0, 0, 'C');
$pdf->Cell(60, 7, $max_nilai.'%', 0, 1, 'L');

$pdf->Ln(8);
    // AMBIL PERTEMUAN BERDASARKAN KELAS

    $kode_kelas = $kelas['kode_kelas'];

    $query_jumlah_pertemuan = mysqli_query($conn, "SELECT COUNT(*) AS total_pertemuan FROM pertemuan WHERE kode_kelas = '$kode_kelas'") or die(mysqli_error($conn));

    $data_jumlah_pertemuan = mysqli_fetch_assoc($query_jumlah_pertemuan);
    $total_pertemuan = $data_jumlah_pertemuan['total_pertemuan'];


        // TABEL PRESENSI

        $pdf->SetFont('Times', 'B', 9);
        $pdf->Cell(10, 7, 'No', 1, 0, 'C');
        $pdf->Cell(30, 7, 'NIM', 1, 0, 'C');
        $pdf->Cell(65, 7, 'Nama Mahasiswa', 1, 0, 'C');
        $pdf->cell(10, 7, 'Hadir', 1,0,'C');
        $pdf->cell(10, 7, 'Izin', 1,0,'C');
        $pdf->cell(10, 7, 'Sakit', 1,0,'C');
        $pdf->Cell(10, 7, 'Alpa', 1, 0, 'C');
        $pdf->cell(25, 7, 'Kehadiran (%)', 1,0,'C');
        $pdf->Cell(20, 7, 'Nilai', 1, 1, 'C');

        $query_presensi = mysqli_query($conn, "SELECT nim, SUM(CASE WHEN LOWER(status_kehadiran) = 'H' THEN 1 ELSE 0 END) AS jumlah_hadir,
        SUM(CASE WHEN LOWER(status_kehadiran) = 'I' THEN 1 ELSE 0 END) AS jumlah_izin,
        SUM(CASE WHEN LOWER(status_kehadiran) = 'S' THEN 1 ELSE 0 END) AS jumlah_sakit,
        SUM(CASE WHEN LOWER(status_kehadiran) = 'A' THEN 1 ELSE 0 END) AS jumlah_alpa
        FROM presensi WHERE id_pertemuan IN (SELECT id_pertemuan FROM pertemuan WHERE kode_kelas = '$kode_kelas')GROUP BY nim ORDER BY nim ASC") or die(mysqli_error($conn));

        $no_presensi = 1;
        // DATA PRESENSI

        while ($presensi = mysqli_fetch_assoc($query_presensi)) {

            $pdf->Cell(10,7,$no_presensi++,1,0,'C');
            $pdf->Cell(30,7,$presensi['nim'],1,0,'C');
            // Jika nama mahasiswa ada di tbl_mahasiswa
            $nim = $presensi['nim'];
            $query_mahasiswa = mysqli_query($conn,"SELECT nama FROM mahasiswa WHERE nim = '$nim'");
            $mahasiswa = mysqli_fetch_assoc($query_mahasiswa);
            $nama = $mahasiswa['nama'] ?? '-';

            $pdf->Cell( 65,7,$nama,1,0,'L');

            $hadir = $presensi['jumlah_hadir'];
            $izin  = $presensi['jumlah_izin'];
            $sakit = $presensi['jumlah_sakit'];
            $alpa  = $presensi['jumlah_alpa'];

            if ($total_pertemuan > 0) {
                $kehadiran = ($hadir / $total_pertemuan) * 100 ;
            } else {
                $kehadiran = 0;
            }
            $kehadiran = number_format($kehadiran, 2);

            $nilai = ($kehadiran * $max_nilai) / 100;

            $pdf->Cell(10, 7, $hadir, 1, 0, 'C');
            $pdf->Cell(10, 7, $izin, 1, 0, 'C');
            $pdf->Cell(10, 7, $sakit, 1, 0, 'C');
            $pdf->Cell(10, 7, $alpa, 1, 0, 'C');
            $pdf->Cell(25, 7, $kehadiran . '%', 1, 0, 'C');
            $pdf->Cell(20, 7, $nilai, 1, 1, 'C');
        }


        // Jika tidak ada presensi
        if (mysqli_num_rows($query_presensi) == 0) {

            $pdf->Cell(150,7,'Belum ada data presensi', 1,1,'C' );
        }

    $no_kelas++;

    $pdf->Ln(5);
}


$pdf->Output();

?>