<?php
    $dsn = " mysql : host = localhost ; dbname = My_Cinema ; charset = utf8mb4 ";
    $user = "ton_nom";
    $pass = "ton_mot_de_passe";
    $pdo = new PDO ($dsn , $user , $pass , [
        PDO :: ATTR_ERRMODE => PDO :: ERRMODE_EXCEPTION ,
        PDO :: ATTR_DEFAULT_FETCH_MODE => PDO :: FETCH_ASSOC
]) ;