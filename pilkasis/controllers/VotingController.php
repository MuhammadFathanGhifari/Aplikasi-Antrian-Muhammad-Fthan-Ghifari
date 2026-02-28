<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Voting.php';

class VotingController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function vote($userId, $kandidatId)
    {
        // perform vote inside a transaction: insert vote and mark user as having voted
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("INSERT INTO voting (id_user, id_kandidat, waktu_vote) VALUES (?, ?, NOW())");
            $ok = $stmt->execute([$userId, $kandidatId]);

            if (!$ok) {
                $this->db->rollBack();
                return false;
            }

            $upd = $this->db->prepare("UPDATE users SET status_memilih = 1 WHERE id_user = ?");
            $upd->execute([$userId]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function hasVoted($userId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM voting WHERE id_user = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn() > 0;
    }

    public function results()
    {
        $stmt = $this->db->query("SELECT k.nama, COUNT(v.id_voting) as votes FROM kandidat k
                                LEFT JOIN voting v ON k.id_kandidat = v.id_kandidat
                                GROUP BY k.id_kandidat");
        return $stmt->fetchAll();
    }
}
