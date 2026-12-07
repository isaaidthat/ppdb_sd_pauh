<?php
// $base_url = "https://sd.micew24.web.id/PPDB/";
$base_url = "http://localhost/ppdb/";
$base_path = __DIR__ . '/';
$current_page = basename($_SERVER['SCRIPT_NAME']);

$host = "localhost";
$username = "root";
$password = "";
$db_name = "ppdbcoba";

//menghubungkan php dengan DBMS MySql (database manage system)
$conn = new mysqli($host, $username, $password, $db_name); //instansiasi

if ($conn->connect_error) {
    die("Koneksi Gagal!" . $conn->connect_error);
}
?>