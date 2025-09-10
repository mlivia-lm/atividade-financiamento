<?php

    require_once('model.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $v=$_POST['velocidade'];
        $t=$_POST['tempo'];
        $distancia=calculadistancia::calcula($v, $t);
        include 'view.php';
    }
?>