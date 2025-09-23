<?php

class Mahasiswa {
    protected $id,
            $nama,
            $nim,
            $email,
            $foto;
    
    public function __construct($id = null, $nama = null, $nim = null, $email = null, $foto = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->email = $email;
        $this->foto = $foto;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setNama($nama) {
        if (!is_string($nama)) {
            throw new Exeption("Nama harus string.");
        }
        $this->nama = $nama;
    }

    public function setNim($nim) {
        $this->nim = $nim;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setFoto($foto) {
        $this->foto = $foto;
    }

    public function getId() {
        return $this->id;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNim() {
        return $this->nim;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getFoto() {
        return $this->foto;
    }

    public function tampilkanData() {
        echo "NO. : " . $this->id . "<br>";
        echo "Nama : " . $this->nama . "<br>";
        echo "NIM : " . $this->nim . "<br>";
        echo "Email : " . $this->email . "<br>";
        echo "Foto : " . $this->foto . "<br>";
    }

}
