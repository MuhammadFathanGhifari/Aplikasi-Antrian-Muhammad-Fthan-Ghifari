<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Kandidat.php';

class KandidatController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM kandidat");
        return $stmt->fetchAll();
    }

    public function add($nama, $foto, $visi, $misi)
    {
        $stmt = $this->db->prepare("INSERT INTO kandidat (nama, foto, visi, misi) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nama, $foto, $visi, $misi]);
    }
}
