<?php
include 'koneksi.php';

$id = "";
$nim = "";
$nama = "";
$jurusan = "";
$foto = "";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = mysqli_query($conn,
    "SELECT * FROM mahasiswa WHERE id='$id'");

    $data = mysqli_fetch_assoc($query);

    $nim = $data['nim'];
    $nama = $data['nama'];
    $jurusan = $data['jurusan'];
    $foto = $data['foto'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
</head>
<body>

<h2>
<?= $id ? "Edit" : "Tambah" ?>
Data Mahasiswa
</h2>

<form action="simpan.php"
method="POST"
enctype="multipart/form-data"
onsubmit="return validasiForm()">

    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="foto_lama" value="<?= $foto ?>">

    <label>NIM</label>
    <br>
    <input type="text" id="nim" name="nim" value="<?= $nim ?>">
    <br><br>

    <label>Nama</label>
    <br>
    <input type="text" id="nama" name="nama" value="<?= $nama ?>">
    <br><br>

    <label>Jurusan</label>
    <br>
    <input type="text" id="jurusan" name="jurusan" value="<?= $jurusan ?>">
    <br><br>
    <label>Foto</label>
<br>

<input type="file" id="foto" name="foto">

<br><br>

<?php if($foto != "") : ?>

    <img src="uploads/<?= $foto ?>" width="100">

    <br><br>

<?php endif; ?>
    <button type="submit">Simpan</button>

</form>
<script>

function validasiForm(){

    let nim = document.getElementById('nim').value;
    let nama = document.getElementById('nama').value;
    let jurusan = document.getElementById('jurusan').value;
    let foto = document.getElementById('foto');

    /*
    VALIDASI KOSONG
    */
    if(nim == "" || nama == "" || jurusan == ""){

        alert("Semua field wajib diisi!");

        return false;
    }

    /*
    VALIDASI FOTO
    */
    if(foto.files.length > 0){

        let file = foto.files[0];

        /*
        VALIDASI TYPE
        */
        let allowed = [
            'image/jpeg',
            'image/png',
            'image/jpg'
        ];

        if(!allowed.includes(file.type)){

            alert("File harus JPG/JPEG/PNG");

            return false;
        }

        /*
        VALIDASI SIZE
        */
        if(file.size > 2 * 1024 * 1024){

            alert("Ukuran maksimal 2MB");

            return false;
        }
    }

    return true;
}

</script>
</body>
</html>