<?php 
    $connect = mysqli_connect("localhost", "root", "", "jadwal_tidur");
    
    // Check connection
    if (!$connect) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }
?>