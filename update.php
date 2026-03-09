<?php 
    session_start();
    if(!isset($_SESSION["login"])){
        header("Location: login.php");
        exit();
    }
    require('function.php');
    if(isset($_POST['submit'])){
        update($_POST, $_FILES['gambarBaru']);
        header("Location: admin.php");
        exit();
    }
    $id = $_GET['id'];
    $data = query("SELECT * FROM mahasiswa WHERE id='$id'")[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>update mahasiswa</h1>
    <form action="update.php" method="post" enctype="multipart/form-data">
        <ul>
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <input type="hidden" name="gambar" value="<?= $data['gambar'] ?>">
            <li>
                <label for="name">name : </label>
                <input type="text" id="name" name="name" require value="<?= $data['nama'] ?>">
            </li>
            <li>
                <label for="nis">nis : </label>
                <input type="text" id="nis" name="nis" require value="<?= $data['nis'] ?>">
            </li>
            <li>
                <label for="jurusan">jurusan : </label>
                <input type="text" id="jurusan" name="jurusan" require value="<?= $data['jurusan'] ?>">
            </li>
            <li>
                <label for="gmail">gmail : </label>
                <input type="gmail" name="gmail" id="gmail" require value="<?= $data['gmail'] ?>">
            </li>
            <li>
                <label for="gambarl">gambarl : </label>
                <input type="file" name="gambarBaru" id="gambarl" require value="<?= $data['gambar'] ?>">
            </li>
            <li>
                <button type="submit" name="submit">kirim</button>
            </li>
        </ul>
    </form>
</body>
</html>