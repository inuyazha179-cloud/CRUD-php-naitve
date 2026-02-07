<?php
$host = 'localhost';
$username = 'root';
$pass = '';
$db = 'belajar_crud_php';

$conn = mysqli_connect($host, $username, $pass, $db);

if (!$conn)
    {
        die('koneksi gagal :' . mysqli_connect_error());
    }
?>