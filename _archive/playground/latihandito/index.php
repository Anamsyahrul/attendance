<html>
<head>
    <title>latihandito</title>
</head>
<body>
    <h3>Welcome to latihandito</h3>
    <h4><a href="create.php">tambah data</a></h4>

    <table border=1>
        <thead>
            <tr>
                <td>NO</td>
                <td>Nama</td>
                <td>Alamat</td>
                <td>Tempat</td>
                <td>ttl</td>
                <td>Agama</td>
                <td>no hp</td>
                <td>Email</td>
                <td>Foto</td>
                <td>Aksi</td>
            </tr>
        </thead>

        <?php
        include 'koneksi.php';

        $perintah = "SELECT * FROM mahasiswa";

        $hasil = mysqli_query($konek, $perintah);

        $no = 0;

        while($data = mysqli_fetch_array($hasil)) {
            $no++;
        ?>
       <tbody>
        <tr>
            <td><?php echo $no; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['tempat']; ?></td>
            <td><?php echo $data['ttl']; ?></td>
            <td><?php echo $data['agama']; ?></td>
            <td><?php echo $data['no_hp']; ?></td>
            <td><?php echo $data['email']; ?></td>
            <td><?php echo $data['foto']; ?></td>
            <td>
                <a href="update.php?id=<?php echo $data['id']; ?>">update</a>
                <a href="delete.php?id=<?php echo $data['id']; ?>">delete</a>
            </td>
        </tr>
       </tbody>
<?php
    }
         ?>
    </table>
</body>
</html>
