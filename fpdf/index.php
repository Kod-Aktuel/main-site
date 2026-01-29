<?php

function turkce($k)
{
    return iconv('utf-8','iso-8859-9',$k);
}

require('fpdf.php');

// Pdf nesnesi oluþturulur
$pdf = new FPDF();

//pdf sayfa oluşturulur
$pdf->AddPage();

//font dosyaları projeye eklenir
$pdf->AddFont('arial_tr','','arial_tr.php');
$pdf->AddFont('arial_tr','B','arial_tr_bold.php');

//font seçilir
$pdf->SetFont('arial_tr','',12);

//yazı oluşturulur
$pdf->Cell(0,10,turkce('Muhammed Yusuf TAŞKESENLİGİL'),0,0,'C');

//pdf çıktısı alınır
$pdf->Output();

?>
