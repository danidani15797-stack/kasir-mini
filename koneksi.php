<?php

$conn = mysqli_connect(
    "127.0.0.1",
    "root",
    "arazzelbas06",
    "kasir_mini"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>