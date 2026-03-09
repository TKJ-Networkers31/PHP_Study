<?php 
    session_start();
    if(!isset($_SESSION["login"])){
        header("Location: login.php");
        exit();
    }
    require('function.php');
    if(isset($_POST['submit'])){
        // var_dump($_FILES);
        // var_dump($_POST);
        // die;
        $hasil = tambah($_POST, $_FILES['gambarl']);
        if(!$hasil){
            echo"
                <script>
                    alert('data gagal di tambah!!!');
                </script>
            ";
        }else{
            header("Location: admin.php");
            exit();
        }
        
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
    <h1>tambah mahasiswa</h1>
    <form action="tambah.php" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="name">name : </label>
                <input type="text" id="name" name="name">
            </li>
            <li>
                <label for="nis">nis : </label>
                <input type="text" id="nis" name="nis">
            </li>
            <li>
                <label for="jurusan">jurusan : </label>
                <input type="text" id="jurusan" name="jurusan">
            </li>
            <li>
                <label for="gmail">gmail : </label>
                <input type="gmail" name="gmail" id="gmail">
            </li>
            <li>
                <label for="gambar">gambarl : </label>
                <input type="file" name="gambarl" id="gambar">
            </li>
            <li>
                <button type="submit" name="submit">kirim</button>
            </li>
        </ul>
    </form>
</body>
</html>