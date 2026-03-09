<?php
    $conn = mysqli_connect("localhost","root","","php_dasar");
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa");
    // var_dump($conn);
    // var_dump($result);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
        var_dump($row);
        var_dump($rows);
        echo "<br>";
    }
    

?>