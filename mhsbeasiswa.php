<?php

require_once "test.php";

class MhsBeasiswa extends Mahasiswa {
    private $ipk,
            $jenisBeasiswa;

    public function __construct($id = null, $nama = null, $nim = null, $email = null, $foto = null, $ipk = null, $jenisBeasiswa = null) {
        parent::__construct($id, $nama, $nim, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function setIpk($ipk) {
        $this->ipk = $ipk;
    }

    public function setJenisBeasiswa($jenisBeasiswa) {
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function getIpk() {
        return $this->ipk;
    }

    public function getJenisBeasiswa() {
        return $this->jenisBeasiswa;
    }

    public function tampilkanData() {
        parent::tampilkanData();
        echo "IPK : " . $this->ipk . "<br>";
        echo "Jenis Beasiswa : " . $this->jenisBeasiswa . "<br>";
    }
}