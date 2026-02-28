<?php

class Kandidat
{
    private $id;
    private $nama;
    private $foto;
    private $visi;
    private $misi;

    public function __construct($id, $nama, $foto, $visi, $misi)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->foto = $foto;
        $this->visi = $visi;
        $this->misi = $misi;
    }

    // getters and setters
    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getFoto() { return $this->foto; }
    public function getVisi() { return $this->visi; }
    public function getMisi() { return $this->misi; }
}
