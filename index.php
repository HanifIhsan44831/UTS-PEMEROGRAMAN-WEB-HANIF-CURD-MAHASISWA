<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="form.php">+ Tambah Data</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>

    <?php while($row = mysqli_fetch_assoc($data)) : ?>

    <tr>

        <td><?= $no++ ?></td>

        <td>
            <img src="uploads/<?= $row['foto'] ?>" width="80">
        </td>

        <td><?= $row['nim'] ?></td>

        <td><?= $row['nama'] ?></td>

        <td><?= $row['jurusan'] ?></td>

        <td>

    <a href="form.php?id=<?= $row['id'] ?>">
        Edit
    </a>

    |

    <a href="hapus.php?id=<?= $row['id'] ?>"
    onclick="return confirm('Yakin hapus data?')">
        Hapus
    </a>

    </td>

    </tr>

    <?php endwhile; ?>

</table>

</body>
</html>