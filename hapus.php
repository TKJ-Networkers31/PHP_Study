<?php
    session_start();
    if(!isset($_SESSION["login"])){
        header("Location: login.php");
        exit();
    }
    require('function.php');
    $id = $_GET["id"];
    delete($id) ;
    if(isset($_GET["id"])){
        header("Location: admin.php");
        exit();
    }
?>