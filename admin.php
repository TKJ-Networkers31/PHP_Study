<?php 
    session_start();
    require('function.php');
    $rows = query("SELECT * FROM mahasiswa");
    if(!isset($_SESSION["login"])){
        header("Location: login.php");
        exit();
    }
    if(isset($_POST['cari'])){
        $rows = teang($_POST['key']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        selamat datang admin
    </h1>
    <a href="tambah.php">tambah mahasiswa</a>
    <br><br>
    <form action="admin.php" method="post">
        <input type="text" name="key" autocomplete="off" autofocus placeholder="cari data..." size="40">
        <button type="submit" name="cari" >cari</button>
    </form>
    <br>
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>id</th>
            <th>action</th>
            <th>nama</th>
            <th>nis</th>
            <th>jurusan</th>
            <th>gmail</th>
            <th>gambar</th>
        </tr>
        <?php foreach($rows as $row) : ?>
            <tr>
                <td><?= $row["id"]; ?></td>
                <td><a href="update.php?id=<?= $row["id"] ?>">update</a> | <a href="hapus.php?id=<?= $row["id"] ?>">delete</a></td>
                <td><?= $row["nama"]; ?></td>
                <td><?= $row["nis"]; ?></td>
                <td><?= $row["jurusan"]; ?></td>
                <td><?= $row["gmail"]; ?></td>
                <td>
                    <img src="img/<?= $row["gambar"] ?>" width="50">
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</body>
</html>