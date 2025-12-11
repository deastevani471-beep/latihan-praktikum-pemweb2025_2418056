<?php 
include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $bibit = $_POST['bibit'];
    $jumlah = $_POST['jumlah'];

    $sql = "INSERT INTO tb_pembeli VALUES(NULL, '$nama', '$tanggal', '$bibit', '$jumlah')";
    if(empty($nama) || empty($tanggal) || empty($bibit) || empty($jumlah)) {
        echo "
            <script>
                alert('Pastikan Anda Mengisi Semua Data');
                window.location = 'transaksi-entry.php';
            </script>
        ";
    }elseif(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data transaksi Berhasil Ditambahkan');
                window.location = 'transaksi.php'
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = 'transaksi-entry.php'
            </script>
        ";
    }
}elseif(isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $bibit = $_POST['bibit'];
    $jumlah = $_POST['jumlah'];
   


    $sql = "UPDATE tb_pembeli SET 
            nama = '$nama',
            tanggal = '$tanggal',
            bibit = '$bibit'
            WHERE jumlah = $jumlah
            ";

    if(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data jenis Berhasil Diubah');
                window.location = 'transaksi.php';
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = 'transaksi-edit.php';
            </script>
        ";
    }
}elseif(isset($_POST['hapus'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM tb_pembeli WHERE id = $id";
    if(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data jenis Berhasil Dihapus');
                window.location = 'transaksi.php';
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Data transaksi Gagal Dihapus');
                window.location = 'transaksi.php';
            </script>
        ";
    }
}else {
    header('location: transaksi.php');
}
