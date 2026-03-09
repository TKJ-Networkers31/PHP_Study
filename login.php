<?php 
    session_start();
    $error = false;
    $result = query('SELECT * FROM ')
    // if(isset($_POST["submit"])){
    //     if($_POST["name"] === "admin" && $_POST["pw"] === "123"){
    //         $_SESSION["login"] = true;
    //         $_SESSION["username"] = $_POST['username'];
    //     }else{
    //         $error = true;
    //     }
    // }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>form login</h1>
    <?php if($error) :?>
        <p>eror</p>
    <?php endif ?>
    <form action="" method="post">
        <label for="username">Nama : </label>
        <input type="text" name="name" id="username">
        <br>
        <label for="pw">password : </label>
        <input type="password" name="pw" id="pw">
        <button name="submit">login</button>
    </form>
</body>
</html>