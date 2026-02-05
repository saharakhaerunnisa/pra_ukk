<?php 
    $server     = "localhost";
    $user       = "root";
    $pass       = "";
    $database   = "pra_ukk2";

    $connect = mysqli_connect($server, $user, $pass, $database) 
               or die ("Gagal terhubung ke database");