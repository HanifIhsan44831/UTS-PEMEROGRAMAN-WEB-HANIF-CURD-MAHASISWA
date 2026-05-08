<?php
include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$foto_lama = $_POST['foto_lama'];

$foto = $foto_lama;

/*
UPLOAD FOTO BARU
*/
if($_FILES['foto']['name'] != ""){

    $namaFile = $_FILES['foto']['name'];

    $tmp = $_FILES['foto']['tmp_name'];

    $ext = strtolower(
        pathinfo($namaFile, PATHINFO_EXTENSION)
    );

    /*
    VALIDASI EXTENSION
    */
    $allowed = ['jpg','jpeg','png'];

    if(!in_array($ext, $allowed)){
        die("Format gambar tidak valid");
    }

    /*
    VALIDASI SIZE
    */
    if($_FILES['foto']['size'] > 2 * 1024 * 1024){
        die("Ukuran maksimal 2MB");
    }

    /*
    NAMA FILE BARU
    */
    $foto = time() . "." . $ext;

    move_uploaded_file(
        $tmp,
        "uploads/" . $foto
    );
}

if($id == ""){

    mysqli_query($conn,
    "INSERT INTO mahasiswa(nim,nama,jurusan,foto)
    VALUES('$nim','$nama','$jurusan','$foto')");

} else {

    mysqli_query($conn,
    "UPDATE mahasiswa SET
    nim='$nim',
    nama='$nama',
    jurusan='$jurusan',
    foto='$foto'
    WHERE id='$id'");
}

header("Location:index.php");
?>