<?php
include('koneksi.php');
require_once __DIR__ . '/vendor/autoload.php';


use Dompdf\Dompdf;

$dompdf = new Dompdf();
$query = mysqli_query($koneksi, "SELECT * FROM tb_pembeli");
$html = '<center><h3>Data transaksi</h3></center><hr/><br>';
$html .= '<table border="1" width="100%">
            <tr>
                <th>id</th>
                <th>tanggal_pembelian</th>
                <th>bibit</th>
                <th>jumlah_pembelian</th>
            </tr>';
$no = 1;
while ($transaksi = mysqli_fetch_array($query)) {
    $html .= "<tr>
                <td>" . $transaksi['id'] . "</td>
                <td>" . $transaksi['tanggal'] . "</td>
                <td>" . $transaksi['bibit'] . "</td>
                <td>Rp. " . number_format($transaksi['jumlah']) . "</td>
            </tr>";
    $no++;
}
$html .= "</table>";
$dompdf->loadHtml($html);
// Setting ukuran dan orientasi kertas
$dompdf->setPaper('A4', 'potrait');
// Rendering dari HTML Ke PDF
$dompdf->render();
// Melakukan output file Pdf
$dompdf->stream('laporan-transaksi.pdf');
?>
