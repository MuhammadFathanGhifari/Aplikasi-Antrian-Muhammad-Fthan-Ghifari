<?php

class Voting
{
    private $id;
    private $userId;
    private $kandidatId;
    private $waktu;

    public function __construct($id, $userId, $kandidatId, $waktu)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->kandidatId = $kandidatId;
        $this->waktu = $waktu;
    }

    // getters
    public function getId() { return $this->id; }
    public function getUserId() { return $this->userId; }
    public function getKandidatId() { return $this->kandidatId; }
    public function getWaktu() { return $this->waktu; }
}
