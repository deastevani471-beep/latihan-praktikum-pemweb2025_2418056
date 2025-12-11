<?php 
include 'koneksi.php';

if(isset($_POST['simpan'])) {
    $bibit = $_POST['bibit'];
    $stok_bibit = $_POST['stok_bibit'];
    $harga = $_POST['harga'];
    

    $sql = "INSERT INTO tb_stok VALUES(NULL,'$bibit', '$stok_bibit' , '$harga')";
    if(empty($bibit) || empty($stok_bibit) || empty($harga)) {
        echo "
            <script>
                alert('Pastikan Anda Mengisi Semua Data');
                window.location = 'jenis-entry.php';
            </script>
        ";
    }elseif(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data jenis buah Berhasil Ditambahkan');
                window.location = 'jenis.php'
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = 'jenis-entry.php'
            </script>
        ";
    }
}elseif(isset($_POST['edit'])) {
    $bibit  = $_POST['bibit'];
    $stok_bibit = $_POST['stok_bibit'];
    $harga = $_POST['harga'];


    $sql = "UPDATE tb_stok SET 
            bibit = '$bibit',
            stok_bibit = '$stok_bibit'
            WHERE harga = $harga 
            ";

    if(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data jenis Berhasil Diubah');
                window.location = 'jenis.php';
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = 'jenis-edit.php';
            </script>
        ";
    }
}elseif(isset($_POST['hapus'])) {
    $id  = $_POST['id'];

    $sql = "DELETE FROM tb_stok WHERE id = $id";
    if(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data jenis Berhasil Dihapus');
                window.location = 'jenis.php';
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Data jenis Gagal Dihapus');
                window.location = 'jenis.php';
            </script>
        ";
    }
}else {
    // header('location: jenis.php');
}
