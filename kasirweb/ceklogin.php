<?php

require 'function.php';

if(isset($_SESSION['login'])){
    //Login berhasil
} else {
    //Belum login
    header('location:login.php');
}

?>