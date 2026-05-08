<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "crud_mahasiswa"
);

if (!$conn) {
    die("Koneksi gagal");
}

?>