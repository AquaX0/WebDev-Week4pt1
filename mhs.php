<?php

require_once "test.php";
require_once "mhsbeasiswa.php";
require_once "kelas.php";

$mhs1 = new Mahasiswa(1, "Alice", "123456", "alice@ciputra.ac.id", "alice.jpg", 3.7, "Diamond");
$mhs2 = new mhsbeasiswa();
$mhs2->setId(2);
$mhs2->setNama("Bob");
$mhs2->setNim("654321");
$mhs2->setEmail("bob@ciputra.ac.id");
$mhs2->setFoto("bob.jpg");
$mhs2->setIpk(3.9);
$mhs2->setJenisBeasiswa("Ruby");

$kelas1 = new Kelas("506", $mhs1);
$kelas2 = new Kelas("207", $mhs2);

$kelas1->tampilkanKelas();
echo "<br>";
$kelas2->tampilkanKelas();
?>