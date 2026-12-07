<?php
        $host = "localhost";
        $username = "root";
        $password = ""; //jika dispasi berari spasi isinya
        $db_name = "sig";
        //$port adalah untuk http, jadi dipake kalau udah http nya

        //menghubungkan php dengan DBMS
        $koneksi = new mysqli($host,$username, $password, $db_name); //tambah 3307 kalau portnya bukan 3306
        //new berarti berbasis objek

        //jika koneksi gagal maka tampilkan pesan if di bawah
        if($koneksi->connect_error){
            die("Koneksi Gagal!");
        }

?>