<?php 
    $conn = mysqli_connect("localhost","root","","php_dasar");

    function query($queri){
        global $conn;
        $result = mysqli_query($conn, $queri);
        $rows = [];
        while($row = mysqli_fetch_assoc($result)){
            $rows[] = $row;
        }
        return $rows;
    }
    function tambah($data,$files){
        global $conn;
        $name = htmlspecialchars($data['name']);
        $nis = htmlspecialchars($data['nis']);
        $jurusan = htmlspecialchars($data['jurusan']);
        $gmail = htmlspecialchars($data['gmail']);
        $file = $files;
        $gambar = upload($file);
        if(!$gambar){
            return false;
        }
        $queri = "INSERT INTO mahasiswa VALUES ('','$name','$nis','$jurusan','$gmail','$gambar')";
        mysqli_query($conn,$queri);
        return true;

    }
    function delete($id){
        global $conn;
        $queri = "DELETE FROM mahasiswa  WHERE id=$id";
        mysqli_query($conn,$queri);
    }
    function update($data,$file){
        global $conn;
        $id = $data['id'];
        $name = htmlspecialchars($data['name']);
        $nis = htmlspecialchars($data['nis']);
        $jurusan = htmlspecialchars($data['jurusan']);
        $gmail = htmlspecialchars($data['gmail']);
        if(!$file['error'] == 4){
            $newName = upload($file);
            $gambar = $newName;
        }else{
            $gambar = $data['gambar'];
        }
        
        $queri = "UPDATE mahasiswa SET 
        nama='$name',
        nis='$nis',
        jurusan='$jurusan',
        gmail='$gmail',
        gambar='$gambar'
        WHERE id=$id ";
        mysqli_query($conn,$queri);
    }
    function teang($key){
        $queri = "SELECT * FROM mahasiswa WHERE nama LIKE '%$key%'
        OR nis LIKE '%$key%'
        OR jurusan LIKE '%$key%'
        OR gmail LIKE '%$key%'
        OR gambar LIKE '%$key%'
        ";
        return query($queri);
    }
    function upload($file){
        $namaGambar = $file['name'];
        $from = $file['tmp_name'];
        $error = $file['error'];
        $size = $file['size'];

        if($error == 4){
            echo"
                <script>
                    alert('masukan gambar!!!');
                </script>
            ";
            return false;
        }
        $fileValid = ["jpg","png","jpeg"];
        $ekstensi = explode(".",$namaGambar);
        $ekstensi = strtolower(end($ekstensi));
        if(!in_array($ekstensi,$fileValid)){
            echo"
                <script>
                    alert('yang anda input bukan gambar!!!');
                </script>
            ";
            return false;
        }
        if($size > 1000000){
            echo"
                <script>
                    alert('ukuran data terlalu besar');
                </script>
            ";
            return false;
        }
        $namaBaru = uniqid();
        $namaBaru .= ".";
        $namaBaru .= $ekstensi;
        move_uploaded_file($from,'img/' . $namaBaru);
        return $namaBaru;
    }
?>